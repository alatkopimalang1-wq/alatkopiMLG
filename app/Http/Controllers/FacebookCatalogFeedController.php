<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\VariantHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class FacebookCatalogFeedController extends Controller
{
    /**
     * Generate official XML product feed for Meta Commerce Manager / Facebook & Instagram Shop.
     */
    public function xml(): Response
    {
        $xml = Cache::remember('facebook_catalog_feed_xml', 1800, function () {
            return $this->buildXmlFeed();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Generate CSV product feed as an alternative format.
     */
    public function csv(): Response
    {
        $csv = Cache::remember('facebook_catalog_feed_csv', 1800, function () {
            return $this->buildCsvFeed();
        });

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'inline; filename="facebook-catalog.csv"',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    protected function resolveImageUrl(?string $path, string $appUrl): string
    {
        if (empty($path)) {
            return $appUrl . '/brand/logo-circle.png';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/storage/') || str_starts_with($path, 'storage/')) {
            return $appUrl . '/' . ltrim($path, '/');
        }

        return $appUrl . '/storage/' . ltrim($path, '/');
    }

    /**
     * @return array<int, string>
     */
    protected function getProductGalleryImages(Product $product, string $appUrl): array
    {
        $urls = [];

        $sorted = $product->images->sortByDesc('is_primary')->sortBy('sort_order');
        foreach ($sorted as $img) {
            if (! empty($img->path)) {
                $urls[] = $this->resolveImageUrl($img->path, $appUrl);
            }
        }

        if (empty($urls) && ! empty($product->all_images) && is_array($product->all_images)) {
            foreach ($product->all_images as $img) {
                $path = is_array($img) ? ($img['path'] ?? null) : (is_string($img) ? $img : null);
                if (! empty($path)) {
                    $urls[] = $this->resolveImageUrl($path, $appUrl);
                }
            }
        }

        $urls = array_values(array_unique($urls));

        return ! empty($urls) ? $urls : [$appUrl . '/brand/logo-circle.png'];
    }

    protected function resolveCategoryName(?Category $category): string
    {
        if (! $category) {
            return '';
        }

        $translated = $category->getTranslation('name', 'id');
        if (is_string($translated) && trim($translated) !== '') {
            return trim($translated);
        }

        if (is_array($category->name)) {
            return trim((string) ($category->name['id'] ?? reset($category->name) ?: ''));
        }

        return trim((string) $category->name);
    }

    /**
     * Build website category hierarchy (Parent > Child) for Meta `product_type`.
     */
    protected function resolveProductType(Product $product): string
    {
        if ($product->categories->isEmpty()) {
            return 'Peralatan Kopi';
        }

        // Prefer child category so full hierarchy "Parent > Child" is preserved
        $primary = $product->categories->first(fn (Category $c) => ! empty($c->parent_id))
            ?: $product->categories->first();

        $name = $this->resolveCategoryName($primary);
        if ($name === '') {
            return 'Peralatan Kopi';
        }

        if ($primary && $primary->parent) {
            $parentName = $this->resolveCategoryName($primary->parent);
            if ($parentName !== '' && strcasecmp($parentName, $name) !== 0) {
                return "{$parentName} > {$name}";
            }
        }

        return $name;
    }

    /**
     * Map product to appropriate Google & Meta product taxonomy category.
     *
     * @return array{google: string, fb: string}
     */
    protected function resolveTaxonomyCategories(Product $product, string $productType): array
    {
        $haystack = strtolower($productType . ' ' . ($product->getTranslation('name', 'id') ?: $product->name));

        $isCoffeeBean = (str_contains($haystack, 'biji kopi') || str_contains($haystack, 'roast bean') || str_contains($haystack, 'single origin'))
            && ! str_contains($haystack, 'mesin')
            && ! str_contains($haystack, 'grinder')
            && ! str_contains($haystack, 'alat');

        if ($isCoffeeBean) {
            return [
                'google' => 'Food, Beverages & Tobacco > Beverages > Coffee',
                'fb' => 'food > beverages > coffee',
            ];
        }

        if (str_contains($haystack, 'espresso') || str_contains($haystack, 'grinder') || str_contains($haystack, 'mesin')) {
            return [
                'google' => 'Home & Garden > Kitchen & Dining > Kitchen Appliances > Coffee Makers & Espresso Machines',
                'fb' => 'home > kitchen & dining > kitchen appliances',
            ];
        }

        return [
            'google' => 'Home & Garden > Kitchen & Dining > Kitchen Tools & Utensils',
            'fb' => 'home > kitchen & dining > kitchen tools & utensils',
        ];
    }

    /**
     * Build normalized catalog rows (one row per variant, or per product when no variants exist).
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildCatalogRows(): array
    {
        $products = Product::active()
            ->forWebsite()
            ->with(['variants', 'images', 'categories.parent'])
            ->orderBy('id', 'desc')
            ->get();

        $appUrl = rtrim(config('app.url', 'https://alatkopimalang.co.id'), '/');
        $rows = [];

        foreach ($products as $product) {
            $productName = trim((string) ($product->getTranslation('name', 'id') ?: $product->name));
            $rawDesc = $product->getTranslation('description', 'id') ?: ($product->short_description ?: $productName);
            $productDescription = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags((string) $rawDesc))), 0, 4900);
            if ($productDescription === '') {
                $productDescription = $productName;
            }

            $productLink = $appUrl . '/shop/' . $product->slug;
            $gallery = $this->getProductGalleryImages($product, $appUrl);
            $primaryImage = $gallery[0];
            $brandName = trim((string) ($product->series ?: $product->origin ?: '')) ?: 'Alat Kopi Malang';
            $productType = $this->resolveProductType($product);
            $taxonomy = $this->resolveTaxonomyCategories($product, $productType);
            $isPreorder = (bool) $product->is_preorder;

            if ($product->variants->isNotEmpty()) {
                $hasMultipleVariants = $product->variants->count() > 1;

                foreach ($product->variants as $variant) {
                    $variantId = $variant->sku && trim($variant->sku) !== '' ? trim($variant->sku) : 'VAR-' . $variant->id;
                    $formattedVar = VariantHelper::formatLabel($variant->label);
                    $variantTitle = $productName . ($formattedVar !== '' && strtolower($formattedVar) !== 'standard' ? ' - ' . $formattedVar : '');

                    $activePrice = (float) ($variant->price ?: $product->min_price ?: 0);
                    $originalPrice = (float) ($variant->original_price ?: 0);
                    $hasSale = $originalPrice > $activePrice && $activePrice > 0;

                    $isOutOfStock = ($variant->stock_status === 'out_of_stock' || $product->stock_status === 'out_of_stock');
                    $availability = $isOutOfStock
                        ? 'out of stock'
                        : ($isPreorder ? 'preorder' : 'in stock');

                    $stockQty = max(0, (int) ($variant->stock ?? 0));
                    $variantImage = ! empty($variant->image_url)
                        ? $this->resolveImageUrl($variant->image_url, $appUrl)
                        : $primaryImage;
                    $additionalImages = array_values(array_slice(array_filter($gallery, fn ($u) => $u !== $variantImage), 0, 10));

                    $rows[] = [
                        'id' => $variantId,
                        'item_group_id' => $hasMultipleVariants ? (string) $product->id : '',
                        'title' => $variantTitle,
                        'description' => $productDescription,
                        'availability' => $availability,
                        'condition' => 'new',
                        'price' => number_format($hasSale ? $originalPrice : $activePrice, 2, '.', '') . ' IDR',
                        'sale_price' => $hasSale ? number_format($activePrice, 2, '.', '') . ' IDR' : '',
                        'link' => $productLink,
                        'image_link' => $variantImage,
                        'additional_image_links' => $additionalImages,
                        'brand' => $brandName,
                        'product_type' => $productType,
                        'google_product_category' => $taxonomy['google'],
                        'fb_product_category' => $taxonomy['fb'],
                        'additional_variant_attribute' => ($hasMultipleVariants && $formattedVar !== '') ? 'Varian:' . $formattedVar : '',
                        'quantity_to_sell_on_facebook' => $stockQty,
                    ];
                }
            } else {
                $productId = $product->sku && trim($product->sku) !== '' ? trim($product->sku) : 'PRD-' . $product->id;
                $activePrice = (float) ($product->min_price ?: 0);
                $availability = ($product->stock_status === 'out_of_stock')
                    ? 'out of stock'
                    : ($isPreorder ? 'preorder' : 'in stock');
                $stockQty = max(0, (int) ($product->stock ?? 0));
                $additionalImages = array_values(array_slice(array_filter($gallery, fn ($u) => $u !== $primaryImage), 0, 10));

                $rows[] = [
                    'id' => $productId,
                    'item_group_id' => '',
                    'title' => $productName,
                    'description' => $productDescription,
                    'availability' => $availability,
                    'condition' => 'new',
                    'price' => number_format($activePrice, 2, '.', '') . ' IDR',
                    'sale_price' => '',
                    'link' => $productLink,
                    'image_link' => $primaryImage,
                    'additional_image_links' => $additionalImages,
                    'brand' => $brandName,
                    'product_type' => $productType,
                    'google_product_category' => $taxonomy['google'],
                    'fb_product_category' => $taxonomy['fb'],
                    'additional_variant_attribute' => '',
                    'quantity_to_sell_on_facebook' => $stockQty,
                ];
            }
        }

        return $rows;
    }

    protected function buildXmlFeed(): string
    {
        $appUrl = rtrim(config('app.url', 'https://alatkopimalang.co.id'), '/');
        $appName = config('app.name', 'Alat Kopi Malang');
        $rows = $this->buildCatalogRows();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">' . "\n";
        $xml .= "  <channel>\n";
        $xml .= '    <title>' . htmlspecialchars($appName, ENT_XML1, 'UTF-8') . "</title>\n";
        $xml .= '    <link>' . htmlspecialchars($appUrl, ENT_XML1, 'UTF-8') . "</link>\n";
        $xml .= '    <description>Katalog Produk Resmi ' . htmlspecialchars($appName, ENT_XML1, 'UTF-8') . "</description>\n";

        foreach ($rows as $row) {
            $xml .= "    <item>\n";
            $xml .= '      <g:id>' . htmlspecialchars($row['id'], ENT_XML1, 'UTF-8') . "</g:id>\n";
            if ($row['item_group_id'] !== '') {
                $xml .= '      <g:item_group_id>' . htmlspecialchars($row['item_group_id'], ENT_XML1, 'UTF-8') . "</g:item_group_id>\n";
            }
            $xml .= '      <g:title><![CDATA[' . $row['title'] . "]]></g:title>\n";
            $xml .= '      <g:description><![CDATA[' . $row['description'] . "]]></g:description>\n";
            $xml .= '      <g:link>' . htmlspecialchars($row['link'], ENT_XML1, 'UTF-8') . "</g:link>\n";
            $xml .= '      <g:image_link>' . htmlspecialchars($row['image_link'], ENT_XML1, 'UTF-8') . "</g:image_link>\n";
            foreach ($row['additional_image_links'] as $extraImg) {
                $xml .= '      <g:additional_image_link>' . htmlspecialchars($extraImg, ENT_XML1, 'UTF-8') . "</g:additional_image_link>\n";
            }
            $xml .= '      <g:brand>' . htmlspecialchars($row['brand'], ENT_XML1, 'UTF-8') . "</g:brand>\n";
            $xml .= '      <g:condition>' . $row['condition'] . "</g:condition>\n";
            $xml .= '      <g:availability>' . $row['availability'] . "</g:availability>\n";
            $xml .= '      <g:price>' . $row['price'] . "</g:price>\n";
            if ($row['sale_price'] !== '') {
                $xml .= '      <g:sale_price>' . $row['sale_price'] . "</g:sale_price>\n";
            }
            $xml .= '      <g:quantity_to_sell_on_facebook>' . (int) $row['quantity_to_sell_on_facebook'] . "</g:quantity_to_sell_on_facebook>\n";
            $xml .= '      <g:product_type><![CDATA[' . $row['product_type'] . "]]></g:product_type>\n";
            $xml .= '      <g:google_product_category>' . htmlspecialchars($row['google_product_category'], ENT_XML1, 'UTF-8') . "</g:google_product_category>\n";
            $xml .= '      <g:fb_product_category>' . htmlspecialchars($row['fb_product_category'], ENT_XML1, 'UTF-8') . "</g:fb_product_category>\n";
            if ($row['additional_variant_attribute'] !== '') {
                $xml .= '      <g:additional_variant_attribute><![CDATA[' . $row['additional_variant_attribute'] . "]]></g:additional_variant_attribute>\n";
            }
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= "</rss>\n";

        return $xml;
    }

    protected function buildCsvFeed(): string
    {
        $rows = $this->buildCatalogRows();

        $output = fopen('php://temp', 'r+');
        fputcsv($output, [
            'id',
            'item_group_id',
            'title',
            'description',
            'availability',
            'condition',
            'price',
            'sale_price',
            'link',
            'image_link',
            'additional_image_link',
            'brand',
            'product_type',
            'google_product_category',
            'fb_product_category',
            'additional_variant_attribute',
            'quantity_to_sell_on_facebook',
        ]);

        foreach ($rows as $row) {
            fputcsv($output, [
                $row['id'],
                $row['item_group_id'],
                $row['title'],
                $row['description'],
                $row['availability'],
                $row['condition'],
                $row['price'],
                $row['sale_price'],
                $row['link'],
                $row['image_link'],
                implode(',', $row['additional_image_links']),
                $row['brand'],
                $row['product_type'],
                $row['google_product_category'],
                $row['fb_product_category'],
                $row['additional_variant_attribute'],
                $row['quantity_to_sell_on_facebook'],
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }
}
