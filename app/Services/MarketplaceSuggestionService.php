<?php

namespace App\Services;

use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class MarketplaceSuggestionService
{
    /**
     * Generate preview mapping suggestions for unconnected active marketplace products.
     */
    public static function generateSuggestions(?string $platform = 'tiktok', int $limit = 50, bool $refreshExisting = false): int
    {
        if ($refreshExisting) {
            $resetQuery = MarketplaceProductMapping::query()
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

        // Build real brand token dictionary from equipment_brands setting + known brands
        // (Do NOT use Product::$series, because series='alat-kopi' maps to 'Alat Seduh'!)
        $brandGenericStop = [
            'series', 'classic', 'experimental', 'lainnya', 'other', 'umum', 'default',
            'seduh', 'custom', 'blend', 'manual', 'brew', 'roastery', 'coffee', 'kopi', 'alat',
        ];
        $knownBrandTokens = [];
        $rawEquipBrands = (array) \App\Models\Setting::get('equipment_brands', []);
        foreach ($rawEquipBrands as $eb) {
            $bName = is_array($eb) ? (string) ($eb['name'] ?? '') : '';
            if ($bName === '') {
                continue;
            }
            foreach (static::normalize($bName) as $bt) {
                if (strlen($bt) >= 3 && ! in_array($bt, $brandGenericStop, true)) {
                    $knownBrandTokens[$bt] = true;
                }
            }
        }
        foreach ([
            'vesper', 'denali', 'flavourlab', 'labore', 'blackbean', 'jingga',
            'timemore', 'hario', 'bialetti', 'ferratti', 'milesto', 'latina',
            'trieste', 'suji', 'focket', 'trosten', 'compak', 'eureka', 'acaia',
            'brewista', 'fellow', 'aeropress', 'delter', 'wacaco', 'staresso',
            'normcore', 'ikape', 'bomber', 'otc',
        ] as $extraBrand) {
            $knownBrandTokens[$extraBrand] = true;
        }
        // Generic English words that appear in 'One Two Cups' should not trigger single-word brand conflicts
        unset($knownBrandTokens['one'], $knownBrandTokens['two'], $knownBrandTokens['cup'], $knownBrandTokens['cups']);

        $products = Product::active()
            ->with([
                'variants:id,product_id,label,sku,stock',
                'primaryImage:id,product_id,path',
            ])
            ->get(['id', 'name']);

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

            $tokens = static::normalize($p->name);
            $brandTokens = array_values(array_filter(
                $tokens,
                fn (string $t) => isset($knownBrandTokens[$t])
            ));

            if (count($tokens) >= 2) {
                $prodData[] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'image_path' => $p->primaryImage?->path,
                    'tokens' => $tokens,
                    'brand_tokens' => $brandTokens,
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
            'marketplace_image_url',
            'seller_sku',
            'rejected_product_ids',
        ]);

        $candidates = [];
        $ignoredVariants = ['', 'default', 'standard', 'standar', 'regular', 'not specified', 'none', '-'];
        $imgDownloadsUsed = 0;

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

            $scoredCandidates = [];
            $mpLower = static::normalizeUnitsString(mb_strtolower($mpFull));

            foreach ($prodData as $pd) {
                if (isset($rejectedSet[(int) $pd['id']])) {
                    continue;
                }

                // Brand conflict guard: ONLY reject when BOTH MP and Website explicitly specify different brands
                // (never penalize when one side simply omits the brand name, e.g. OTC omitted in MP title)
                $brandBonus = 0.0;
                if (! empty($pd['brand_tokens']) && ! empty($mpDetectedBrands)) {
                    $brandHits = count(array_intersect($mpDetectedBrands, $pd['brand_tokens']));
                    if ($brandHits === 0) {
                        continue;
                    }
                    $brandBonus = 0.05;
                }

                $interTitle = array_intersect($mpTokens, $pd['tokens']);
                $cntTitle = count($interTitle);
                $minTitleHits = count($pd['tokens']) <= 2 ? 1 : 2;
                if ($cntTitle < $minTitleHits) {
                    continue;
                }

                $unionTitle = count(array_unique(array_merge($mpTokens, $pd['tokens'])));
                $covWebTitle = $cntTitle / count($pd['tokens']);
                $titleScore = ($covWebTitle * 0.70) + (($cntTitle / $unionTitle) * 0.30);

                // Strict product-name gate: never match products whose names don't genuinely match
                if ($titleScore < 0.48) {
                    continue;
                }

                // Numeric/unit & model-number guard (e.g. 350ml vs 600ml, 58.5mm vs 51.5mm, 7102 vs 7110)
                $webNameNorm = static::normalizeUnitsString(mb_strtolower($pd['name']));
                preg_match_all('/\b\d+(?:[.,]\d+)?(?:ml|mm|gr|kg|l|w|oz|bar|cup|cm)?\b/i', $webNameNorm, $webNums);
                if (! empty($webNums[0])) {
                    $numMatch = true;
                    $mpVarLower = static::normalizeUnitsString(mb_strtolower($mpVariantName));
                    foreach ($webNums[0] as $num) {
                        $numQuoted = preg_quote($num, '/');
                        if (! preg_match('/(?<![0-9.,])' . $numQuoted . '(?![a-z0-9.,])/i', $mpLower)) {
                            $numMatch = false;
                            break;
                        }
                        if (preg_match('/^\d+(?:[.,]\d+)?(ml|mm|gr|kg|oz|cm|cup)$/i', $num, $uMatch)
                            && preg_match('/(?<![0-9.,])\d+(?:[.,]\d+)?' . preg_quote($uMatch[1], '/') . '\b/i', $mpVarLower)
                            && ! preg_match('/(?<![0-9.,])' . $numQuoted . '\b/i', $mpVarLower)
                        ) {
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
                    $lookupVarTokens = $hasVariantTokens ? $mvTokens : $mpTokens;

                    $bestVarHits = 0;
                    $tiedCount = 0;
                    $matchedVar = null;
                    foreach ($pd['variants_tokens'] as $vtEntry) {
                        if (empty($vtEntry['tokens'])) {
                            continue;
                        }
                        $vc = count(array_intersect($lookupVarTokens, $vtEntry['tokens']));
                        if ($vc > $bestVarHits) {
                            $bestVarHits = $vc;
                            $matchedVar = $vtEntry['variant'];
                            $tiedCount = 1;
                        } elseif ($vc > 0 && $vc === $bestVarHits) {
                            $tiedCount++;
                        }
                    }

                    // Require an unambiguous variant match (especially when MP variant was empty and inferred from MP title)
                    if (! $matchedVar || $bestVarHits === 0 || (! $hasVariantTokens && $tiedCount > 1)) {
                        continue;
                    }

                    $chosenVar = $matchedVar;
                    $variantScore = $hasVariantTokens
                        ? ($bestVarHits / count($mvTokens))
                        : 1.0;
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

                $score = $hasVariantTokens
                    ? ($titleScore * 0.72) + ($variantScore * 0.28) + $brandBonus
                    : $titleScore + $brandBonus;

                if ($score >= 0.58) {
                    $scoredCandidates[] = [
                        'pd' => $pd,
                        'variant' => $chosenVar,
                        'score' => $score,
                    ];
                }
            }

            if (! empty($scoredCandidates)) {
                usort($scoredCandidates, fn (array $a, array $b) => $b['score'] <=> $a['score']);
                $topCandidates = array_slice($scoredCandidates, 0, 5);

                // Only fetch external MP image when breaking ties between close top candidates
                // (never let image download time out the request or penalize a good text match)
                $needsTieBreaker = count($topCandidates) >= 2
                    && ($topCandidates[0]['score'] - $topCandidates[1]['score']) < 0.10;
                $mpImgSig = ($needsTieBreaker && $imgDownloadsUsed < 15)
                    ? static::getMarketplaceImageSignature($m->marketplace_image_url, $imgDownloadsUsed)
                    : null;

                $best = null;
                $bestVariant = null;
                $bestScore = 0.0;

                foreach ($topCandidates as $cand) {
                    $candScore = $cand['score'];
                    if ($mpImgSig !== null && ! empty($cand['pd']['image_path'])) {
                        $webImgSig = static::getWebsiteImageSignature($cand['pd']['image_path']);
                        if ($webImgSig !== null) {
                            $imgSim = static::compareImageSignatures($mpImgSig, $webImgSig);
                            $candScore = min(0.999, $cand['score'] + ($imgSim * 0.08));
                        }
                    }

                    if ($candScore > $bestScore) {
                        $bestScore = $candScore;
                        $best = $cand['pd'];
                        $bestVariant = $cand['variant'];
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
        $s = (string) preg_replace('/\b(\d+(?:[.,]\d+)?)\s*(ml|mm|gr|g|kg|lt|l|w|oz|bar|cups|cup|cm)\b/i', '$1$2', $text);
        $s = (string) preg_replace('/\b(\d+)cups\b/i', '$1cup', $s);
        $s = (string) preg_replace('/\b(\d+)g\b/i', '$1gr', $s);
        $s = (string) preg_replace('/\b(\d+)lt\b/i', '$1l', $s);

        // Canonicalize kg -> gr (e.g. 1kg -> 1000gr) and l -> ml (e.g. 1l -> 1000ml)
        $s = (string) preg_replace_callback('/\b(\d+(?:[.,]\d+)?)kg\b/i', function (array $m): string {
            $grams = (int) round(((float) str_replace(',', '.', $m[1])) * 1000);
            return $grams . 'gr';
        }, $s);
        $s = (string) preg_replace_callback('/\b(\d+(?:[.,]\d+)?)l\b/i', function (array $m): string {
            $ml = (int) round(((float) str_replace(',', '.', $m[1])) * 1000);
            return $ml . 'ml';
        }, $s);

        return $s;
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
            'one two cups' => 'one two cup otc',
            'one two cup' => 'one two cup otc',
            'onetwocups' => 'one two cup otc',
            'onetwocup' => 'one two cup otc',
            'otc' => 'one two cup otc',
            'flavorlab' => 'flavourlab',
            'flavourlab' => 'flavourlab',
            'labr' => 'labore labr',
            'labore' => 'labore labr',
            'mokapot' => 'moka pot',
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
            $s = (string) preg_replace('/\b' . preg_quote($from, '/') . '\b/u', " {$to} ", $s);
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

    /**
     * @return array{hash: string, rgb: array{0: float, 1: float, 2: float}}|null
     */
    protected static function getWebsiteImageSignature(?string $relativePath): ?array
    {
        if (! $relativePath) {
            return null;
        }

        return Cache::remember('web_img_sig_v1_' . md5($relativePath), 86400, function () use ($relativePath) {
            try {
                $fullPath = Storage::disk('public')->path($relativePath);
                if (! is_file($fullPath)) {
                    return null;
                }
                $bytes = @file_get_contents($fullPath);
                if ($bytes === false) {
                    return null;
                }

                return static::computeImageSignatureFromBytes($bytes);
            } catch (\Throwable) {
                return null;
            }
        });
    }

    /**
     * @return array{hash: string, rgb: array{0: float, 1: float, 2: float}}|null
     */
    protected static function getMarketplaceImageSignature(?string $url, int &$downloadsUsed = 0): ?array
    {
        if (! $url || ! str_starts_with($url, 'http')) {
            return null;
        }

        $cacheKey = 'mp_img_sig_v1_' . md5($url);
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $downloadsUsed++;

        return Cache::remember($cacheKey, 86400, function () use ($url) {
            try {
                $res = Http::timeout(1)->connectTimeout(1)->get($url);
                if (! $res->successful()) {
                    return null;
                }

                return static::computeImageSignatureFromBytes($res->body());
            } catch (\Throwable) {
                return null;
            }
        });
    }

    /**
     * Compute a 64-bit perceptual difference hash (dHash) + average RGB color.
     *
     * @return array{hash: string, rgb: array{0: float, 1: float, 2: float}}|null
     */
    protected static function computeImageSignatureFromBytes(string $bytes): ?array
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $src = @imagecreatefromstring($bytes);
        if (! $src) {
            return null;
        }

        $sw = imagesx($src);
        $sh = imagesy($src);
        if ($sw <= 0 || $sh <= 0) {
            return null;
        }

        $thumb = imagecreatetruecolor(9, 8);
        imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, 9, 8, $sw, $sh);

        $hash = '';
        $rSum = 0.0;
        $gSum = 0.0;
        $bSum = 0.0;
        $pixelCount = 0;

        for ($y = 0; $y < 8; $y++) {
            $prevGray = null;
            for ($x = 0; $x < 9; $x++) {
                $rgb = imagecolorat($thumb, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $gray = ($r * 0.299) + ($g * 0.587) + ($b * 0.114);

                if ($x < 8) {
                    $rSum += $r;
                    $gSum += $g;
                    $bSum += $b;
                    $pixelCount++;
                }

                if ($prevGray !== null) {
                    $hash .= ($prevGray > $gray) ? '1' : '0';
                }
                $prevGray = $gray;
            }
        }

        return [
            'hash' => $hash,
            'rgb' => [
                $rSum / max(1, $pixelCount),
                $gSum / max(1, $pixelCount),
                $bSum / max(1, $pixelCount),
            ],
        ];
    }

    /**
     * @param  array{hash: string, rgb: array{0: float, 1: float, 2: float}}  $a
     * @param  array{hash: string, rgb: array{0: float, 1: float, 2: float}}  $b
     */
    protected static function compareImageSignatures(array $a, array $b): float
    {
        $h1 = $a['hash'];
        $h2 = $b['hash'];
        $diff = 0;
        $len = min(strlen($h1), strlen($h2));
        for ($i = 0; $i < $len; $i++) {
            if ($h1[$i] !== $h2[$i]) {
                $diff++;
            }
        }
        $dHashSim = $len > 0 ? (1.0 - ($diff / $len)) : 0.5;

        $colorDiff = (
            abs($a['rgb'][0] - $b['rgb'][0]) +
            abs($a['rgb'][1] - $b['rgb'][1]) +
            abs($a['rgb'][2] - $b['rgb'][2])
        ) / (3.0 * 255.0);
        $colorSim = 1.0 - $colorDiff;

        return max(0.0, min(1.0, ($dHashSim * 0.70) + ($colorSim * 0.30)));
    }
}
