<?php

namespace App\Filament\Pages;

use App\Models\MarketplaceProductMapping;
use App\Services\ShopeeService;
use App\Services\TikTokShopService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cache;

class PenerimaanPesananTikTok extends Page
{
    public const INBOX_START_DATE = '2026-12-31 00:00:00';
    public const ENRICHED_CACHE_KEY = 'tts_inbox_enriched_orders_v3';
    public const ENRICHED_CACHE_TTL = 300; // 5 menit

    protected ?array $memoizedOrders = null;
    protected ?array $memoizedStats = null;
    protected ?array $memoizedFilteredOrders = null;

    public function clearInboxCache(): void
    {
        $this->memoizedOrders = null;
        $this->memoizedStats = null;
        $this->memoizedFilteredOrders = null;
        Cache::forget(self::ENRICHED_CACHE_KEY);
    }

    public static function getInboxStartTimestamp(): int
    {
        return Carbon::parse(self::INBOX_START_DATE)->timestamp;
    }

    public static function getInboxDays(): int
    {
        $days = (int) Carbon::parse(self::INBOX_START_DATE)->startOfDay()->diffInDays(now()->startOfDay());

        return max(0, min($days, 14));
    }

    public static function shouldIncludeInboxOrder(array $order): bool
    {
        if (empty($order['create_time'])) {
            return false;
        }

        $platform = $order['platform'] ?? 'tiktok';
        $cutoff = $platform === 'tiktok'
            ? Carbon::parse('2026-12-31 19:16:42')->timestamp
            : self::getInboxStartTimestamp();
        $createTime = (int) $order['create_time'];

        if ($createTime < $cutoff) {
            return false;
        }

        $nextDayTimestamp = Carbon::parse('2027-01-01 00:00:00')->timestamp;
        if ($createTime < $nextDayTimestamp) {
            $awaitingShipmentStatuses = ['AWAITING_SHIPMENT', 'AWAITING_COLLECTION', 'READY_TO_SHIP', 'PROCESSED'];

            return in_array($order['status'] ?? '', $awaitingShipmentStatuses, true);
        }

        return true;
    }
    protected static string|BackedEnum|null $navigationIcon = Heroicon::InboxArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog & Toko';

    protected static ?string $navigationLabel = 'Penerimaan Order MP';

    protected static ?string $title = 'Penerimaan Order MP';

    protected static ?string $slug = 'penerimaan-pesanan-tiktok';

    protected static ?int $navigationSort = 12;

    public function getHeading(): string
    {
        return '';
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    protected string $view = 'filament.pages.penerimaan-pesanan-tiktok';

    public string $activeTab = 'all'; // all, unsaved, awaiting_shipment, in_transit, completed, unpaid, cancelled

    public string $platformFilter = 'all'; // all, shopee, tiktok

    public string $search = '';

    public ?string $selectedOrderId = null;

    public bool $isDrawerOpen = false;

    /** Jumlah pesanan yang dirender (muat bertahap agar halaman & popup tetap ringan). */
    public int $perPage = 20;

    public ?string $errorMessage = null;

    public ?string $lastSyncTime = null;

    public bool $readyToLoad = false;

    public function mount(): void
    {
        $this->lastSyncTime = now()->format('d M Y, H:i');
        $this->readyToLoad = Cache::has(self::ENRICHED_CACHE_KEY);
    }

    public function loadOrders(): void
    {
        $this->readyToLoad = true;
    }

    public function getOrdersProperty(): array
    {
        if (! $this->readyToLoad) {
            return [];
        }

        if ($this->memoizedOrders !== null) {
            return $this->memoizedOrders;
        }

        $cached = Cache::get(self::ENRICHED_CACHE_KEY);
        if (is_array($cached)) {
            return $this->memoizedOrders = $cached;
        }

        $orders = [];
        $errors = [];
        $minTimestamp = self::getInboxStartTimestamp();
        $days = self::getInboxDays();

        // 1. TikTok Shop
        try {
            $service = new TikTokShopService();
            $ttsOrders = $service->getRawTikTokOrders($days, false);
            $orders = array_merge($orders, $ttsOrders);
        } catch (\Throwable $e) {
            $errors[] = 'TikTok Shop: ' . $e->getMessage();
        }

        // 2. Shopee
        try {
            $shopeeService = new ShopeeService();
            $shopeeOrders = $shopeeService->getRawShopeeOrders($days, false);
            $orders = array_merge($orders, $shopeeOrders);
        } catch (\Throwable $e) {
            $errors[] = 'Shopee: ' . $e->getMessage();
        }

        if (! empty($errors) && empty($orders)) {
            $this->errorMessage = implode(' | ', $errors);
        } else {
            $this->errorMessage = null;
        }

        // Filter:
        // - Hari kemarin (31 Des 2026): TikTok mulai 19:16:42, Shopee mulai 00:00:00, hanya status Menunggu Pengiriman.
        // - Mulai hari berikutnya (1 Jan 2027 00:00:00 ke depan): semua status orderan ditarik.
        $orders = array_values(array_filter($orders, fn ($o) => is_array($o) && self::shouldIncludeInboxOrder($o)));

        // Sort by create_time DESC
        usort($orders, fn ($a, $b) => ($b['create_time'] ?? 0) <=> ($a['create_time'] ?? 0));

        // Preload active mappings with connected product_id for fast lookup
        $activeMappings = MarketplaceProductMapping::connected()
            ->with(['product.primaryImage', 'product.images', 'product.variants', 'variant', 'fixedBundle.items.product.primaryImage', 'fixedBundle.items.product.images', 'fixedBundle.items.product.variants', 'fixedBundle.items.variant'])
            ->get();

        foreach ($orders as &$order) {
            $platform = $order['platform'] ?? 'tiktok';
            $connectedCount = 0;
            $totalCount = count($order['items'] ?? []);

            if (! empty($order['items'])) {
                foreach ($order['items'] as &$it) {
                    // Selalu hitung ulang per varian (jangan percaya status lama dari cache inbox)
                    $isConnected = false;
                    $m = null;
                    if (! empty($it['item'])) {
                        $rawItem = $it['item'] ?? [];
                        if ($platform === 'shopee') {
                            $itemId = (string) ($rawItem['item_id'] ?? '');
                            $modelId = (string) ($rawItem['model_id'] ?? '');
                            $itemSku = $rawItem['model_sku'] ?? $rawItem['item_sku'] ?? ($it['seller_sku'] ?? '');
                            $m = MarketplaceProductMapping::matchOrderLine($activeMappings->where('platform', 'shopee'), $itemId, $modelId, $itemSku);
                            $isConnected = $m && $m->is_connected;
                        } else {
                            $ttsProdId = (string) ($rawItem['product_id'] ?? '');
                            $ttsSkuId = (string) ($rawItem['sku_id'] ?? '');
                            $sellerSku = $rawItem['seller_sku'] ?? ($it['seller_sku'] ?? '');
                            $m = MarketplaceProductMapping::matchOrderLine($activeMappings->where('platform', 'tiktok'), $ttsProdId, $ttsSkuId, $sellerSku);
                            $isConnected = $m && $m->is_connected;
                        }
                    }
                    $it['is_connected'] = (bool) $isConnected;
                    $it['website'] = $isConnected ? $m?->websitePreview() : null;
                    if ($isConnected) {
                        $connectedCount++;
                    }
                }
                unset($it);
            }

            $order['connected_products_count'] = $connectedCount;
            $order['total_products_count'] = $totalCount;
            $order['has_connected_products'] = ($connectedCount > 0);
        }
        unset($order);

        // Jangan cache hasil kosong/parsial akibat error API agar tidak "terkunci" 5 menit
        if (empty($errors)) {
            Cache::put(self::ENRICHED_CACHE_KEY, $orders, now()->addSeconds(self::ENRICHED_CACHE_TTL));
        }

        return $this->memoizedOrders = $orders;
    }

    public function getStatsProperty(): array
    {
        $allOrders = $this->orders;
        $orders = $allOrders;

        // If platform filter is active, calculate stats for that platform
        if ($this->platformFilter !== 'all') {
            $orders = array_filter($allOrders, fn ($o) => ($o['platform'] ?? 'tiktok') === $this->platformFilter);
        }

        $stats = [
            'all' => count($orders),
            'unsaved' => 0,
            'awaiting_shipment' => 0,
            'in_transit' => 0,
            'completed' => 0,
            'unpaid' => 0,
            'return' => 0,
            'cancelled' => 0,
            'count_all_platform' => count($allOrders),
            'count_tiktok' => count(array_filter($allOrders, fn ($o) => ($o['platform'] ?? 'tiktok') === 'tiktok')),
            'count_shopee' => count(array_filter($allOrders, fn ($o) => ($o['platform'] ?? 'tiktok') === 'shopee')),
        ];

        foreach ($orders as $o) {
            if (empty($o['is_saved'])) {
                $stats['unsaved']++;
            }
            $st = $o['status'] ?? '';
            if (in_array($st, ['AWAITING_SHIPMENT', 'AWAITING_COLLECTION', 'READY_TO_SHIP', 'PROCESSED'])) {
                $stats['awaiting_shipment']++;
            } elseif (in_array($st, ['IN_TRANSIT', 'DELIVERING', 'SHIPPED'])) {
                $stats['in_transit']++;
            } elseif (in_array($st, ['DELIVERED', 'COMPLETED'])) {
                $stats['completed']++;
            } elseif ($st === 'UNPAID') {
                $stats['unpaid']++;
            } elseif (in_array($st, ['TO_RETURN', 'RETURNED', 'RETURN_OR_REFUND'])) {
                $stats['return']++;
            } elseif (in_array($st, ['CANCELLED', 'IN_CANCEL'])) {
                $stats['cancelled']++;
            }
        }

        return $stats;
    }

    public function getFilteredOrdersProperty(): array
    {
        if ($this->memoizedFilteredOrders !== null) {
            return $this->memoizedFilteredOrders;
        }

        $orders = $this->orders;

        $filtered = array_filter($orders, function ($o) {
            // Platform filter
            if ($this->platformFilter !== 'all' && ($o['platform'] ?? 'tiktok') !== $this->platformFilter) {
                return false;
            }

            // Tab filter
            if ($this->activeTab === 'unsaved' && ! empty($o['is_saved'])) {
                return false;
            }
            if ($this->activeTab === 'awaiting_shipment' && ! in_array($o['status'], ['AWAITING_SHIPMENT', 'AWAITING_COLLECTION', 'READY_TO_SHIP', 'PROCESSED'])) {
                return false;
            }
            if ($this->activeTab === 'in_transit' && ! in_array($o['status'], ['IN_TRANSIT', 'DELIVERING', 'SHIPPED'])) {
                return false;
            }
            if ($this->activeTab === 'completed' && ! in_array($o['status'], ['DELIVERED', 'COMPLETED'])) {
                return false;
            }
            if ($this->activeTab === 'unpaid' && $o['status'] !== 'UNPAID') {
                return false;
            }
            if ($this->activeTab === 'return' && ! in_array($o['status'], ['TO_RETURN', 'RETURNED', 'RETURN_OR_REFUND'])) {
                return false;
            }
            if ($this->activeTab === 'cancelled' && ! in_array($o['status'], ['CANCELLED', 'IN_CANCEL'])) {
                return false;
            }

            // Search filter
            if (! empty($this->search)) {
                $q = strtolower(trim($this->search));
                $matchId = str_contains(strtolower($o['id'] ?? ''), $q);
                $matchBuyer = str_contains(strtolower($o['buyer_name'] ?? ''), $q);
                $matchTracking = str_contains(strtolower($o['tracking_number'] ?? ''), $q);
                $matchItem = false;
                foreach ($o['items'] ?? [] as $it) {
                    if (str_contains(strtolower($it['product_name'] ?? ''), $q) || str_contains(strtolower($it['sku_name'] ?? ''), $q) || str_contains(strtolower($it['seller_sku'] ?? ''), $q)) {
                        $matchItem = true;
                        break;
                    }
                }
                return $matchId || $matchBuyer || $matchTracking || $matchItem;
            }

            return true;
        });

        return $this->memoizedFilteredOrders = array_values($filtered);
    }

    /**
     * Pesanan yang benar-benar dirender di daftar (dibatasi $perPage).
     */
    public function getVisibleOrdersProperty(): array
    {
        return array_slice($this->filteredOrders, 0, max(1, $this->perPage));
    }

    public function loadMore(): void
    {
        $this->perPage += 20;
    }

    public function updatedSearch(): void
    {
        $this->perPage = 20;
        $this->memoizedFilteredOrders = null;
    }

    public function getSelectedOrderProperty(): ?array
    {
        if (! $this->selectedOrderId) {
            return null;
        }

        foreach ($this->orders as $o) {
            if ((string) $o['id'] === (string) $this->selectedOrderId) {
                return $o;
            }
        }

        return null;
    }

    public function refreshOrders(): void
    {
        $this->clearInboxCache();

        $messages = [];
        $errors = [];
        $minTimestamp = self::getInboxStartTimestamp();
        $days = self::getInboxDays();

        // 1. TikTok Shop
        try {
            $service = new TikTokShopService();
            $ttsOrders = $service->getRawTikTokOrders($days, true);
            $ttsFiltered = array_values(array_filter($ttsOrders, fn ($o) => ! empty($o['create_time']) && $o['create_time'] >= $minTimestamp));
            $messages[] = 'TikTok: ' . count($ttsFiltered) . ' pesanan.';
        } catch (\Throwable $e) {
            $errors[] = 'TikTok Shop: ' . $e->getMessage();
        }

        // 2. Shopee
        try {
            $shopeeService = new ShopeeService();
            $shopeeOrders = $shopeeService->getRawShopeeOrders($days, true);
            $shopeeFiltered = array_values(array_filter($shopeeOrders, fn ($o) => ! empty($o['create_time']) && $o['create_time'] >= $minTimestamp));
            $messages[] = 'Shopee: ' . count($shopeeFiltered) . ' pesanan.';
        } catch (\Throwable $e) {
            $errors[] = 'Shopee: ' . $e->getMessage();
        }

        $this->lastSyncTime = now()->format('d M Y, H:i');

        if (! empty($errors) && empty($messages)) {
            $this->errorMessage = implode(' | ', $errors);
            Notification::make()
                ->title('Gagal Menarik Pesanan Marketplace')
                ->body($this->errorMessage)
                ->danger()
                ->send();
        } else {
            $this->errorMessage = ! empty($errors) ? implode(' | ', $errors) : null;
            Notification::make()
                ->title('Pesanan Marketplace Diperbarui')
                ->body('Berhasil menarik data pesanan mulai 25 Nov 2026: ' . implode(', ', $messages) . (! empty($errors) ? ' (Catatan: ' . implode('; ', $errors) . ')' : ''))
                ->success()
                ->send();
        }
    }

    public function setTab(string $tab): void
    {
        $this->perPage = 20;
        $this->activeTab = $tab;
        $this->memoizedFilteredOrders = null;
    }

    public function setPlatformFilter(string $platform): void
    {
        $this->perPage = 20;
        $this->platformFilter = $platform;
        $this->memoizedFilteredOrders = null;
        $this->memoizedStats = null;
    }

    public function openDrawer(string $orderId): void
    {
        $this->selectedOrderId = $orderId;
        $this->isDrawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->isDrawerOpen = false;
        $this->selectedOrderId = null;
    }

    public function saveOrder(string $orderId): void
    {
        try {
            $order = collect($this->orders)->firstWhere('id', $orderId);
            if (! $order) {
                return;
            }

            if (self::isCancelledStatus($order)) {
                Notification::make()
                    ->title('Pesanan Dibatalkan')
                    ->body('Pesanan yang sudah dibatalkan di marketplace tidak dapat disimpan ke website.')
                    ->warning()
                    ->send();
                return;
            }

            if (self::isUnpaidStatus($order)) {
                Notification::make()
                    ->title('Pesanan Belum Dibayar')
                    ->body('Pesanan marketplace yang berstatus Belum Bayar tidak dapat disimpan ke website.')
                    ->warning()
                    ->send();
                return;
            }

            $unconnected = self::getUnconnectedRequiredNames($order);
            if (empty($order['has_connected_products']) || ! empty($unconnected)) {
                $msg = ! empty($unconnected)
                    ? 'Aksi simpan diblokir karena masih ada ' . count($unconnected) . ' produk yang belum terhubung ke katalog website (' . implode(', ', array_slice($unconnected, 0, 3)) . (count($unconnected) > 3 ? ', ...' : '') . '). Hubungkan produk tersebut terlebih dahulu di Pemetaan Produk Marketplace.'
                    : 'Aksi simpan tidak dapat dijalankan karena belum ada produk di pesanan ini yang terhubung ke katalog website.';

                Notification::make()
                    ->title('Produk Belum Terhubung')
                    ->body($msg)
                    ->warning()
                    ->send();
                return;
            }

            $platform = $order['platform'] ?? 'tiktok';

            if ($platform === 'shopee') {
                $service = new ShopeeService();
                $service->saveSingleShopeeOrder($orderId);
                $label = "Pesanan Shopee #SP-{$orderId}";
            } else {
                $service = new TikTokShopService();
                $service->saveSingleTikTokOrder($orderId);
                $label = "Pesanan TikTok #TTS-{$orderId}";
            }

            $this->clearInboxCache();

            Notification::make()
                ->title('Pesanan Berhasil Disimpan')
                ->body("{$label} berhasil disimpan ke pesanan website.")
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal Menyimpan Pesanan')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function saveAllUnsaved(): void
    {
        $unsavedList = array_filter($this->orders, fn ($o) => empty($o['is_saved']));
        if (empty($unsavedList)) {
            Notification::make()
                ->title('Tidak Ada Pesanan Baru')
                ->body('Semua pesanan marketplace sudah tersimpan di website.')
                ->info()
                ->send();
            return;
        }

        $eligibleList = array_filter($unsavedList, fn ($o) => ! self::isCancelledStatus($o) && ! self::isUnpaidStatus($o) && ! empty($o['has_connected_products']) && empty(self::getUnconnectedRequiredNames($o)));
        $skippedCount = count($unsavedList) - count($eligibleList);

        if (empty($eligibleList)) {
            Notification::make()
                ->title('Tidak Ada Pesanan yang Dapat Disimpan')
                ->body('Semua pesanan masih memiliki produk yang belum terhubung ke katalog website. Silakan hubungkan semua produk terlebih dahulu di Pemetaan Produk.')
                ->warning()
                ->send();
            return;
        }

        $ttsService = new TikTokShopService();
        $shopeeService = new ShopeeService();
        $savedCount = 0;

        foreach ($eligibleList as $item) {
            try {
                if (($item['platform'] ?? 'tiktok') === 'shopee') {
                    $shopeeService->saveSingleShopeeOrder($item['id']);
                } else {
                    $ttsService->saveSingleTikTokOrder($item['id']);
                }
                $savedCount++;
            } catch (\Throwable $e) {
                // Continue saving others
            }
        }

        $this->clearInboxCache();

        $bodyMessage = "Berhasil menyimpan {$savedCount} pesanan marketplace ke database website.";
        if ($skippedCount > 0) {
            $bodyMessage .= " ({$skippedCount} pesanan dilewati karena masih ada produk yang belum terhubung ke katalog website)";
        }

        Notification::make()
            ->title('Sinkronisasi Selesai')
            ->body($bodyMessage)
            ->success()
            ->send();
    }

    public static function isCancelledStatus(array $order): bool
    {
        return in_array(strtoupper((string) ($order['status'] ?? '')), ['CANCELLED', 'IN_CANCEL'], true);
    }

    public static function isUnpaidStatus(array $order): bool
    {
        return strtoupper((string) ($order['status'] ?? '')) === 'UNPAID';
    }

    /**
     * Daftar nama produk di pesanan yang belum terhubung dan tidak termasuk daftar blokir.
     *
     * @return array<int, string>
     */
    protected static function getUnconnectedRequiredNames(array $order): array
    {
        $platform = $order['platform'] ?? 'tiktok';
        $names = [];
        foreach ($order['items'] ?? [] as $item) {
            if (! empty($item['is_connected'])) {
                continue;
            }
            $mpProdId = (string) ($item['item']['product_id'] ?? $item['item']['item_id'] ?? '');
            $prodName = $item['product_name'] ?? null;
            if (\App\Models\BlockedMarketplaceProduct::isBlocked($platform, $mpProdId, $prodName)) {
                continue;
            }
            $names[] = $prodName ?: 'Produk Marketplace';
        }

        return $names;
    }

    public static function getNavigationBadge(): ?string
    {
        try {
            $enriched = Cache::get(self::ENRICHED_CACHE_KEY);
            if (is_array($enriched)) {
                $unsavedTotal = count(array_filter($enriched, fn ($o) => is_array($o) && empty($o['is_saved']) && self::shouldIncludeInboxOrder($o)));

                return $unsavedTotal > 0 ? (string) $unsavedTotal : null;
            }

            $unsavedTotal = 0;

            $ttsCached = Cache::get('tts_inbox_orders_list');
            if (is_array($ttsCached)) {
                $unsavedTotal += count(array_filter($ttsCached, fn ($o) => is_array($o) && empty($o['is_saved']) && self::shouldIncludeInboxOrder($o)));
            }

            $shopeeCached = Cache::get('shopee_inbox_orders_list');
            if (is_array($shopeeCached)) {
                $unsavedTotal += count(array_filter($shopeeCached, fn ($o) => is_array($o) && empty($o['is_saved']) && self::shouldIncludeInboxOrder($o)));
            }

            return $unsavedTotal > 0 ? (string) $unsavedTotal : null;
        } catch (\Throwable $e) {}

        return null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
