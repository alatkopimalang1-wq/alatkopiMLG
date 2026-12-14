<?php

namespace App\Services;

use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class MarketplaceSuggestionService
{
    /**
     * Canonical color dictionary (token => canonical color key).
     * Note: 'chocolate'/'brown' is handled contextually so chocolate flavor isn't confused with brown color.
     *
     * @var array<string, string>
     */
    protected const COLOR_MAP = [
        'black' => 'Hitam',
        'hitam' => 'Hitam',
        'blk' => 'Hitam',
        'white' => 'Putih',
        'putih' => 'Putih',
        'wht' => 'Putih',
        'silver' => 'Silver',
        'perak' => 'Silver',
        'chrome' => 'Silver',
        'red' => 'Merah',
        'merah' => 'Merah',
        'maroon' => 'Merah',
        'crimson' => 'Merah',
        'blue' => 'Biru',
        'biru' => 'Biru',
        'navy' => 'Biru',
        'green' => 'Hijau',
        'hijau' => 'Hijau',
        'olive' => 'Hijau',
        'army' => 'Hijau',
        'tosca' => 'Tosca',
        'turquoise' => 'Tosca',
        'teal' => 'Tosca',
        'pink' => 'Pink',
        'rose' => 'Pink',
        'yellow' => 'Kuning',
        'kuning' => 'Kuning',
        'orange' => 'Orange',
        'oranye' => 'Orange',
        'purple' => 'Ungu',
        'ungu' => 'Ungu',
        'violet' => 'Ungu',
        'lilac' => 'Ungu',
        'grey' => 'Abu-abu',
        'gray' => 'Abu-abu',
        'abu' => 'Abu-abu',
        'gunmetal' => 'Abu-abu',
        'gold' => 'Gold',
        'emas' => 'Gold',
        'copper' => 'Copper',
        'tembaga' => 'Copper',
        'bronze' => 'Copper',
        'rainbow' => 'Rainbow',
        'pelangi' => 'Rainbow',
        'iridescent' => 'Rainbow',
        'clear' => 'Transparan',
        'transparan' => 'Transparan',
        'transparent' => 'Transparan',
        'bening' => 'Transparan',
        'brown' => 'Coklat',
        'walnut' => 'Coklat',
        'khaki' => 'Coklat',
    ];

    /**
     * Canonical flavor dictionary (phrase/word => canonical flavor label).
     * Ordered longest-phrase first so compound flavors ('salted caramel', 'red velvet', 'green tea') match accurately.
     *
     * @var array<string, string>
     */
    protected const FLAVOR_MAP = [
        'salted caramel' => 'Salted Caramel',
        'red velvet' => 'Red Velvet',
        'redvelvet' => 'Red Velvet',
        'green tea' => 'Green Tea / Matcha',
        'greentea' => 'Green Tea / Matcha',
        'matcha' => 'Green Tea / Matcha',
        'gula aren' => 'Gula Aren',
        'palm sugar' => 'Gula Aren',
        'brown sugar' => 'Brown Sugar',
        'black tea' => 'Black Tea',
        'thai tea' => 'Thai Tea',
        'earl grey' => 'Earl Grey',
        'passion fruit' => 'Markisa / Passion Fruit',
        'markisa' => 'Markisa / Passion Fruit',
        'blue curacao' => 'Blue Curacao',
        'cotton candy' => 'Cotton Candy',
        'bubble gum' => 'Bubblegum',
        'bubblegum' => 'Bubblegum',
        'mixed berry' => 'Mixed Berry',
        'irish cream' => 'Irish',
        'irish' => 'Irish',
        'butterscotch' => 'Butterscotch',
        'tiramisu' => 'Tiramisu',
        'hazelnut' => 'Hazelnut',
        'macadamia' => 'Macadamia',
        'pistachio' => 'Pistachio',
        'almond' => 'Almond',
        'caramel' => 'Caramel',
        'karamel' => 'Caramel',
        'vanilla' => 'Vanilla',
        'vanila' => 'Vanilla',
        'avocado' => 'Avocado',
        'alpukat' => 'Avocado',
        'taro' => 'Taro',
        'strawberry' => 'Strawberry',
        'stroberi' => 'Strawberry',
        'blueberry' => 'Blueberry',
        'raspberry' => 'Raspberry',
        'blackberry' => 'Blackberry',
        'apple' => 'Apple',
        'apel' => 'Apple',
        'berry' => 'Berry',
        'lychee' => 'Lychee',
        'leci' => 'Lychee',
        'peach' => 'Peach',
        'mango' => 'Mango',
        'mangga' => 'Mango',
        'melon' => 'Melon',
        'watermelon' => 'Semangka',
        'semangka' => 'Semangka',
        'banana' => 'Banana',
        'pisang' => 'Banana',
        'coconut' => 'Coconut',
        'kelapa' => 'Coconut',
        'pandan' => 'Pandan',
        'klepon' => 'Klepon',
        'peppermint' => 'Peppermint',
        'mojito' => 'Mojito',
        'lemon' => 'Lemon',
        'yuzu' => 'Yuzu',
        'kiwi' => 'Kiwi',
        'pineapple' => 'Nanas',
        'nanas' => 'Nanas',
        'grape' => 'Anggur',
        'anggur' => 'Anggur',
        'guava' => 'Jambu',
        'soursop' => 'Sirsak',
        'chocolate' => 'Coklat',
        'cokelat' => 'Coklat',
        'coklat' => 'Coklat',
        'choco' => 'Coklat',
        'mocha' => 'Mocha',
        'mocca' => 'Mocha',
        'cappuccino' => 'Cappuccino',
        'yogurt' => 'Yogurt',
        'yoghurt' => 'Yogurt',
        'cheese' => 'Cheese',
        'keju' => 'Cheese',
        'cookies' => 'Cookies',
        'oreo' => 'Cookies',
        'creamy' => 'Creamy Milk',
        'charcoal' => 'Charcoal',
        'rum' => 'Rum',
        'amaretto' => 'Amaretto',
        'cinnamon' => 'Cinnamon',
        'ginger' => 'Ginger',
        'lavender' => 'Lavender',
        'osmanthus' => 'Osmanthus',
        'sakura' => 'Sakura',
        'elderflower' => 'Elderflower',
        'grenadine' => 'Grenadine',
    ];

    /**
     * Generate preview mapping suggestions for unconnected active marketplace products
     * using 5-dimension verification: Judul/Tipe Produk, Merk, Warna, Ukuran, dan Rasa (+ Tie-breaker Gambar).
     */
    public static function generateSuggestions(?string $platform = 'all', int $limit = 50, bool $refreshExisting = false): int
    {
        // Clear stale suggestion fields on rows that have already been connected
        MarketplaceProductMapping::query()
            ->where(function ($q) {
                $q->whereNotNull('product_id')->orWhereNotNull('fixed_bundle_id');
            })
            ->whereNotNull('suggested_product_id')
            ->update([
                'suggested_product_id' => null,
                'suggested_product_variant_id' => null,
                'suggested_score' => null,
            ]);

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
                'sync_message' => null,
            ]);
        }

        // Build real brand dictionary from equipment_brands setting + known brands
        $brandGenericStop = [
            'series', 'classic', 'experimental', 'lainnya', 'other', 'umum', 'default',
            'seduh', 'custom', 'blend', 'manual', 'brew', 'roastery', 'coffee', 'kopi', 'alat',
            'one', 'two', 'cup', 'cups', 'pro', 'plus', 'mini', 'max',
        ];
        $knownBrandLabels = [];
        $rawEquipBrands = (array) Setting::get('equipment_brands', []);
        foreach ($rawEquipBrands as $eb) {
            $bName = is_array($eb) ? trim((string) ($eb['name'] ?? '')) : '';
            if ($bName === '') {
                continue;
            }
            if (preg_match('/one\s+two\s+cups?/i', $bName)) {
                $knownBrandLabels['otc'] = 'One Two Cups (OTC)';
                continue;
            }
            foreach (static::normalize($bName) as $bt) {
                if (strlen($bt) >= 3 && ! in_array($bt, $brandGenericStop, true)) {
                    $knownBrandLabels[$bt] = $bName;
                }
            }
        }
        foreach ([
            'vesper' => 'Vesper',
            'denali' => 'Denali',
            'flavourlab' => 'Flavourlab',
            'labore' => 'Labore',
            'blackbean' => 'Blackbean',
            'jingga' => 'Jingga',
            'timemore' => 'Timemore',
            'hario' => 'Hario',
            'bialetti' => 'Bialetti',
            'ferratti' => 'Ferratti Ferro',
            'milesto' => 'Milesto',
            'latina' => 'Latina',
            'trieste' => 'Trieste',
            'suji' => 'Suji',
            'focket' => 'Focket',
            'trosten' => 'Trosten',
            'compak' => 'Compak',
            'eureka' => 'Eureka',
            'acaia' => 'Acaia',
            'brewista' => 'Brewista',
            'fellow' => 'Fellow',
            'aeropress' => 'AeroPress',
            'delter' => 'Delter',
            'wacaco' => 'Wacaco',
            'staresso' => 'Staresso',
            'normcore' => 'Normcore',
            'ikape' => 'Ikape',
            'bomber' => 'MHW-3BOMBER',
            'otc' => 'One Two Cups (OTC)',
            'merova' => 'Merova',
            'hambach' => 'Hambach',
            'mayaka' => 'Mayaka',
            'rok' => 'Rok Presso',
            'taffware' => 'Taffware',
            'aneng' => 'Aneng',
            'kalita' => 'Kalita',
            'chemex' => 'Chemex',
            'comandante' => 'Comandante',
            '1zpresso' => '1Zpresso',
            'mazzer' => 'Mazzer',
            'rancilio' => 'Rancilio',
            'gaggia' => 'Gaggia',
            'delonghi' => 'DeLonghi',
            'breville' => 'Breville',
            'kruve' => 'Kruve',
            'cafec' => 'Cafec',
            'origami' => 'Origami',
            'monin' => 'Monin',
            'torani' => 'Torani',
            'davinci' => 'DaVinci',
            'toffin' => 'Toffin',
            'dripp' => 'DRiPP',
            'zerohero' => 'ZeroHero',
            'torhams' => 'Torhams',
            'raptor' => 'Raptor',
            'phoenix' => 'Phoenix',
            'merak' => 'Merak',
            'xmark' => 'XMARK',
            'digipounds' => 'Digipounds',
            'kona' => 'Kona',
            'futto' => 'Futto',
            'kbx' => 'KBX',
            'duralex' => 'Duralex',
            'murane' => 'Murane',
            'mosa' => 'Mosa',
        ] as $bToken => $bLabel) {
            $knownBrandLabels[$bToken] = $knownBrandLabels[$bToken] ?? $bLabel;
        }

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

            $isBeverage = static::isBeverageOrIngredient($p->name);
            $prodColors = static::extractColors($p->name, $isBeverage);
            $prodFlavors = $isBeverage ? static::extractFlavors($p->name) : [];
            $prodSizes = static::extractSizes($p->name);
            $prodModels = static::extractModelCodes($p->name);
            $prodTypeFlags = static::extractProductTypeFlags($p->name);

            $variantsMeta = [];
            foreach ($p->variants as $v) {
                $skuKey = strtoupper(trim((string) $v->sku));
                if ($skuKey !== '') {
                    $skuMap[$skuKey] = [
                        'prod_id' => $p->id,
                        'var_id' => $v->id,
                        'prod_name' => $p->name,
                    ];
                }

                $vLabel = (string) $v->label;
                $vColors = static::extractColors($vLabel, $isBeverage);
                $vFlavors = $isBeverage ? static::extractFlavors($vLabel) : [];
                $vSizes = static::extractSizes($vLabel);

                // Variant overrides product-level attribute when variant specifies it
                $effectiveSizes = $prodSizes;
                foreach ($vSizes as $unit => $vals) {
                    $effectiveSizes[$unit] = $vals;
                }

                $variantsMeta[] = [
                    'variant' => $v,
                    'tokens' => static::normalize($vLabel),
                    'type_flags' => static::extractProductTypeFlags($p->name . ' ' . $vLabel),
                    'colors' => ! empty($vColors) ? $vColors : $prodColors,
                    'own_colors' => $vColors,
                    'flavors' => ! empty($vFlavors) ? $vFlavors : $prodFlavors,
                    'own_flavors' => $vFlavors,
                    'sizes' => $effectiveSizes,
                    'own_sizes' => $vSizes,
                ];
            }

            $tokens = static::normalize($p->name);
            $brandTokens = array_values(array_filter(
                $tokens,
                fn (string $t) => isset($knownBrandLabels[$t])
            ));

            if (count($tokens) >= 2) {
                $prodData[] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'image_path' => $p->primaryImage?->path,
                    'tokens' => $tokens,
                    'brand_tokens' => $brandTokens,
                    'is_beverage' => $isBeverage,
                    'type_flags' => $prodTypeFlags,
                    'models' => $prodModels,
                    'variants' => $p->variants,
                    'variants_meta' => $variantsMeta,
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
                    'detail' => "Cocok SKU Persis ({$sellerSku})",
                ];
                continue;
            }

            // 2. 5-Dimension Match: Judul/Tipe, Merk, Warna, Ukuran, Rasa
            $mpTitle = trim((string) $m->marketplace_product_name);
            $mpVariantName = trim((string) $m->marketplace_sku_name);
            $hasMeaningfulVariant = ! in_array(mb_strtolower($mpVariantName), $ignoredVariants, true);

            if (stripos($mpTitle, ' DAN ') !== false && ! $hasMeaningfulVariant) {
                continue;
            }

            $mpFull = trim($mpTitle . ' ' . ($hasMeaningfulVariant ? $mpVariantName : ''));
            $mpTokens = static::normalize($mpFull);
            if (count($mpTokens) < 2) {
                continue;
            }

            $mvTokens = $hasMeaningfulVariant ? static::normalize($mpVariantName) : [];
            $hasVariantTokens = count($mvTokens) > 0;

            $mpIsBeverage = static::isBeverageOrIngredient($mpFull);
            $mpTypeFlags = static::extractProductTypeFlags($mpFull);
            $mpDetectedBrands = array_values(array_filter(
                $mpTokens,
                fn (string $t) => isset($knownBrandLabels[$t])
            ));

            // Variant Priority for Color, Flavor, and Size!
            // (If MP variant specifies a color/flavor/size, ignore multi-option SEO spam in MP title)
            $mpVarColors = $hasMeaningfulVariant ? static::extractColors($mpVariantName, $mpIsBeverage) : [];
            $mpTitleColors = static::extractColors($mpTitle, $mpIsBeverage);
            $mpColors = ! empty($mpVarColors) ? $mpVarColors : (count($mpTitleColors) === 1 ? $mpTitleColors : []);

            $mpVarFlavors = ($hasMeaningfulVariant && $mpIsBeverage) ? static::extractFlavors($mpVariantName) : [];
            $mpTitleFlavors = $mpIsBeverage ? static::extractFlavors($mpTitle) : [];
            $mpFlavors = ! empty($mpVarFlavors) ? $mpVarFlavors : (count($mpTitleFlavors) === 1 ? $mpTitleFlavors : []);

            $mpVarSizes = $hasMeaningfulVariant ? static::extractSizes($mpVariantName) : [];
            $mpTitleSizes = static::extractSizes($mpTitle);
            $mpEffectiveSizes = $mpTitleSizes;
            foreach ($mpVarSizes as $unit => $vals) {
                $mpEffectiveSizes[$unit] = $vals; // Variant size overrides multi-size title (e.g. '350ml/600ml')
            }

            $mpModels = static::extractModelCodes($mpFull);
            $scoredCandidates = [];

            foreach ($prodData as $pd) {
                if (isset($rejectedSet[(int) $pd['id']])) {
                    continue;
                }

                // --- A. PRODUCT TYPE / CATEGORY GUARD ---
                if ($mpIsBeverage !== $pd['is_beverage']) {
                    continue;
                }

                // --- B. BRAND GUARD (Two-way strict brand verification) ---
                $matchedBrands = [];
                $webNonOtcBrands = array_values(array_diff($pd['brand_tokens'], ['otc']));
                $mpNonOtcBrands = array_values(array_diff($mpDetectedBrands, ['otc']));
                $hasExactModelMatch = ! empty($pd['models']) && count(array_intersect($pd['models'], $mpModels)) === count($pd['models']);

                if (! empty($pd['brand_tokens']) && ! empty($mpDetectedBrands)) {
                    $matchedBrands = array_values(array_intersect($mpDetectedBrands, $pd['brand_tokens']));
                    if (empty($matchedBrands)) {
                        continue;
                    }
                } elseif (empty($pd['brand_tokens']) && ! empty($mpNonOtcBrands) && ! $hasExactModelMatch) {
                    // MP names a specific brand (e.g. Vesper / Hario / Denali), website product does NOT (unless exact model code like 5700 matches) -> reject!
                    continue;
                } elseif (! empty($webNonOtcBrands) && empty($mpDetectedBrands) && ! $hasExactModelMatch) {
                    // Website product is a specific branded item (e.g. Vesper / ZeroHero / Raptor), MP is generic/unbranded -> reject!
                    continue;
                }

                // --- C. MODEL CODE GUARD (e.g. S3 vs S5 vs C3, 7110 vs 7102, T60 vs 600N, OD-15, KB3) ---
                if (! empty($pd['models'])) {
                    $modelOk = true;
                    foreach ($pd['models'] as $webModel) {
                        if (! in_array($webModel, $mpModels, true)) {
                            $modelOk = false;
                            break;
                        }
                    }
                    if (! $modelOk) {
                        continue;
                    }
                }

                // --- D. TITLE SIMILARITY GATE ---
                $interTitle = array_intersect($mpTokens, $pd['tokens']);
                $cntTitle = count($interTitle);
                $minTitleHits = count($pd['tokens']) <= 2 ? 1 : 2;
                if ($cntTitle < $minTitleHits) {
                    continue;
                }

                $unionTitle = count(array_unique(array_merge($mpTokens, $pd['tokens'])));
                $covWebTitle = $cntTitle / count($pd['tokens']);
                $titleScore = ($covWebTitle * 0.70) + (($cntTitle / $unionTitle) * 0.30);

                if ($titleScore < 0.48) {
                    continue;
                }

                // --- E. EVALUATE EACH WEBSITE VARIANT ON FLAVOR, SIZE & COLOR ---
                $bestVarEntry = null;
                $bestVarBonus = -1.0;
                $bestVarReasons = [];
                $tiedVarCount = 0;

                foreach ($pd['variants_meta'] as $vm) {
                    $reasons = [];

                    // 0. Per-variant product type & feature compatibility (e.g. wood handle, built-in thermo, distributor vs tamper)
                    if (! static::areProductTypesCompatible($mpTypeFlags, $vm['type_flags'])) {
                        continue;
                    }

                    // 1. Flavor check (strict for syrup/powder/beverage)
                    if ($pd['is_beverage'] || ! empty($mpFlavors) || ! empty($vm['flavors'])) {
                        if (! empty($mpFlavors)) {
                            if (empty($vm['flavors'])) {
                                continue;
                            }
                            // Every MP flavor must match, and web cannot be a conflicting compound flavor (e.g. Caramel vs Salted Caramel)
                            $fInter = array_intersect($mpFlavors, $vm['flavors']);
                            if (count($fInter) !== count($mpFlavors) || count($fInter) !== count($vm['flavors'])) {
                                continue;
                            }
                            $reasons[] = 'Rasa: ' . implode(', ', array_unique($fInter));
                        } elseif (! empty($vm['flavors'])) {
                            // Web has a specific flavor, MP has none -> unsafe to guess
                            continue;
                        }
                    }

                    // 2. Size / Capacity / Dimension check (ml, gr, mm, cup, cm, oz, v60)
                    $matchedSizeLabels = [];
                    $sizeConflict = false;

                    // Every size specified on website product/variant MUST exist in MP effective sizes
                    foreach ($vm['sizes'] as $unit => $webVals) {
                        if (! isset($mpEffectiveSizes[$unit])) {
                            $sizeConflict = true;
                            break;
                        }
                        $sInter = array_intersect($webVals, $mpEffectiveSizes[$unit]);
                        if (empty($sInter)) {
                            $sizeConflict = true;
                            break;
                        }
                        foreach ($sInter as $sv) {
                            $matchedSizeLabels[] = $sv;
                        }
                    }
                    if ($sizeConflict) {
                        continue;
                    }

                    // Pack/set quantity in MP (even in MP title, e.g. 'Set 4 Pcs') must also match website
                    if (isset($mpEffectiveSizes['pack'])) {
                        $webPacks = $vm['sizes']['pack'] ?? [];
                        if (empty(array_intersect($mpEffectiveSizes['pack'], $webPacks))) {
                            continue;
                        }
                    }

                    // Every size explicitly specified in MP VARIANT must also match website if website has sizes or MP variant is size-based
                    foreach ($mpVarSizes as $unit => $mpVals) {
                        if (isset($vm['sizes'][$unit])) {
                            $sInter = array_intersect($mpVals, $vm['sizes'][$unit]);
                            if (empty($sInter)) {
                                $sizeConflict = true;
                                break;
                            }
                        } else {
                            // MP variant explicitly asks for a size (e.g. '51mm' or '600ml') that website product doesn't mention at all -> reject!
                            $sizeConflict = true;
                            break;
                        }
                    }
                    if ($sizeConflict) {
                        continue;
                    }
                    if (! empty($matchedSizeLabels)) {
                        $reasons[] = 'Ukuran: ' . implode(', ', array_unique($matchedSizeLabels));
                    }

                    // 3. Color check
                    if (! empty($mpColors)) {
                        if (! empty($vm['colors'])) {
                            $cInter = array_intersect($mpColors, $vm['colors']);
                            if (empty($cInter)) {
                                continue; // Color conflict (e.g. Hitam vs Putih/Silver)
                            }
                            $reasons[] = 'Warna: ' . implode(', ', array_unique($cInter));
                        } else {
                            // MP explicitly specifies a color (in variant or unambiguous single-color title)
                            // while website product has no color -> reject so colored SKUs don't match plain stainless/clear items!
                            continue;
                        }
                    } elseif (! empty($vm['own_colors']) && $pd['variants']->count() > 1) {
                        // Website has multi-color variants, MP didn't specify any color -> unsafe to pick a random color
                        continue;
                    }

                    // 4. Multi-variant disambiguation token score
                    $varTokenScore = 0.0;
                    if ($pd['variants']->count() > 1) {
                        $lookupTokens = $hasVariantTokens ? $mvTokens : $mpTokens;
                        $vc = count(array_intersect($lookupTokens, $vm['tokens']));
                        // Also count matched color/size/flavor on this specific variant
                        $attrHits = count($reasons);
                        if ($vc === 0 && $attrHits === 0) {
                            continue;
                        }
                        $varTokenScore = ($vc * 0.5) + ($attrHits * 0.5);
                    } else {
                        if ($hasVariantTokens) {
                            $webCombinedTokens = array_unique(array_merge($pd['tokens'], $vm['tokens']));
                            $vc = count(array_intersect($mvTokens, $webCombinedTokens));
                            if ($vc === 0 && empty($reasons)) {
                                continue;
                            }
                            $varTokenScore = ($vc / max(1, count($mvTokens))) * 0.5 + (min(2, count($reasons)) * 0.25);
                        } else {
                            $varTokenScore = min(2, count($reasons)) * 0.20;
                        }
                    }

                    if ($varTokenScore > $bestVarBonus) {
                        $bestVarBonus = $varTokenScore;
                        $bestVarEntry = $vm;
                        $bestVarReasons = $reasons;
                        $tiedVarCount = 1;
                    } elseif (abs($varTokenScore - $bestVarBonus) < 0.001) {
                        $tiedVarCount++;
                    }
                }

                if (! $bestVarEntry) {
                    continue;
                }
                // If website has multiple variants and MP gave no variant info and >1 variant tied, skip rather than guessing
                if ($pd['variants']->count() > 1 && ! $hasVariantTokens && $tiedVarCount > 1) {
                    continue;
                }

                // Compute final structured score
                $detailParts = [];
                $detailParts[] = 'Judul ' . round($titleScore * 100) . '%';

                $brandBonus = 0.0;
                if (! empty($matchedBrands)) {
                    $brandNames = array_unique(array_map(fn (string $bt) => $knownBrandLabels[$bt] ?? ucfirst($bt), $matchedBrands));
                    $detailParts[] = 'Merk: ' . implode(', ', $brandNames);
                    $brandBonus = 0.06;
                }

                foreach ($bestVarReasons as $r) {
                    $detailParts[] = $r;
                }

                $attrBonus = min(0.18, count($bestVarReasons) * 0.06);
                $score = $hasVariantTokens
                    ? ($titleScore * 0.78) + (min(1.0, $bestVarBonus) * 0.22) + $brandBonus + ($attrBonus * 0.5)
                    : $titleScore + $brandBonus + ($attrBonus * 0.5);

                if ($score >= 0.56) {
                    $scoredCandidates[] = [
                        'pd' => $pd,
                        'variant' => $bestVarEntry['variant'],
                        'score' => $score,
                        'detail' => implode(' • ', $detailParts),
                    ];
                }
            }

            if (! empty($scoredCandidates)) {
                usort($scoredCandidates, fn (array $a, array $b) => $b['score'] <=> $a['score']);
                $topCandidates = array_slice($scoredCandidates, 0, 5);

                $needsTieBreaker = count($topCandidates) >= 2
                    && ($topCandidates[0]['score'] - $topCandidates[1]['score']) < 0.10;
                $mpImgSig = ($needsTieBreaker && $imgDownloadsUsed < 15)
                    ? static::getMarketplaceImageSignature($m->marketplace_image_url, $imgDownloadsUsed)
                    : null;

                $bestCand = null;
                $bestScore = 0.0;

                foreach ($topCandidates as $cand) {
                    $candScore = $cand['score'];
                    $candDetail = $cand['detail'];
                    if ($mpImgSig !== null && ! empty($cand['pd']['image_path'])) {
                        $webImgSig = static::getWebsiteImageSignature($cand['pd']['image_path']);
                        if ($webImgSig !== null) {
                            $imgSim = static::compareImageSignatures($mpImgSig, $webImgSig);
                            $candScore = min(0.999, $cand['score'] + ($imgSim * 0.08));
                            $candDetail .= ' • Gambar ' . round($imgSim * 100) . '%';
                        }
                    }

                    if ($candScore > $bestScore) {
                        $bestScore = $candScore;
                        $bestCand = $cand;
                        $bestCand['detail'] = $candDetail;
                    }
                }

                if ($bestCand && $bestScore >= 0.58) {
                    $candidates[] = [
                        'mp_id' => $m->id,
                        'prod_id' => $bestCand['pd']['id'],
                        'var_id' => $bestCand['variant']->id,
                        'score' => round(min(0.999, $bestScore), 3),
                        'detail' => $bestCand['detail'],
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
                'sync_message' => $c['detail'],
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
            'sync_message' => null,
        ]);
    }

    protected static function isBeverageOrIngredient(string $text): bool
    {
        return (bool) preg_match(
            '/\b(syrup|sirup|powder|bubuk|premix|sauce|saus|concentrate|frappe|denali|flavourlab|flavorlab|labore|labr|jingga|blackbean|monin|torani|davinci|toffin|dripp)\b/iu',
            $text
        );
    }

    /**
     * Extract product type flags so accessories/spareparts never falsely match main units or different parts.
     *
     * @return array<string, bool>
     */
    protected static function extractProductTypeFlags(string $text): array
    {
        $s = mb_strtolower($text);

        return [
            'syrup' => (bool) preg_match('/\b(syrup|sirup)\b/u', $s),
            'powder' => (bool) preg_match('/\b(powder|bubuk|premix)\b/u', $s),
            'sauce' => (bool) preg_match('/\b(sauce|saus)\b/u', $s),
            'paper_filter' => (bool) preg_match('/\b(paper\s*filter|filter\s*paper|kertas\s*saring|kertas\s*kopi)\b/u', $s)
                && ! preg_match('/\b(holder|tempat\s*kertas|stand|rak|box)\b/u', $s),
            'filter_holder' => (bool) preg_match('/\b(paper\s*filter\s*holder|filter\s*paper\s*holder|tempat\s*kertas|filter\s*holder)\b/u', $s),
            'seal_gasket' => (bool) preg_match('/\b(seal|gasket|karet\s*silikon|karet\s*moka|o[\s-]*ring)\b/u', $s),
            'tamping_mat' => (bool) preg_match('/\b(tamping\s*mat|tamping\s*matt|tamper\s*mat|alas\s*tamper)\b/u', $s),
            'knock_box' => (bool) preg_match('/\b(knock\s*box|wadah\s*ampas)\b/u', $s),
            'puck_screen' => (bool) preg_match('/\b(puck\s*screen)\b/u', $s) && ! preg_match('/\b(remover|holder|stand)\b/u', $s),
            'dosing_ring' => (bool) preg_match('/\b(dosing\s*ring|dosing\s*funnel|pembatas\s*porta)\b/u', $s),
            'portafilter' => (bool) preg_match('/\b(portafilter|porta\s*filter)\b/u', $s)
                && ! preg_match('/\b(puck\s*screen|tamping\s*mat|tamper\s*mat|alas\s*tamper|dosing\s*ring|basket|filter\s*basket|holder|wall\s*rack)\b/u', $s),
            'distributor' => (bool) preg_match('/\b(distributor|distribution|distribusi|ocd|macaron)\b/u', $s)
                && ! preg_match('/\b(wdt|needle|jarum)\b/u', $s),
            'wdt_tool' => (bool) preg_match('/\b(wdt|needle|jarum)\b/u', $s),
            'tamper_tool' => (bool) preg_match('/\b(tamper)\b/u', $s)
                && ! preg_match('/\b(tamping\s*mat|tamping\s*matt|tamper\s*mat|alas\s*tamper|station|stand|holder|distributor|distribution|distribusi|ocd|macaron)\b/u', $s),
            'thermometer_tool' => (bool) preg_match('/\b(thermometer|termometer)\b/u', $s)
                && ! preg_match('/\b(kettle|ketel|teko|milk\s*jug|jug)\b/u', $s),
            'with_thermo' => (bool) preg_match('/\b(kettle|ketel|teko|milk\s*jug|jug)\b/u', $s)
                && (bool) preg_match('/\b(thermo|thermometer|termometer)\b/u', $s),
            'wood_feature' => (bool) preg_match('/\b(wood|wooden|kayu)\b/u', $s),
            'chamber' => (bool) preg_match('/\b(chamber|chamberr)\b/u', $s),
            'bayonet' => (bool) preg_match('/\b(bayonet)\b/u', $s),
            'plunger' => (bool) preg_match('/\b(plunger)\b/u', $s),
            'brush' => (bool) preg_match('/\b(brush|sikat|kuas)\b/u', $s),
        ];
    }

    /**
     * @param  array<string, bool>  $a
     * @param  array<string, bool>  $b
     */
    protected static function areProductTypesCompatible(array $a, array $b): bool
    {
        foreach ($a as $flag => $valA) {
            $valB = $b[$flag] ?? false;
            if ($valA !== $valB) {
                return false;
            }
        }

        return true;
    }

    /**
     * Extract canonical colors from text.
     *
     * @return array<int, string>
     */
    protected static function extractColors(string $text, bool $isBeverage = false): array
    {
        $s = mb_strtolower($text);
        if (preg_match('/\bmerah\s+muda\b/u', $s)) {
            $s = (string) preg_replace('/\bmerah\s+muda\b/u', 'pink', $s);
        }
        if (preg_match('/\babu[\s-]*abu\b/u', $s)) {
            $s = (string) preg_replace('/\babu[\s-]*abu\b/u', 'grey', $s);
        }

        // Ignore 'Black Mirror' (Timemore scale model name) when detecting color unless 'black'/'hitam' appears elsewhere
        $sCleaned = (string) preg_replace('/\bblack\s+mirror\b/u', ' ', $s);

        $found = [];
        foreach (self::COLOR_MAP as $token => $canonical) {
            if ($isBeverage && in_array($token, ['brown', 'orange', 'rose', 'olive', 'mint', 'green'], true)) {
                continue;
            }
            if (preg_match('/\b' . preg_quote($token, '/') . '\b/u', $sCleaned)) {
                $found[$canonical] = true;
            }
        }

        // Handle 'coklat'/'cokelat' as color ONLY on non-beverage equipment (e.g. Apron Cokelat)
        if (! $isBeverage && preg_match('/\b(coklat|cokelat)\b/u', $sCleaned)) {
            $found['Coklat'] = true;
        }

        return array_keys($found);
    }

    /**
     * Extract canonical flavors from beverage/syrup/powder text.
     *
     * @return array<int, string>
     */
    protected static function extractFlavors(string $text): array
    {
        $s = mb_strtolower($text);
        $s = (string) preg_replace('/[^a-z0-9\s]+/u', ' ', $s);
        $s = trim((string) preg_replace('/\s+/', ' ', $s));

        $found = [];
        foreach (self::FLAVOR_MAP as $phrase => $canonical) {
            if (preg_match('/\b' . preg_quote($phrase, '/') . '\b/u', $s)) {
                $found[$canonical] = true;
                // Mask matched phrase so 'salted caramel' doesn't also emit standalone 'Caramel', or 'green tea' emit 'Tea'
                $s = (string) preg_replace('/\b' . preg_quote($phrase, '/') . '\b/u', ' ', $s);
            }
        }

        return array_keys($found);
    }

    /**
     * Extract structured sizes grouped by unit family (ml, gr, mm, cup, cm, oz, w, bar, v60).
     *
     * @return array<string, array<int, string>>
     */
    protected static function extractSizes(string $text): array
    {
        $s = static::normalizeUnitsString(mb_strtolower($text));
        $sizes = [];

        if (preg_match_all('/(?<![0-9.,])(\d+(?:[.,]\d+)?)(ml|mm|gr|oz|cm|cup|bar|w)\b/i', $s, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $val = str_replace(',', '.', $m[1]);
                $unit = strtolower($m[2]);
                $sizes[$unit][] = $val . $unit;
            }
        }

        // V60 / Wave dripper & filter size codes: 01 vs 02 (e.g. V60 01, V60 02, V01, V02, VCS-02, Wave 155 vs 185)
        if (preg_match_all('/\b(?:v60[\s-]*|vcs[\s-]*|wave[\s-]*|v)(01|02|03|155|185)\b/i', mb_strtolower($text), $vMatches)) {
            foreach ($vMatches[1] as $vm) {
                $sizes['vsize'][] = strtolower($vm);
            }
        } elseif (preg_match('/\b(dripper|paper\s*filter|filter\s*paper|kertas|server)\b/i', $text)
            && preg_match_all('/\b(01|02|155|185)\b/', $text, $vMatches2)
        ) {
            foreach ($vMatches2[1] as $vm) {
                $sizes['vsize'][] = $vm;
            }
        }

        // Multi-item set / pack count (2..30 pcs/set, excluding paper filter counts like 40/50/100 pcs)
        if (preg_match_all('/\b(?:set\s*(\d{1,2})(?:\s*(?:pcs|item|items))?|(\d{1,2})\s*set|(\d{1,2})\s*pcs|isi\s*(\d{1,2}))\b/iu', $text, $pMatches, PREG_SET_ORDER)) {
            foreach ($pMatches as $pm) {
                $num = (int) (($pm[1] ?? '') !== '' ? $pm[1] : (($pm[2] ?? '') !== '' ? $pm[2] : (($pm[3] ?? '') !== '' ? $pm[3] : ($pm[4] ?? 0))));
                if ($num >= 2 && $num <= 30) {
                    $sizes['pack'][] = $num . 'set';
                }
            }
        }

        foreach ($sizes as $u => $list) {
            $sizes[$u] = array_values(array_unique($list));
        }

        return $sizes;
    }

    /**
     * Extract distinct alphanumeric model codes (e.g. S3, S5, C2, C3, B75, T60, 600N, 7110, M1192, OD15, KB3, FCM3601).
     *
     * @return array<int, string>
     */
    protected static function extractModelCodes(string $text): array
    {
        $s = static::normalizeUnitsString(mb_strtolower($text));
        // Remove already-parsed unit tokens so '600ml' or '58mm' aren't treated as model codes
        $s = (string) preg_replace('/(?<![0-9.,])\d+(?:[.,]\d+)?(ml|mm|gr|oz|cm|cup|bar|w|mah|pcs|slot)\b/i', ' ', $s);
        // Collapse hyphenated model codes like 'od-15' -> 'od15', 'kb-3' -> 'kb3', 'hy-2705' -> 'hy2705', 'vcs-02' -> 'vcs02'
        $s = (string) preg_replace('/\b([a-z]{1,4})-(\d{1,4}[a-z]?)\b/i', '$1$2', $s);

        $codes = [];
        $ignoreModels = ['v60', '304', 'sus304', '220v', '100', '200', '360', '180'];

        // Alphanumeric codes (e.g. c2, c3, s3, s5, b75, t60, 600n, m1192, od15, kb3, fcm3601, kf15, s24)
        if (preg_match_all('/\b(?:[a-z]{1,4}\d{1,4}[a-z]?|\d{3,4}[a-z]{1,2})\b/i', $s, $m1)) {
            foreach ($m1[0] as $code) {
                $c = strtolower($code);
                if (! in_array($c, $ignoreModels, true)) {
                    $codes[$c] = true;
                }
            }
        }

        // Pure 4-digit machine model numbers (e.g. 7110, 7102, 3601, 3605, 900n/900)
        if (preg_match_all('/\b\d{4}\b/', $s, $m2)) {
            foreach ($m2[0] as $num4) {
                if ((int) $num4 < 1990 || (int) $num4 > 2035) {
                    $codes[$num4] = true;
                }
            }
        }

        return array_keys($codes);
    }

    protected static function normalizeUnitsString(string $text): string
    {
        // Separate Shopee comma-joined variant tokens like 'Navy,500 ml' -> 'Navy 500 ml' while preserving decimals like '1,7mm'
        $s = (string) preg_replace('/(?<!\d),|,(?!\d)/', ' ', $text);
        $s = (string) preg_replace('/\b(\d+(?:[.,]\d+)?)\s*(ml|mm|gr|g|kg|liter|litre|lt|l|cc|cl|w|oz|bar|cups|cup|cm|mah|pcs|slot)\b/i', '$1$2', $s);
        $s = (string) preg_replace('/\b(\d+)cups\b/i', '$1cup', $s);
        $s = (string) preg_replace('/\b(\d+)g\b/i', '$1gr', $s);
        $s = (string) preg_replace('/\b(\d+(?:[.,]\d+)?)cc\b/i', '$1ml', $s);
        $s = (string) preg_replace('/\b(\d+(?:[.,]\d+)?)(?:liter|litre|lt)\b/i', '$1l', $s);

        // Canonicalize cl -> ml (e.g. 22cl -> 220ml, 16cl -> 160ml)
        $s = (string) preg_replace_callback('/\b(\d+(?:[.,]\d+)?)cl\b/i', function (array $m): string {
            $ml = (int) round(((float) str_replace(',', '.', $m[1])) * 10);
            return $ml . 'ml';
        }, $s);

        // Canonicalize kg -> gr (e.g. 1kg -> 1000gr) and l -> ml (e.g. 1.1l -> 1100ml)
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

        // Collapse synonyms into a SINGLE canonical token so multi-word brands/colors never inflate token hit counts
        $synonyms = [
            'one two cups' => 'otc',
            'one two cup' => 'otc',
            'onetwocups' => 'otc',
            'onetwocup' => 'otc',
            'flavorlab' => 'flavourlab',
            'labr' => 'labore',
            'mokapot' => 'moka pot',
            'phonix' => 'phoenix',
            'zero hero' => 'zerohero',
            'chesnut' => 'chestnut',
            'griner' => 'grinder',
            'penggiling' => 'grinder',
            'leher angsa' => 'gooseneck',
            'ketel' => 'kettle',
            'teko' => 'kettle',
            'gagang' => 'handle',
            'kayu' => 'wood',
            'distribusi' => 'distributor',
            'distribution' => 'distributor',
            'timbangan' => 'scale',
            'termometer' => 'thermometer',
            'kaca' => 'glass',
            'botol' => 'bottle',
            'sirup' => 'syrup',
            'bubuk' => 'powder',
            'sikat' => 'brush',
            'kuas' => 'brush',
            'tamping matt' => 'tamping mat',
            'greentea' => 'matcha',
            'green tea' => 'matcha',
            'redvelvet' => 'red velvet',
            'cokelat' => 'chocolate',
            'coklat' => 'chocolate',
            'choco' => 'chocolate',
            'karamel' => 'caramel',
            'vanila' => 'vanilla',
            'stroberi' => 'strawberry',
            'alpukat' => 'avocado',
            'hitam' => 'black',
            'putih' => 'white',
            'merah' => 'red',
            'biru' => 'blue',
            'hijau' => 'green',
            'abu abu' => 'grey',
            'abu-abu' => 'grey',
            'abu' => 'grey',
            'gray' => 'grey',
            'emas' => 'gold',
            'perak' => 'silver',
            'ungu' => 'purple',
            'kuning' => 'yellow',
            'transparan' => 'clear',
            'transparent' => 'clear',
            'bening' => 'clear',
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
            'all', 'variant', 'variants', 'premium', 'cafe', 'minuman',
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
