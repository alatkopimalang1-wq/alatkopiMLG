<?php

namespace App\Support;

use App\Filament\Pages;
use App\Filament\Resources;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;

/**
 * Hak akses menu dashboard admin untuk akun STAF (semua akun panel selain Owner).
 * Owner tetap melihat seluruh menu. Staf hanya melihat & bisa membuka menu di daftar ini.
 */
class StaffAccess
{
    /**
     * @return array<int, class-string>
     */
    public static function allowedClasses(): array
    {
        return [
            Dashboard::class,

            // Katalog & Toko (diurutkan sesuai preferensi sidebar)
            Resources\EquipmentProducts\EquipmentProductResource::class,              // 1. Produk Alat Kopi
            Resources\Categories\CategoryResource::class,                             // 2. Kategori
            Pages\ManageEquipmentBrands::class,                                       // 3. Merek / Brand Alat Kopi
            Resources\ProductPurchases\ProductPurchaseResource::class,                // 4. Pembelian Produk
            Resources\Suppliers\SupplierResource::class,                              // 5. Daftar Suplier
            Pages\InventoriStok::class,                                               // 5. Inventori
            Resources\StockDocuments\StokMasukResource::class,                        // 6. Stok Masuk
            Resources\StockDocuments\StokKeluarResource::class,                       // 7. Stok Keluar
            Pages\CetakBarcodeProduk::class,                                          // 8. Cetak Barcode Produk
            Resources\FixedBundles\FixedBundleResource::class,                        // 9. Produk Bundling
            Resources\EquipmentBundles\EquipmentBundleResource::class,                // 10. Paket Bundling Alat Kopi
            Resources\MarketplaceProductMappings\MarketplaceProductMappingResource::class, // 11. Sinkronisasi Produk MP
            Pages\PenerimaanPesananTikTok::class,                                     // 12. Penerimaan Order MP
            Pages\HalamanAwal\ManageFlashSale::class,                                 // 13. Flash Sale

            // Pesanan
            Resources\Orders\OrderResource::class,                                    // Pesanan Website
            Resources\EcommerceOrders\EcommerceOrderResource::class,                  // Pesanan Ecommerce
            Resources\PosOrders\PosOrderResource::class,                              // Riwayat Transaksi Pos
            Resources\Customers\CustomerResource::class,                              // Daftar Pelanggan

            // Halaman Awal
            Pages\HalamanAwal\ManageBrandPilihan::class,                              // Brand Pilihan
            Pages\HalamanAwal\ManagePartnerCafes::class,                              // Kedai Pilihan

            // Pengaturan
            Pages\ManagePosCustomerDisplaySlides::class,                              // Promo Slide Customer Display
            Pages\ManageGeneralSettings::class,                                       // Pengaturan Umum & Kontak
            Pages\ManageShippingSettings::class,                                      // Pengaturan Pengiriman
            Pages\ManageTikTokShopSettings::class,                                    // Integrasi TikTok Shop
            Pages\ManageShopeeSettings::class,                                        // Integrasi Shopee

            // Konsinyasi
            Resources\Consignors\ConsignorResource::class,                            // Mitra Konsinyasi
            Resources\ConsignmentSettlements\ConsignmentSettlementResource::class,    // Rekap & Settlement

            // Garansi & Servis
            Resources\ProductSerials\ProductSerialResource::class,                    // Serial & Garansi
        ];
    }

    /**
     * Akun dibatasi menu staf? (semua akun selain Owner)
     */
    public static function isRestricted(?User $user = null): bool
    {
        $user ??= auth()->user();

        return $user instanceof User && ! $user->isOwner();
    }

    public static function allows(?string $class, ?User $user = null): bool
    {
        $user ??= auth()->user();

        if (! static::isRestricted($user)) {
            return true;
        }

        if (blank($class)) {
            return false;
        }

        if ($class === Pages\LaporanKomisiNofan::class || is_subclass_of($class, Pages\LaporanKomisiNofan::class)) {
            return $user instanceof User && $user->canAccessLaporanKomisiNofan();
        }

        if ($class === Pages\LaporanOmsetKeseluruhan::class || is_subclass_of($class, Pages\LaporanOmsetKeseluruhan::class)) {
            return $user instanceof User && $user->canViewReports();
        }

        foreach (static::allowedClasses() as $allowed) {
            if ($class === $allowed || is_subclass_of($class, $allowed)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cari class Page / Resource Filament pemilik route tertentu.
     */
    public static function classForRoute(?string $routeName): ?string
    {
        if (blank($routeName) || ! str_starts_with($routeName, 'filament.')) {
            return null;
        }

        $panel = Filament::getCurrentOrDefaultPanel();
        if (! $panel) {
            return null;
        }

        foreach ($panel->getResources() as $resource) {
            try {
                $base = $resource::getRouteBaseName($panel);
            } catch (\Throwable) {
                continue;
            }
            if ($routeName === $base || str_starts_with($routeName, $base . '.')) {
                return $resource;
            }
        }

        foreach ($panel->getPages() as $page) {
            try {
                if ($page::getRouteName($panel) === $routeName) {
                    return $page;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }
}
