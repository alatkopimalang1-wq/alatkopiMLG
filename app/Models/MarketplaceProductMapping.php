<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketplaceProductMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform',
        'product_id',
        'product_variant_id',
        'fixed_bundle_id',
        'suggested_product_id',
        'suggested_product_variant_id',
        'suggested_score',
        'rejected_product_ids',
        'marketplace_product_id',
        'marketplace_product_name',
        'marketplace_image_url',
        'marketplace_sku_id',
        'marketplace_sku_name',
        'seller_sku',
        'last_synced_stock',
        'marketplace_stock',
        'marketplace_price',
        'last_synced_at',
        'sync_status',
        'sync_message',
        'marketplace_status',
    ];

    /**
     * Mapping yang sudah terhubung ke produk website ATAU paket bundling.
     */
    public function scopeConnected($query)
    {
        return $query->where(fn ($q) => $q->whereNotNull('product_id')->orWhereNotNull('fixed_bundle_id'));
    }

    public function scopeActiveMarketplace($query)
    {
        return $query->where('marketplace_status', 'ACTIVATE');
    }

    protected $casts = [
        'last_synced_stock' => 'integer',
        'marketplace_stock' => 'integer',
        'marketplace_price' => 'decimal:2',
        'suggested_score' => 'float',
        'rejected_product_ids' => 'array',
        'last_synced_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function fixedBundle(): BelongsTo
    {
        return $this->belongsTo(FixedBundle::class);
    }

    public function suggestedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'suggested_product_id');
    }

    public function suggestedVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'suggested_product_variant_id');
    }

    public function getIsBundleAttribute(): bool
    {
        return ! empty($this->fixed_bundle_id);
    }

    public function getIsConnectedAttribute(): bool
    {
        return ! empty($this->product_id) || ! empty($this->fixed_bundle_id);
    }

    public function getPlatformLabelAttribute(): string
    {
        return match ($this->platform) {
            'shopee' => 'Shopee',
            'tiktok' => 'TikTok Shop',
            default => ucfirst((string) $this->platform),
        };
    }

    public function getRealWebsiteStockAttribute(): ?int
    {
        if (! $this->is_connected) {
            return null;
        }

        if ($this->is_bundle) {
            return $this->fixedBundle ? $this->fixedBundle->availableStock() : 0;
        }

        if ($this->variant) {
            return (int) ($this->variant->stock ?? 0);
        }

        if ($this->product) {
            return (int) ($this->product->stock ?? 0);
        }

        return null;
    }

    public function getWebsiteStockAttribute(): ?int
    {
        return $this->real_website_stock;
    }

    public function getWebsiteImageUrlAttribute(): ?string
    {
        if (! $this->is_connected) {
            return null;
        }

        if ($this->is_bundle) {
            $bundle = $this->fixedBundle;
            $firstItem = $bundle?->items?->first();
            $raw = $bundle?->banner_image
                ?: ($firstItem?->variant?->image
                    ?: ($firstItem?->product ? \App\Filament\Support\ProductSelectOptions::imageUrl($firstItem->product) : null));
        } else {
            $raw = null;
        }

        $raw = $raw ?: $this->variant?->image
            ?: ($this->product?->primaryImage?->path
                ?? $this->product?->images?->first(fn ($img) => ! empty($img->path))?->path
                ?? $this->product?->variants?->first(fn ($v) => ! empty($v->image))?->image);

        if (empty($raw)) {
            return null;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $cleanPath = ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', trim($raw)), '/');

        return $cleanPath !== '' ? asset('storage/' . $cleanPath) : null;
    }

    public function getIsWebsiteOutOfStockAttribute(): bool
    {
        if (! $this->is_connected) {
            return false;
        }

        $stock = $this->real_website_stock;

        return $stock === null || $stock <= 0;
    }

    public function getWebsiteStockLabelAttribute(): string
    {
        if (! $this->is_connected) {
            return '-';
        }

        $stock = $this->real_website_stock;

        return (string) ($stock ?? 0);
    }

    public function getIsStockConflictAttribute(): bool
    {
        if (! $this->is_connected) {
            return false;
        }

        return (int) $this->marketplace_stock !== (int) ($this->real_website_stock ?? 0);
    }

    /**
     * Cari mapping untuk 1 baris pesanan marketplace secara presisi per varian.
     *
     * Urutan: (1) ID SKU/model persis, (2) SKU penjual persis, (3) ID produk — HANYA untuk
     * listing tanpa varian. Sengaja TIDAK mencocokkan berdasarkan ID produk bila listing punya
     * beberapa varian, agar varian yang belum dipetakan (mis. 100 ml) tidak ikut terbaca
     * "terhubung" karena varian saudaranya (mis. 250 ml) sudah terhubung.
     *
     * @param  \Illuminate\Support\Collection<int, self>  $mappings
     */
    public static function matchOrderLine($mappings, ?string $productId, ?string $skuId, ?string $sellerSku = null): ?self
    {
        $productId = trim((string) $productId);
        $skuId = trim((string) $skuId);
        $sellerSku = trim((string) $sellerSku);
        $hasSkuId = $skuId !== '' && $skuId !== '0';

        if ($hasSkuId) {
            $exact = $mappings->first(fn ($m) => (string) $m->marketplace_sku_id === $skuId);
            if ($exact) {
                return $exact;
            }
        }

        if ($sellerSku !== '') {
            $bySellerSku = $mappings->first(fn ($m) => (string) $m->seller_sku === $sellerSku
                && ($productId === '' || (string) $m->marketplace_product_id === $productId));
            if ($bySellerSku) {
                return $bySellerSku;
            }
        }

        if ($productId !== '') {
            return $mappings->first(function ($m) use ($productId, $hasSkuId) {
                if ((string) $m->marketplace_product_id !== $productId) {
                    return false;
                }
                // Listing tanpa varian: ID SKU disimpan sama dengan ID produk (Shopee) atau pesanan tidak membawa ID SKU
                return ! $hasSkuId || (string) $m->marketplace_sku_id === $productId;
            });
        }

        return null;
    }

    /**
     * Ringkasan produk / paket website yang terhubung, untuk pratinjau pesanan marketplace.
     *
     * @return array<string, mixed>|null
     */
    public function websitePreview(): ?array
    {
        if (! $this->is_connected) {
            return null;
        }

        $imgOf = function ($variant, $product): string {
            $raw = trim((string) ($variant?->image ?? ''));
            if ($raw !== '') {
                return (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://'))
                    ? $raw
                    : asset('storage/' . ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', $raw), '/'));
            }

            return $product ? \App\Filament\Support\ProductSelectOptions::imageUrl($product) : asset('brand/logo-circle.png');
        };

        if ($this->is_bundle) {
            $bundle = $this->fixedBundle;
            if (! $bundle) {
                return null;
            }

            return [
                'type' => 'bundle',
                'name' => $bundle->name,
                'image' => $this->website_image_url ?: asset('brand/logo-circle.png'),
                'stock' => $bundle->availableStock(),
                'components' => $bundle->items->map(fn ($item) => [
                    'name' => $item->product?->name ?? $item->variant?->product?->name ?? 'Produk',
                    'variant' => \App\Support\VariantHelper::isStandard((string) $item->variant?->label) ? null : $item->variant?->label,
                    'sku' => $item->variant?->sku,
                    'stock' => (int) ($item->variant?->stock ?? 0),
                    'qty_per_bundle' => max(1, (int) $item->quantity),
                    'image' => $imgOf($item->variant, $item->product),
                ])->values()->all(),
            ];
        }

        $variant = $this->variant;
        $product = $this->product;

        return [
            'type' => 'product',
            'name' => $product?->name ?? 'Produk',
            'variant' => $variant && ! \App\Support\VariantHelper::isStandard((string) $variant->label) ? $variant->label : null,
            'sku' => $variant?->sku,
            'stock' => (int) ($variant ? ($variant->stock ?? 0) : ($product?->stock ?? 0)),
            'image' => $imgOf($variant, $product),
        ];
    }

    public static function syncAllMarketplaceStockToWebsite(?string $platform = null): array
    {
        $query = static::where('marketplace_status', 'ACTIVATE')
            ->whereNotNull('product_id')
            ->with(['product', 'variant']);

        if ($platform) {
            $query->where('platform', $platform);
        }

        $mappings = $query->get();
        $updated = 0;

        foreach ($mappings as $mapping) {
            $mpStock = (int) $mapping->marketplace_stock;
            $changed = false;

            if ($mapping->variant) {
                if ((int) $mapping->variant->stock !== $mpStock) {
                    $mapping->variant->stock = $mpStock;
                    $mapping->variant->save();
                    $changed = true;
                }
            } elseif ($mapping->product) {
                if ((int) $mapping->product->stock !== $mpStock) {
                    $mapping->product->stock = $mpStock;
                    $mapping->product->save();
                    $changed = true;
                }
            }

            if ($changed) {
                $updated++;
                $mapping->update([
                    'last_synced_stock' => $mpStock,
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                    'sync_message' => "Stok website diselaraskan menjadi {$mpStock} dari {$mapping->platform_label}.",
                ]);
            }
        }

        return ['updated' => $updated];
    }
}
