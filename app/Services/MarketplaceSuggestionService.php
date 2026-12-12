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
    public static function generateSuggestions(?string $platform = 'tiktok', int $limit = 50): int
    {
        $products = Product::active()
            ->with('variants:id,product_id,label,sku,stock')
            ->get(['id', 'name']);

        $skuMap = [];
        $prodData = [];

        foreach ($products as $p) {
            if ($p->variants->isEmpty()) {
                continue;
            }

            foreach ($p->variants as $v) {
                $skuKey = strtoupper(trim((string) $v->sku));
                if ($skuKey !== '') {
                    $skuMap[$skuKey] = [
                        'prod_id' => $p->id,
                        'var_id' => $v->id,
                    ];
                }
            }

            $tokens = static::normalize($p->name);
            if (count($tokens) >= 2) {
                $prodData[] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'tokens' => $tokens,
                    'variants' => $p->variants,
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
        ]);

        $candidates = [];

        foreach ($mps as $m) {
            // 1. Exact SKU match
            $sellerSku = strtoupper(trim((string) $m->seller_sku));
            if ($sellerSku !== '' && isset($skuMap[$sellerSku])) {
                $candidates[] = [
                    'mp_id' => $m->id,
                    'prod_id' => $skuMap[$sellerSku]['prod_id'],
                    'var_id' => $skuMap[$sellerSku]['var_id'],
                    'score' => 1.000,
                ];
                continue;
            }

            // 2. Title + variant similarity match
            $mpVariantName = trim((string) $m->marketplace_sku_name);
            if (stripos((string) $m->marketplace_product_name, ' DAN ') !== false && $mpVariantName === '') {
                continue;
            }

            $mpFull = trim($m->marketplace_product_name . ' ' . $mpVariantName);
            $mpTokens = static::normalize($mpFull);
            if (count($mpTokens) < 2) {
                continue;
            }

            $best = null;
            $bestScore = 0.0;
            $mpLower = strtolower($mpFull);

            foreach ($prodData as $pd) {
                $inter = array_intersect($mpTokens, $pd['tokens']);
                $cnt = count($inter);
                if ($cnt < 2) {
                    continue;
                }

                preg_match_all('/\b\d+(?:ml|mm|gr|g|l|w|oz|bar|cup)?\b/i', strtolower($pd['name']), $webNums);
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

                $union = count(array_unique(array_merge($mpTokens, $pd['tokens'])));
                $covWeb = $cnt / count($pd['tokens']);
                $score = ($covWeb * 0.65) + (($cnt / $union) * 0.35);

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $pd;
                }
            }

            if ($best && $bestScore >= 0.65) {
                $chosenVar = $best['variants']->first();

                if ($best['variants']->count() > 1) {
                    if ($mpVariantName === '' || in_array(strtolower($mpVariantName), ['default', 'standard'], true)) {
                        continue;
                    }

                    $mvTokens = static::normalize($mpVariantName);
                    $bestVarScore = 0;
                    $matchedVar = null;
                    foreach ($best['variants'] as $v) {
                        $vt = static::normalize($v->label);
                        $vc = count(array_intersect($mvTokens, $vt));
                        if ($vc > $bestVarScore) {
                            $bestVarScore = $vc;
                            $matchedVar = $v;
                        }
                    }
                    if (! $matchedVar) {
                        continue;
                    }
                    $chosenVar = $matchedVar;
                }

                $candidates[] = [
                    'mp_id' => $m->id,
                    'prod_id' => $best['id'],
                    'var_id' => $chosenVar->id,
                    'score' => round($bestScore, 3),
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
        $record->update([
            'suggested_product_id' => null,
            'suggested_product_variant_id' => null,
            'suggested_score' => null,
        ]);
    }

    /**
     * @return array<int, string>
     */
    protected static function normalize(?string $text): array
    {
        $s = mb_strtolower((string) $text);
        $s = preg_replace('/[^a-z0-9\s]+/u', ' ', $s);
        $stop = [
            'dan', 'yang', 'untuk', 'dengan', 'dari', 'di', 'ke', 'ini', 'itu',
            'alat', 'kopi', 'coffee', 'original', 'promo', 'murah', 'terlaris',
            'best', 'seller', 'cod', 'free', 'gratis', 'ready', 'stock', 'baru',
            'the', 'of', 'and', 'for', 'with', 'in',
        ];

        return array_values(array_unique(array_filter(
            explode(' ', (string) $s),
            fn (string $t) => strlen($t) >= 2 && ! in_array($t, $stop, true)
        )));
    }
}
