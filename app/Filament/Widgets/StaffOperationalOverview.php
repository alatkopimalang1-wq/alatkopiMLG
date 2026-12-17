<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\PenerimaanPesananTikTok;
use App\Models\Order;
use App\Models\ProductPurchase;
use App\Models\ProductVariant;
use App\Support\StaffAccess;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

/**
 * Ringkasan tugas operasional harian untuk akun staf.
 */
class StaffOperationalOverview extends BaseWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = -2;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Tugas Operasional Hari Ini';

    public static function canView(): bool
    {
        return StaffAccess::isRestricted();
    }

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        // Cache singkat agar dashboard terasa instan saat bolak-balik halaman
        $data = Cache::remember('staff_dashboard_stats', now()->addSeconds(60), function (): array {
            $alatKopi = fn ($q) => $q->where('series', 'alat-kopi')
                ->where(fn ($pq) => $pq->where('is_preorder', false)->orWhereNull('is_preorder'));

            return [
                'web_orders' => Order::query()->webOnly()
                    ->where('status', '!=', 'cancelled')
                    ->where(fn ($q) => $q->whereIn('payment_status', ['pending', 'verifying'])
                        ->orWhere(fn ($q2) => $q2->where('payment_status', 'paid')->where('status', 'processing')))
                    ->count(),
                'low_stock' => ProductVariant::query()->whereHas('product', $alatKopi)->whereBetween('stock', [1, 5])->count(),
                'out_of_stock' => ProductVariant::query()->whereHas('product', $alatKopi)
                    ->where(fn ($q) => $q->where('stock', '<=', 0)->orWhereNull('stock'))->count(),
                'po_open' => ProductPurchase::query()
                    ->whereIn('status', [ProductPurchase::STATUS_DIPESAN, ProductPurchase::STATUS_DIKIRIM])->count(),
            ];
        });

        $mpUnsaved = (int) (PenerimaanPesananTikTok::getNavigationBadge() ?? 0);

        return [
            Stat::make('Pesanan Website Perlu Diproses', number_format($data['web_orders']))
                ->description('Menunggu verifikasi / dikemas')
                ->icon(Heroicon::ShoppingBag)
                ->color($data['web_orders'] > 0 ? 'warning' : 'success')
                ->url(\App\Filament\Resources\Orders\OrderResource::getUrl()),

            Stat::make('Order Marketplace Belum Disimpan', number_format($mpUnsaved))
                ->description('TikTok Shop & Shopee')
                ->icon(Heroicon::InboxArrowDown)
                ->color($mpUnsaved > 0 ? 'warning' : 'success')
                ->url(PenerimaanPesananTikTok::getUrl()),

            Stat::make('Stok Menipis / Habis', number_format($data['low_stock']) . ' / ' . number_format($data['out_of_stock']))
                ->description('Varian stok 1–5 / stok 0')
                ->icon(Heroicon::ExclamationTriangle)
                ->color($data['out_of_stock'] > 0 ? 'danger' : ($data['low_stock'] > 0 ? 'warning' : 'success'))
                ->url(\App\Filament\Pages\InventoriStok::getUrl()),

            Stat::make('Pembelian (PO) Belum Diterima', number_format($data['po_open']))
                ->description('Status dipesan / dikirim supplier')
                ->icon(Heroicon::Truck)
                ->color($data['po_open'] > 0 ? 'info' : 'success')
                ->url(\App\Filament\Resources\ProductPurchases\ProductPurchaseResource::getUrl()),
        ];
    }
}
