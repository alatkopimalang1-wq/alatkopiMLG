<?php

namespace App\Filament\Widgets;

use App\Support\StaffAccess;
use Filament\Widgets\Widget;

/**
 * Tombol akses cepat ke menu kerja harian staf.
 */
class StaffQuickLinks extends Widget
{
    protected static ?int $sort = -1;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.staff-quick-links';

    public static function canView(): bool
    {
        return StaffAccess::isRestricted();
    }

    /**
     * @return array<int, array{label: string, desc: string, icon: string, url: string, color: string}>
     */
    public function getLinks(): array
    {
        $links = [
            ['Penerimaan Order MP', 'Simpan order TikTok & Shopee', 'heroicon-o-inbox-arrow-down', \App\Filament\Pages\PenerimaanPesananTikTok::class, 'amber'],
            ['Pesanan Website', 'Verifikasi & kirim pesanan', 'heroicon-o-shopping-bag', \App\Filament\Resources\Orders\OrderResource::class, 'sky'],
            ['Inventori', 'Cek stok & pergerakan', 'heroicon-o-clipboard-document-list', \App\Filament\Pages\InventoriStok::class, 'emerald'],
            ['Stok Masuk', 'Catat barang masuk', 'heroicon-o-arrow-down-tray', \App\Filament\Resources\StockDocuments\StokMasukResource::class, 'emerald'],
            ['Stok Keluar', 'Catat barang keluar', 'heroicon-o-arrow-up-tray', \App\Filament\Resources\StockDocuments\StokKeluarResource::class, 'rose'],
            ['Pembelian Produk', 'Buat & terima PO', 'heroicon-o-truck', \App\Filament\Resources\ProductPurchases\ProductPurchaseResource::class, 'indigo'],
            ['Cetak Barcode', 'Label harga & SKU', 'heroicon-o-qr-code', \App\Filament\Pages\CetakBarcodeProduk::class, 'gray'],
            ['Sinkronisasi Produk MP', 'Hubungkan listing & stok', 'heroicon-o-arrows-right-left', \App\Filament\Resources\MarketplaceProductMappings\MarketplaceProductMappingResource::class, 'violet'],
        ];

        $out = [];
        foreach ($links as [$label, $desc, $icon, $class, $color]) {
            if (! StaffAccess::allows($class)) {
                continue;
            }
            try {
                $out[] = ['label' => $label, 'desc' => $desc, 'icon' => $icon, 'url' => $class::getUrl(), 'color' => $color];
            } catch (\Throwable) {
                // lewati menu yang route-nya tidak tersedia
            }
        }

        return $out;
    }
}
