<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class FixedBundle extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner_image',
        'discount_percent',
        'is_active',
        'show_in_pos',
        'sort_order',
    ];

    protected $casts = [
        'discount_percent' => 'float',
        'is_active' => 'boolean',
        'show_in_pos' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(FixedBundleItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForPos(Builder $query): Builder
    {
        return $query->where('show_in_pos', true);
    }

    public function marketplaceMappings(): HasMany
    {
        return $this->hasMany(MarketplaceProductMapping::class);
    }

    /**
     * Paket yang memuat varian tertentu sebagai komponen.
     */
    public function scopeContainingVariant(Builder $query, int $variantId): Builder
    {
        return $query->whereHas('items', fn ($q) => $q->where('product_variant_id', $variantId));
    }

    /**
     * Stok paket yang bisa dijual = jumlah paket utuh yang bisa dirakit dari stok komponen
     * (min(floor(stok varian / qty per paket))). Komponen Pre-Order tidak membatasi stok.
     */
    public function availableStock(): int
    {
        $this->loadMissing(['items.product', 'items.variant']);

        $max = null;
        $hasComponent = false;

        foreach ($this->items as $item) {
            $variant = $item->variant;
            $product = $item->product ?? $variant?->product;
            if (! $variant) {
                continue;
            }
            $hasComponent = true;
            $qty = max(1, (int) ($item->quantity ?? 1));

            $isPreorder = (bool) ($product?->is_preorder ?? false)
                || $product?->stock_status === 'pre_order'
                || $variant->stock_status === 'pre_order';

            if ($isPreorder) {
                if ($product?->stock_status === 'out_of_stock') {
                    return 0;
                }
                continue;
            }

            $possible = intdiv(max(0, (int) ($variant->stock ?? 0)), $qty);
            $max = $max === null ? $possible : min($max, $possible);
        }

        if (! $hasComponent) {
            return 0;
        }

        return $max ?? 0;
    }

    /**
     * Kurangi stok setiap komponen untuk sejumlah paket yang terjual.
     *
     * @return array<int, ProductVariant> varian komponen yang stoknya berubah
     */
    public function deductComponentStock(int $bundleQty): array
    {
        if ($bundleQty <= 0) {
            return [];
        }

        $this->loadMissing(['items']);
        $changed = [];

        \Illuminate\Support\Facades\DB::transaction(function () use ($bundleQty, &$changed) {
            foreach ($this->items as $item) {
                if (! $item->product_variant_id) {
                    continue;
                }

                $variant = ProductVariant::with('product')->lockForUpdate()->find($item->product_variant_id);
                if (! $variant) {
                    continue;
                }
                if ($variant->product && ($variant->product->is_preorder || $variant->product->stock_status === 'pre_order')) {
                    continue;
                }

                $deduct = max(1, (int) ($item->quantity ?? 1)) * $bundleQty;
                $variant->stock = max(0, (int) ($variant->stock ?? 0) - $deduct);
                $variant->stock_status = $variant->stock > 0 ? 'in_stock' : 'out_of_stock';
                $variant->save();
                $variant->product?->syncStockFromVariants();

                $changed[$variant->id] = $variant;
            }
        });

        return array_values($changed);
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk-bundling';
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /**
     * Serialize this fixed bundle into a ProductCard-compatible payload.
     */
    public function toProductCardArray(): array
    {
        $this->loadMissing(['items.product.primaryImage', 'items.variant']);

        $discountPct = max(0.0, min(100.0, (float) ($this->discount_percent ?? 0)));
        $totalNormal = 0.0;
        $totalDiscounted = 0.0;
        $isOutOfStock = false;

        foreach ($this->items as $item) {
            $prod = $item->product;
            $variant = $item->variant;
            if (! $prod || ! $variant) {
                continue;
            }
            $qty = max(1, (int) ($item->quantity ?? 1));
            $base = (float) $variant->price;
            $normal = (float) ($variant->original_price ?: $base);
            $discounted = (float) round($base * (1 - ($discountPct / 100)));

            $totalNormal += $normal * $qty;
            $totalDiscounted += $discounted * $qty;

            $isPreorder = (bool) ($prod->is_preorder ?? false)
                || $prod->stock_status === 'pre_order'
                || $variant->stock_status === 'pre_order';

            if ($isPreorder) {
                if ($prod->stock_status === 'out_of_stock') {
                    $isOutOfStock = true;
                }
            } else {
                if ($prod->stock_status === 'out_of_stock'
                    || $variant->stock_status === 'out_of_stock'
                    || (int) ($variant->stock ?? 0) < $qty) {
                    $isOutOfStock = true;
                }
            }
        }

        $itemsCount = $this->items->count();
        $firstImage = $this->banner_image
            ?: $this->items->first()?->variant?->image
            ?: $this->items->first()?->product?->primaryImage?->path;

        return [
            'id' => 2000000 + $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'series' => 'paket-bundling',
            'series_label' => 'Produk Bundling',
            'origin' => 'Produk Bundling',
            'tasting_notes' => $this->description ?: "Paket hemat {$itemsCount} produk pilihan",
            'freshness_days' => 0,
            'min_price' => $totalDiscounted,
            'max_price' => $totalDiscounted,
            'is_featured' => true,
            'is_new' => false,
            'is_preorder' => false,
            'is_flash_sale' => false,
            'status' => 'active',
            'stock_status' => $isOutOfStock ? 'out_of_stock' : 'in_stock',
            'is_out_of_stock' => $isOutOfStock,
            'is_bundle' => true,
            'bundle_type' => 'fixed',
            'bundle_url' => "/produk-bundling/{$this->slug}",
            'slots_count' => $itemsCount,
            'max_discount_percent' => $discountPct,
            'images' => $firstImage ? [[
                'id' => 0,
                'product_id' => 0,
                'path' => $firstImage,
                'alt' => $this->name,
                'sort_order' => 0,
                'is_primary' => true,
            ]] : [],
            'variants' => [[
                'id' => 2000000 + $this->id,
                'product_id' => 2000000 + $this->id,
                'label' => "{$itemsCount} Produk",
                'weight_grams' => 0,
                'price' => $totalDiscounted,
                'original_price' => $totalNormal > $totalDiscounted ? $totalNormal : null,
                'stock_status' => $isOutOfStock ? 'out_of_stock' : 'in_stock',
            ]],
        ];
    }

    /**
     * Serialize this fixed bundle for POS catalog.
     */
    public function toPosArray(): array
    {
        $this->loadMissing(['items.product.primaryImage', 'items.product.images', 'items.variant']);

        $discountPct = max(0.0, min(100.0, (float) ($this->discount_percent ?? 0)));
        $totalDiscounted = 0.0;
        $isOutOfStock = false;
        $maxBundleStock = null;
        $posItems = [];

        foreach ($this->items as $item) {
            $prod = $item->product;
            $variant = $item->variant;
            if (! $prod || ! $variant) {
                continue;
            }
            $qty = max(1, (int) ($item->quantity ?? 1));
            $base = (float) $variant->price;
            $discounted = (float) round($base * (1 - ($discountPct / 100)));
            $totalDiscounted += $discounted * $qty;

            $isPreorder = (bool) ($prod->is_preorder ?? false)
                || $prod->stock_status === 'pre_order'
                || $variant->stock_status === 'pre_order';

            $vStock = (int) ($variant->stock ?? 0);
            if ($isPreorder) {
                if ($prod->stock_status === 'out_of_stock') {
                    $isOutOfStock = true;
                    $maxBundleStock = 0;
                }
            } else {
                if ($prod->stock_status === 'out_of_stock'
                    || $variant->stock_status === 'out_of_stock'
                    || $vStock < $qty) {
                    $isOutOfStock = true;
                    $maxBundleStock = 0;
                } else {
                    $possible = intdiv($vStock, $qty);
                    $maxBundleStock = $maxBundleStock === null ? $possible : min($maxBundleStock, $possible);
                }
            }

            $itemImg = $variant->image ?: $prod->primaryImage?->url ?: $prod->images->first()?->url;
            if ($itemImg && ! str_starts_with($itemImg, '/') && ! str_starts_with($itemImg, 'http')) {
                $itemImg = \Illuminate\Support\Facades\Storage::url($itemImg);
            }

            $posItems[] = [
                'product_id' => $prod->id,
                'product_name' => $prod->name,
                'variant_id' => $variant->id,
                'variant_label' => $variant->label ?: 'Standar',
                'price' => $base,
                'cost_price' => $variant->cost_price !== null ? (float) $variant->cost_price : 0.0,
                'quantity' => $qty,
                'stock' => $vStock,
                'is_preorder' => $isPreorder,
                'image' => $itemImg ?: '/brand/logo-circle.png',
            ];
        }

        if ($posItems === []) {
            $isOutOfStock = true;
            $maxBundleStock = 0;
        }
        $effectiveStock = $isOutOfStock ? 0 : ($maxBundleStock ?? 99);

        $firstImage = $this->banner_image
            ?: $this->items->first()?->variant?->image
            ?: $this->items->first()?->product?->primaryImage?->path;

        if ($firstImage && ! str_starts_with($firstImage, '/') && ! str_starts_with($firstImage, 'http')) {
            $firstImage = \Illuminate\Support\Facades\Storage::url($firstImage);
        }

        $itemsCount = count($posItems);

        return [
            'id' => 2000000 + $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'series' => 'paket-bundling',
            'series_label' => 'Produk Bundling',
            'series_badge_color' => 'emerald',
            'category_id' => null,
            'category_name' => 'Produk Bundling',
            'category_slug' => 'produk-bundling',
            'category_ids' => [],
            'image' => $firstImage ?: '/brand/logo-circle.png',
            'price' => $totalDiscounted,
            'min_price' => $totalDiscounted,
            'max_price' => $totalDiscounted,
            'is_preorder' => false,
            'stock' => $effectiveStock,
            'stock_status' => $isOutOfStock ? 'out_of_stock' : 'in_stock',
            'is_out_of_stock' => $isOutOfStock,
            'is_fixed_bundle' => true,
            'discount_percent' => $discountPct,
            'fixed_bundle_items' => $posItems,
            'variants' => [[
                'id' => 2000000 + $this->id,
                'label' => "{$itemsCount} Produk",
                'price' => $totalDiscounted,
                'original_price' => null,
                'cost_price' => 0.0,
                'weight_grams' => 0,
                'sku' => null,
                'stock' => $effectiveStock,
                'stock_status' => $isOutOfStock ? 'out_of_stock' : 'in_stock',
            ]],
        ];
    }
}
