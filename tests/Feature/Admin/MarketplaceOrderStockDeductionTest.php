<?php

use App\Models\MarketplaceAccount;
use App\Models\MarketplaceProductMapping;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\TikTokShopService;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();

    MarketplaceAccount::create([
        'platform' => 'tiktok',
        'name' => 'TikTok Shop Test',
        'app_key' => 'k',
        'app_secret' => 's',
        'access_token' => 't',
        'shop_id' => 'tts_1',
        'shop_cipher' => 'c',
        'is_active' => true,
    ]);

    $this->product = Product::create(['name' => 'Digital Scale Timer', 'slug' => 'digital-scale-timer', 'price' => 30000, 'stock' => 11, 'is_active' => true]);
    $this->variant = ProductVariant::create(['product_id' => $this->product->id, 'label' => 'Putih', 'sku' => '23423423-1', 'price' => 30000, 'stock' => 11]);

    MarketplaceProductMapping::create([
        'platform' => 'tiktok',
        'product_id' => $this->product->id,
        'product_variant_id' => $this->variant->id,
        'marketplace_product_id' => 'tp1',
        'marketplace_sku_id' => 'ts1',
        'marketplace_product_name' => 'Digital Thermometer',
        'marketplace_sku_name' => 'Not Specified',
        'seller_sku' => '23423423-1',
        'marketplace_stock' => 11,
        'marketplace_status' => 'ACTIVATE',
    ]);
});

function ttsOrder(string $status, int $qty = 2): array
{
    return [
        'id' => '5874546257',
        'status' => $status,
        'create_time' => now()->timestamp,
        'recipient_address' => ['name' => 'Pembeli'],
        'line_items' => [[
            'product_id' => 'tp1', 'sku_id' => 'ts1', 'seller_sku' => '23423423-1',
            'product_name' => 'Digital Thermometer', 'sku_name' => 'Not Specified',
            'quantity' => $qty, 'sale_price' => 32500,
        ]],
        'payment' => ['total_amount' => 65000],
    ];
}

test('menyimpan pesanan marketplace memotong stok produk website yang terhubung', function () {
    $order = (new TikTokShopService())->saveSingleTikTokOrder(ttsOrder('AWAITING_SHIPMENT', 2));

    expect($this->variant->fresh()->stock)->toBe(9)
        ->and($order->fresh()->payment_details['stock_deducted_at'] ?? null)->not->toBeNull();
});

test('sinkronisasi ulang pesanan yang sama tidak memotong stok dua kali', function () {
    $service = new TikTokShopService();
    $service->saveSingleTikTokOrder(ttsOrder('AWAITING_SHIPMENT', 2));
    $service->saveSingleTikTokOrder(ttsOrder('IN_TRANSIT', 2));
    $service->saveSingleTikTokOrder(ttsOrder('COMPLETED', 2));

    expect($this->variant->fresh()->stock)->toBe(9);
});

test('pesanan marketplace yang dibatalkan mengembalikan stok', function () {
    $service = new TikTokShopService();
    $service->saveSingleTikTokOrder(ttsOrder('AWAITING_SHIPMENT', 2));
    expect($this->variant->fresh()->stock)->toBe(9);

    $service->saveSingleTikTokOrder(ttsOrder('CANCELLED', 2));
    expect($this->variant->fresh()->stock)->toBe(11);
});

test('pesanan belum dibayar tidak memotong stok', function () {
    (new TikTokShopService())->saveSingleTikTokOrder(ttsOrder('UNPAID', 2));

    expect($this->variant->fresh()->stock)->toBe(11);
});

test('backfill memotong stok pesanan lama yang belum terpotong', function () {
    $order = (new TikTokShopService())->saveSingleTikTokOrder(ttsOrder('AWAITING_SHIPMENT', 2));
    // Simulasikan pesanan lama (sebelum perbaikan): stok dikembalikan & penanda dihapus
    $this->variant->update(['stock' => 11]);
    $details = $order->fresh()->payment_details;
    unset($details['stock_deducted_at']);
    $order->updateQuietly(['payment_details' => $details]);

    $this->artisan('marketplace:backfill-stock')->assertSuccessful();

    expect($this->variant->fresh()->stock)->toBe(9);
});
