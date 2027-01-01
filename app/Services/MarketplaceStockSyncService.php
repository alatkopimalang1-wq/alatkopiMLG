<?php

namespace App\Services;

use App\Models\FixedBundle;
use App\Models\MarketplaceProductMapping;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class MarketplaceStockSyncService
{
    /**
     * Prevents recursive synchronization loops between website and marketplaces.
     */
    public static bool $isSyncing = false;

    /**
     * Deduplicate stock push callbacks within a single request.
     *
     * @var array<int, bool>
     */
    protected static array $queuedVariantIds = [];

    /**
     * @var array<int, bool>
     */
    protected static array $queuedProductIds = [];

    public static function isAutoSyncEnabled(): bool
    {
        return (bool) Setting::get('marketplace_auto_sync_stock', false);
    }

    public static function isWebsiteToMpEnabled(): bool
    {
        return static::isAutoSyncEnabled() && (bool) Setting::get('auto_sync_website_to_mp', false);
    }

    public static function isMpToWebsiteEnabled(): bool
    {
        return static::isAutoSyncEnabled() && (bool) Setting::get('auto_sync_mp_to_website', false);
    }

    /**
     * Queue a variant stock push to run after the HTTP response is sent (and transactions commit).
     */
    public static function queuePushForVariant(int $variantId): void
    {
        if (! static::isWebsiteToMpEnabled() || isset(static::$queuedVariantIds[$variantId])) {
            return;
        }

        static::$queuedVariantIds[$variantId] = true;

        dispatch(function () use ($variantId) {
            if (function_exists('ignore_user_abort')) {
                @ignore_user_abort(true);
            }
            if (function_exists('litespeed_finish_request')) {
                @litespeed_finish_request();
            } elseif (function_exists('fastcgi_finish_request')) {
                @fastcgi_finish_request();
            }
            unset(static::$queuedVariantIds[$variantId]);
            $variant = ProductVariant::with('product')->find($variantId);
            if (! $variant) {
                return;
            }
            static::pushStockToMarketplacesForVariant($variant);
        })->afterResponse();
    }

    /**
     * Queue a product stock push to run after the HTTP response is sent (and transactions commit).
     */
    public static function queuePushForProduct(int $productId): void
    {
        if (! static::isWebsiteToMpEnabled() || isset(static::$queuedProductIds[$productId])) {
            return;
        }

        static::$queuedProductIds[$productId] = true;

        dispatch(function () use ($productId) {
            if (function_exists('ignore_user_abort')) {
                @ignore_user_abort(true);
            }
            if (function_exists('litespeed_finish_request')) {
                @litespeed_finish_request();
            } elseif (function_exists('fastcgi_finish_request')) {
                @fastcgi_finish_request();
            }
            unset(static::$queuedProductIds[$productId]);
            $product = Product::find($productId);
            if (! $product) {
                return;
            }
            static::pushStockToMarketplacesForProduct($product);
        })->afterResponse();
    }

    /**
     * Handle local order item deduction when order is placed on Website or POS.
     * Decrements stock in database and pushes new stock to Shopee & TikTok Shop.
     */
    public static function handleLocalOrderItemDeduction(OrderItem $item): void
    {
        $qty = (int) $item->quantity;
        if ($qty <= 0) {
            return;
        }

        // 1. If item has product_variant_id
        if ($item->product_variant_id) {
            $variant = ProductVariant::with('product')->find($item->product_variant_id);
            if ($variant) {
                if ($variant->product && ($variant->product->is_preorder || $variant->product->stock_status === 'pre_order')) {
                    return;
                }
                $newStock = max(0, (int) ($variant->stock ?? 0) - $qty);
                $variant->stock = $newStock;
                $variant->stock_status = $newStock > 0 ? 'in_stock' : 'out_of_stock';
                $variant->save();

                // Recalculate parent product total stock
                $variant->product?->syncStockFromVariants();

                // 2. If automatic marketplace sync is enabled, sync to Shopee & TikTok
                if (static::isAutoSyncEnabled() && static::isWebsiteToMpEnabled()) {
                    static::pushStockToMarketplacesForVariant($variant);
                }
            }
        } elseif ($item->product_id) {
            // If item only has product_id
            $product = Product::find($item->product_id);
            if ($product) {
                if ($product->is_preorder || $product->stock_status === 'pre_order') {
                    return;
                }
                $newStock = max(0, (int) ($product->stock ?? 0) - $qty);
                $product->stock = $newStock;
                $product->stock_status = $newStock > 0 ? 'in_stock' : 'out_of_stock';
                $product->save();

                if (static::isAutoSyncEnabled() && static::isWebsiteToMpEnabled()) {
                    static::pushStockToMarketplacesForProduct($product);
                }
            }
        }
    }

    /**
     * Push current variant stock to all connected marketplace listings (Shopee & TikTok).
     */
    public static function pushStockToMarketplacesForVariant(ProductVariant $variant): array
    {
        $mappings = MarketplaceProductMapping::where('product_variant_id', $variant->id)
            ->where('marketplace_status', 'ACTIVATE')
            ->get();

        $updated = 0;
        $stock = (int) ($variant->stock ?? 0);

        foreach ($mappings as $mapping) {
            try {
                if ($mapping->platform === 'shopee') {
                    $service = new ShopeeService();
                    $service->updateSingleSkuInventory(
                        $mapping->marketplace_product_id,
                        $mapping->marketplace_sku_id,
                        $stock
                    );
                } elseif ($mapping->platform === 'tiktok') {
                    $service = new TikTokShopService();
                    $service->updateSingleSkuInventory(
                        $mapping->marketplace_product_id,
                        $mapping->marketplace_sku_id,
                        $stock
                    );
                }

                $mapping->update([
                    'marketplace_stock' => $stock,
                    'last_synced_stock' => $stock,
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                    'sync_message' => "Stok otomatis disinkronkan ({$stock} pcs) dari Website.",
                ]);

                $updated++;
            } catch (\Throwable $e) {
                Log::warning("Auto-sync stock to {$mapping->platform} failed for SKU {$mapping->marketplace_sku_id}: " . $e->getMessage());
            }
        }

        // Paket bundling yang memuat varian ini juga ikut berubah stoknya
        $updated += static::pushStockForBundlesContainingVariant($variant)['updated'];

        return ['updated' => $updated];
    }

    /**
     * Kirim stok paket bundling (dihitung dari stok komponen) ke semua listing marketplace yang terhubung ke paket.
     */
    public static function pushStockToMarketplacesForBundle(FixedBundle $bundle): array
    {
        $mappings = MarketplaceProductMapping::where('fixed_bundle_id', $bundle->id)
            ->where('marketplace_status', 'ACTIVATE')
            ->get();

        $stock = $bundle->availableStock();
        $updated = 0;

        foreach ($mappings as $mapping) {
            if (static::pushStockToMapping($mapping, $stock, "Stok paket otomatis disinkronkan ({$stock} paket) dari stok komponen website.")) {
                $updated++;
            }
        }

        return ['updated' => $updated, 'stock' => $stock];
    }

    /**
     * Kirim ulang stok semua paket bundling yang memuat varian tertentu.
     */
    public static function pushStockForBundlesContainingVariant(ProductVariant $variant): array
    {
        $bundleIds = MarketplaceProductMapping::whereNotNull('fixed_bundle_id')
            ->where('marketplace_status', 'ACTIVATE')
            ->whereHas('fixedBundle.items', fn ($q) => $q->where('product_variant_id', $variant->id))
            ->pluck('fixed_bundle_id')
            ->unique();

        $updated = 0;
        foreach (FixedBundle::with(['items.product', 'items.variant'])->whereIn('id', $bundleIds)->get() as $bundle) {
            $updated += static::pushStockToMarketplacesForBundle($bundle)['updated'];
        }

        return ['updated' => $updated];
    }

    /**
     * Kirim stok ke satu listing marketplace dan simpan hasilnya.
     */
    protected static function pushStockToMapping(MarketplaceProductMapping $mapping, int $stock, string $message): bool
    {
        try {
            if ($mapping->platform === 'shopee') {
                (new ShopeeService())->updateSingleSkuInventory($mapping->marketplace_product_id, $mapping->marketplace_sku_id, $stock);
            } elseif ($mapping->platform === 'tiktok') {
                (new TikTokShopService())->updateSingleSkuInventory($mapping->marketplace_product_id, $mapping->marketplace_sku_id, $stock);
            }

            $mapping->update([
                'marketplace_stock' => $stock,
                'last_synced_stock' => $stock,
                'last_synced_at' => now(),
                'sync_status' => 'synced',
                'sync_message' => $message,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::warning("Auto-sync stock to {$mapping->platform} failed for SKU {$mapping->marketplace_sku_id}: " . $e->getMessage());

            return false;
        }
    }

    /**
     * Push current product stock to all connected marketplace listings (Shopee & TikTok).
     */
    public static function pushStockToMarketplacesForProduct(Product $product): array
    {
        $mappings = MarketplaceProductMapping::where('product_id', $product->id)
            ->whereNull('product_variant_id')
            ->where('marketplace_status', 'ACTIVATE')
            ->get();

        $updated = 0;
        $stock = (int) ($product->stock ?? 0);

        foreach ($mappings as $mapping) {
            try {
                if ($mapping->platform === 'shopee') {
                    $service = new ShopeeService();
                    $service->updateSingleSkuInventory(
                        $mapping->marketplace_product_id,
                        $mapping->marketplace_sku_id,
                        $stock
                    );
                } elseif ($mapping->platform === 'tiktok') {
                    $service = new TikTokShopService();
                    $service->updateSingleSkuInventory(
                        $mapping->marketplace_product_id,
                        $mapping->marketplace_sku_id,
                        $stock
                    );
                }

                $mapping->update([
                    'marketplace_stock' => $stock,
                    'last_synced_stock' => $stock,
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                    'sync_message' => "Stok otomatis disinkronkan ({$stock} pcs) dari Website.",
                ]);

                $updated++;
            } catch (\Throwable $e) {
                Log::warning("Auto-sync stock to {$mapping->platform} failed for Product {$mapping->marketplace_product_id}: " . $e->getMessage());
            }
        }

        return ['updated' => $updated];
    }

    /**
     * Synchronize marketplace stocks back to Website & POS.
     * Called by webhook or scheduled cron to detect marketplace sales.
     */
    public static function syncMarketplaceStockToWebsite(?string $platform = null): array
    {
        if (! static::isAutoSyncEnabled() || ! static::isMpToWebsiteEnabled()) {
            return ['updated' => 0, 'skipped' => 'Auto-sync is disabled'];
        }

        // Pull latest catalog & stock from marketplaces
        if ($platform === null || $platform === 'shopee') {
            try {
                $shopee = new ShopeeService();
                $shopee->syncProducts();
            } catch (\Throwable $e) {
                Log::warning('Shopee auto-sync pull failed: ' . $e->getMessage());
            }
        }

        if ($platform === null || $platform === 'tiktok') {
            try {
                $tiktok = new TikTokShopService();
                $tiktok->syncProducts();
            } catch (\Throwable $e) {
                Log::warning('TikTok auto-sync pull failed: ' . $e->getMessage());
            }
        }

        static::$isSyncing = true;
        try {
            // Check mappings where marketplace_stock decreased compared to last_synced_stock
            $query = MarketplaceProductMapping::where('marketplace_status', 'ACTIVATE')
                ->connected()
                ->with(['variant', 'product', 'fixedBundle.items.variant', 'fixedBundle.items.product']);

            if ($platform) {
                $query->where('platform', $platform);
            }

            $mappings = $query->get();
            $updated = 0;

            foreach ($mappings as $mapping) {
                $currentMpStock = (int) $mapping->marketplace_stock;
                $lastStock = (int) ($mapping->last_synced_stock ?? $currentMpStock);

                // Paket bundling terjual di marketplace: kurangi stok setiap komponennya
                if ($mapping->is_bundle) {
                    if ($currentMpStock < $lastStock && $mapping->fixedBundle) {
                        $soldQty = $lastStock - $currentMpStock;

                        // Catat dulu agar penjualan yang sama tidak terpotong dua kali bila push gagal
                        $mapping->update([
                            'last_synced_stock' => $currentMpStock,
                            'last_synced_at' => now(),
                            'sync_status' => 'synced',
                            'sync_message' => "Stok komponen paket otomatis berkurang ({$soldQty} paket) setelah ada pesanan di {$mapping->platform_label}.",
                        ]);

                        $changedVariants = $mapping->fixedBundle->deductComponentStock($soldQty);

                        // Samakan stok semua listing komponen & paket lain di semua marketplace
                        foreach ($changedVariants as $variant) {
                            static::pushStockToMarketplacesForVariant($variant->fresh() ?? $variant);
                        }
                        $updated++;
                    } elseif ($currentMpStock > $lastStock) {
                        $mapping->update(['last_synced_stock' => $currentMpStock]);
                    }

                    continue;
                }

                // If marketplace stock decreased (sale / order placed on marketplace):
                if ($currentMpStock < $lastStock) {
                    $soldQty = $lastStock - $currentMpStock;

                    if ($mapping->variant) {
                        if ($mapping->variant->product && ($mapping->variant->product->is_preorder || $mapping->variant->product->stock_status === 'pre_order')) {
                            continue;
                        }
                        $newStock = max(0, (int) ($mapping->variant->stock ?? 0) - $soldQty);
                        $mapping->variant->stock = $newStock;
                        $mapping->variant->stock_status = $newStock > 0 ? 'in_stock' : 'out_of_stock';
                        $mapping->variant->save();
                        $mapping->variant->product?->syncStockFromVariants();

                        // Push the new stock to the OTHER marketplace if connected
                        static::pushStockToOtherMarketplace($mapping, $newStock);
                        // Paket bundling yang memuat varian ini ikut diperbarui
                        static::pushStockForBundlesContainingVariant($mapping->variant);
                        $updated++;
                    } elseif ($mapping->product) {
                        if ($mapping->product->is_preorder || $mapping->product->stock_status === 'pre_order') {
                            continue;
                        }
                        $newStock = max(0, (int) ($mapping->product->stock ?? 0) - $soldQty);
                        $mapping->product->stock = $newStock;
                        $mapping->product->stock_status = $newStock > 0 ? 'in_stock' : 'out_of_stock';
                        $mapping->product->save();

                        static::pushStockToOtherMarketplace($mapping, $newStock);
                        $updated++;
                    }

                    $mapping->update([
                        'last_synced_stock' => $currentMpStock,
                        'last_synced_at' => now(),
                        'sync_status' => 'synced',
                        'sync_message' => "Stok website otomatis berkurang ({$soldQty} pcs) setelah ada pesanan di {$mapping->platform_label}.",
                    ]);
                } elseif ($currentMpStock > $lastStock) {
                    // Update last_synced_stock if marketplace stock increased
                    $mapping->update([
                        'last_synced_stock' => $currentMpStock,
                    ]);
                }
            }

            return ['updated' => $updated];
        } finally {
            static::$isSyncing = false;
        }
    }

    /**
     * Push stock to the other marketplace (e.g. if sale was on Shopee, also update TikTok Shop).
     */
    protected static function pushStockToOtherMarketplace(MarketplaceProductMapping $sourceMapping, int $stock): void
    {
        $otherPlatform = $sourceMapping->platform === 'shopee' ? 'tiktok' : 'shopee';

        $otherQuery = MarketplaceProductMapping::where('platform', $otherPlatform)
            ->where('marketplace_status', 'ACTIVATE');

        if ($sourceMapping->product_variant_id) {
            $otherQuery->where('product_variant_id', $sourceMapping->product_variant_id);
        } else {
            $otherQuery->where('product_id', $sourceMapping->product_id)->whereNull('product_variant_id');
        }

        $otherMappings = $otherQuery->get();

        foreach ($otherMappings as $other) {
            try {
                if ($other->platform === 'shopee') {
                    $service = new ShopeeService();
                    $service->updateSingleSkuInventory($other->marketplace_product_id, $other->marketplace_sku_id, $stock);
                } else {
                    $service = new TikTokShopService();
                    $service->updateSingleSkuInventory($other->marketplace_product_id, $other->marketplace_sku_id, $stock);
                }

                $other->update([
                    'marketplace_stock' => $stock,
                    'last_synced_stock' => $stock,
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                ]);
            } catch (\Throwable $e) {
                Log::warning("Cross-sync to {$other->platform} failed: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle incoming Shopee Webhook.
     */
    public static function handleShopeeWebhook(array $payload): void
    {
        if (! static::isAutoSyncEnabled() || ! static::isMpToWebsiteEnabled()) {
            return;
        }

        // Trigger synchronization for Shopee
        static::syncMarketplaceStockToWebsite('shopee');
    }

    /**
     * Handle incoming TikTok Webhook.
     */
    public static function handleTikTokWebhook(array $payload): void
    {
        if (! static::isAutoSyncEnabled() || ! static::isMpToWebsiteEnabled()) {
            return;
        }

        // Trigger synchronization for TikTok
        static::syncMarketplaceStockToWebsite('tiktok');
    }
}
