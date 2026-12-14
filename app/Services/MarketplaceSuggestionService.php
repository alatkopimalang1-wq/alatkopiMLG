<?php

namespace App\Services;

use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;

class MarketplaceSuggestionService
{
    /**
     * Generate preview mapping suggestions for unconnected active marketplace products.
     */
    public static function generateSuggestions(?string $platform = 'tiktok', int $limit = 50, bool $refreshExisting = false): int
    {
        if ($refreshExisting) {
            $resetQuery = MarketplaceProductMapping::query()
                ->where('marketplace_status', 'ACTIVATE')
                ->whereNull('product_id')
                ->whereNull('fixed_bundle_id')
                ->whereNotNull('suggested_product_id');

            if ($platform && $platform !== 'all') {
                $resetQuery->where('platform', $platform);
            }

            $resetQuery->update([
                'suggested_product_id' => null,
                'suggested_product_variant_id' => null,
                'suggested_score' => null,
            ]);
        }

        $seriesMap = Product::getSeriesOptions(false, true);
        $brandGenericStop = ['series', 'classic', 'experimental', 'lainnya', 'other', 'umum', 'default'];
        $knownBrandTokens = [];
        foreach ($seriesMap as $slug => $label) {
            foreach (static::normalize($label . ' ' . str_replace(['-', '_'], ' ', (string) $slug)) as $bt) {
                if (! in_array($bt, $brandGenericStop, true)) {
                    $knownBrandTokens[$bt] = true;
                }
            }
        }

        $products = Product::active()
            ->with('variants:id,product_id,label,sku,stock')
            ->get(['id', 'name', 'series']);

        $skuMap = [];
        $prodData = [];

        foreach ($products as $p) {
            if ($p->variants->isEmpty()) {
                continue;
            }

            $variantsWithTokens = [];
            foreach ($p->variants as $v) {
                $skuKey = strtoupper(trim((string) $v->sku));
                if ($skuKey !== '') {
                    $skuMap[$skuKey] = [
                        'prod_id' => $p->id,
                        'var_id' => $v->id,
                    ];
                }
                $variantsWithTokens[] = [
                    'variant' => $v,
                    'tokens' => static::normalize($v->label),
                ];
            }

            $brandLabel = (string) ($seriesMap[$p->series] ?? $p->series ?? '');
            $brandTokens = array_values(array_diff(
                static::normalize($brandLabel . ' ' . str_replace(['-', '_'], ' ', (string) $p->series)),
                $brandGenericStop
            ));

            $tokens = static::normalize($p->name);
            $combinedTokens = array_values(array_unique(array_merge($tokens, $brandTokens)));

            if (count($combinedTokens) >= 2) {
                $prodData[] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'tokens' => $tokens,
                    'brand_tokens' => $brandTokens,
                    'combined_tokens' => $combinedTokens,
                    'variants' => $p->variants,
                    'variants_tokens' => $variantsWithTokens,
                ];
            }
        }

        $query = MarketplaceProductMapping::query()
            ->where('marketplace_status', 'ACTIVATE')
            ->whereNull('product_id')
            ->whereNull('fixed_bundle_id')
            ->whereNull('suggested_product_id');

        if ($platform && $platform !== 'all') {
            $query->where('platform', $platform);
        }

        $mps = $query->get([
            'id',
            'marketplace_product_name',
            'marketplace_sku_name',
            'seller_sku',
            'rejected_product_ids',
        ]);

        $candidates = [];
        $ignoredVariants = ['', 'default', 'standard', 'standar', 'regular', 'not specified', 'none', '-'];

        foreach ($mps as $m) {
            $rejectedSet = array_flip(array_map('intval', is_array($m->rejected_product_ids) ? $m->rejected_product_ids : []));

            // 1. Exact SKU match (unless previously rejected by admin)
            $sellerSku = strtoupper(trim((string) $m->seller_sku));
            if ($sellerSku !== '' && isset($skuMap[$sellerSku]) && ! isset($rejectedSet[(int) $skuMap[$sellerSku]['prod_id']])) {
                $candidates[] = [
                    'mp_id' => $m->id,
                    'prod_id' => $skuMap[$sellerSku]['prod_id'],
                    'var_id' => $skuMap[$sellerSku]['var_id'],
                    'score' => 1.000,
                ];
                continue;
            }

            // 2. Title + variant (flavor, size, color) similarity match
            $mpVariantName = trim((string) $m->marketplace_sku_name);
            $hasMeaningfulVariant = ! in_array(mb_strtolower($mpVariantName), $ignoredVariants, true);

            if (stripos((string) $m->marketplace_product_name, ' DAN ') !== false && ! $hasMeaningfulVariant) {
                continue;
            }

            $mpFull = trim($m->marketplace_product_name . ' ' . ($hasMeaningfulVariant ? $mpVariantName : ''));
            $mpTokens = static::normalize($mpFull);
            if (count($mpTokens) < 2) {
                continue;
            }

            $mvTokens = $hasMeaningfulVariant ? static::normalize($mpVariantName) : [];
            $hasVariantTokens = count($mvTokens) > 0;
            $mpDetectedBrands = array_values(array_filter(
                $mpTokens,
                fn (string $t) => isset($knownBrandTokens[$t])
            ));

            $best = null;
            $bestVariant = null;
            $bestScore = 0.0;
            $mpLower = static::normalizeUnitsString(mb_strtolower($mpFull));

            foreach ($prodData as $pd) {
                if (isset($rejectedSet[(int) $pd['id']])) {
                    continue;
                }

                // Brand conflict guard: if MP explicitly names a known brand and website product has a different brand
                $brandScore = 0.0;
                $hasWebBrand = ! empty($pd['brand_tokens']);
                if ($hasWebBrand) {
                    $brandHits = count(array_intersect($mpTokens, $pd['brand_tokens']));
                    if ($brandHits > 0) {
                        $brandScore = $brandHits / count($pd['brand_tokens']);
                    } elseif (! empty($mpDetectedBrands)) {
                        continue;
                    }
                }

                $interCombined = array_intersect($mpTokens, $pd['combined_tokens']);
                $cntCombined = count($interCombined);
                if ($cntCombined < 2) {
                    continue;
                }

                // Ensure at least 1 token matches the actual product title (not just brand name)
                $interTitle = array_intersect($mpTokens, $pd['tokens']);
                if (count($interTitle) < 1) {
                    continue;
                }

                // Numeric/unit guard (e.g. 350ml vs 600ml, 58mm vs 51mm)
                $webNameNorm = static::normalizeUnitsString(mb_strtolower($pd['name']));
                preg_match_all('/\b\d+(?:ml|mm|gr|kg|l|w|oz|bar|cup|cm)?\b/i', $webNameNorm, $webNums);
                if (! empty($webNums[0])) {
                    $numMatch = true;
                    foreach ($webNums[0] as $num) {
                        if (! str_contains($mpLower, $num)) {
                            $numMatch = false;
                            break;
                        }
                    }
                    if (! $numMatch) {
                        continue;
                    }
                }

                // Variant matching (flavor, size, color) against website product title & variants
                $chosenVar = $pd['variants']->first();
                $variantScore = 0.0;

                if ($pd['variants']->count() > 1) {
                    if (! $hasVariantTokens) {
                        continue;
                    }

                    $bestVarHits = 0;
                    $matchedVar = null;
                    foreach ($pd['variants_tokens'] as $vtEntry) {
                        $vc = count(array_intersect($mvTokens, $vtEntry['tokens']));
                        if ($vc > $bestVarHits) {
                            $bestVarHits = $vc;
                            $matchedVar = $vtEntry['variant'];
                        }
                    }

                    if (! $matchedVar || $bestVarHits === 0) {
                        continue;
                    }

                    $chosenVar = $matchedVar;
                    $variantScore = $bestVarHits / count($mvTokens);
                } elseif ($hasVariantTokens) {
                    // Website product has 1 variant: MP variant (flavor/size/color) MUST match
                    // either the website product title OR its single variant label
                    $singleVarTokens = $pd['variants_tokens'][0]['tokens'] ?? [];
                    $webCombinedTokens = array_unique(array_merge($pd['tokens'], $singleVarTokens));
                    $varHits = count(array_intersect($mvTokens, $webCombinedTokens));

                    if ($varHits === 0) {
                        continue;
                    }

                    $variantScore = $varHits / count($mvTokens);
                }

                $union = count(array_unique(array_merge($mpTokens, $pd['combined_tokens'])));
                $covWeb = $cntCombined / count($pd['combined_tokens']);
                $titleScore = ($covWeb * 0.65) + (($cntCombined / $union) * 0.35);

                if ($hasVariantTokens) {
                    $score = $hasWebBrand
                        ? ($titleScore * 0.45) + ($variantScore * 0.40) + ($brandScore * 0.15)
                        : ($titleScore * 0.52) + ($variantScore * 0.48);
                } else {
                    $score = $hasWebBrand
                        ? ($titleScore * 0.80) + ($brandScore * 0.20)
                        : $titleScore;
                }

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $pd;
                    $bestVariant = $chosenVar;
                }
            }

            if ($best && $bestVariant && $bestScore >= 0.60) {
                $candidates[] = [
                    'mp_id' => $m->id,
                    'prod_id' => $best['id'],
                    'var_id' => $bestVariant->id,
                    'score' => round(min(0.999, $bestScore), 3),
                ];
            }
        }

        usort($candidates, fn (array $a, array $b) => $b['score'] <=> $a['score']);
        $selected = array_slice($candidates, 0, max(1, $limit));

        foreach ($selected as $c) {
            MarketplaceProductMapping::where('id', $c['mp_id'])->update([
                'suggested_product_id' => $c['prod_id'],
                'suggested_product_variant_id' => $c['var_id'],
                'suggested_score' => $c['score'],
            ]);
        }

        return count($selected);
    }

    public static function approveMapping(MarketplaceProductMapping $record): bool
    {
        if (! $record->suggested_product_id) {
            return false;
        }

        $record->update([
            'product_id' => $record->suggested_product_id,
            'product_variant_id' => $record->suggested_product_variant_id,
            'fixed_bundle_id' => null,
            'suggested_product_id' => null,
            'suggested_product_variant_id' => null,
            'suggested_score' => null,
            'sync_status' => 'synced',
            'sync_message' => 'Saran pencocokan disetujui dan dihubungkan.',
        ]);

        Cache::forget('mp_conflict_badge_count');

        return true;
    }

    public static function rejectMapping(MarketplaceProductMapping $record): void
    {
        $rejected = array_map('intval', is_array($record->rejected_product_ids) ? $record->rejected_product_ids : []);
        if ($record->suggested_product_id) {
            $rejected[] = (int) $record->suggested_product_id;
        }
        $rejected = array_values(array_unique(array_filter($rejected)));

        $record->update([
            'suggested_product_id' => null,
            'suggested_product_variant_id' => null,
            'suggested_score' => null,
            'rejected_product_ids' => $rejected,
        ]);
    }

    protected static function normalizeUnitsString(string $text): string
    {
        return (string) preg_replace('/\b(\d+)\s+(ml|mm|gr|kg|l|w|oz|bar|cup|cm)\b/i', '$1$2', $text);
    }

    /**
     * @return array<int, string>
     */
    protected static function normalize(?string $text): array
    {
        $s = mb_strtolower((string) $text);
        $s = static::normalizeUnitsString($s);

        // Normalize common flavor, color, brand, and compound variant synonyms
        $synonyms = [
            'one two cup' => 'one two cup otc',
            'onetwocup' => 'one two cup otc',
            'otc' => 'one two cup otc',
            'greentea' => 'green tea matcha',
            'green tea' => 'green tea matcha',
            'matcha' => 'green tea matcha',
            'redvelvet' => 'red velvet',
            'cokelat' => 'coklat chocolate',
            'choco' => 'coklat chocolate',
            'chocolate' => 'coklat chocolate',
            'karamel' => 'caramel',
            'vanila' => 'vanilla',
            'stroberi' => 'strawberry',
            'alpukat' => 'avocado',
            'hitam' => 'hitam black',
            'black' => 'hitam black',
            'putih' => 'putih white',
            'white' => 'putih white',
            'merah' => 'merah red',
            'biru' => 'biru blue',
            'hijau' => 'hijau green',
            'transparan' => 'clear bening transparan',
            'bening' => 'clear bening transparan',
            'clear' => 'clear bening transparan',
        ];
        foreach ($synonyms as $from => $to) {
            $s = str_replace($from, " {$to} ", $s);
        }

        $s = preg_replace('/[^a-z0-9\s]+/u', ' ', $s);
        $stop = [
            'dan', 'yang', 'untuk', 'dengan', 'dari', 'di', 'ke', 'ini', 'itu',
            'alat', 'kopi', 'coffee', 'original', 'promo', 'murah', 'terlaris',
            'best', 'seller', 'cod', 'free', 'gratis', 'ready', 'stock', 'baru',
            'the', 'of', 'and', 'for', 'with', 'in', 'semua', 'rasa', 'varian',
        ];

        return array_values(array_unique(array_filter(
            explode(' ', (string) $s),
            fn (string $t) => strlen($t) >= 2 && ! in_array($t, $stop, true)
        )));
    }
}
