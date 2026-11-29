<?php

use App\Filament\Pages\InventoriStok;
use App\Filament\Pages\PenerimaanPesananTikTok;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

it('renders marketplace inbox orders incrementally', function () {
    $this->actingAs(User::factory()->create(['role' => 'owner']));
    Http::fake();

    $orders = [];
    for ($i = 1; $i <= 25; $i++) {
        $orders[] = [
            'id' => 'ORD-' . $i, 'platform' => 'tiktok', 'platform_label' => 'TikTok Shop', 'platform_color' => 'gray',
            'status' => 'AWAITING_SHIPMENT', 'status_label' => 'Siap dikirim', 'status_color' => 'warning',
            'buyer_name' => 'Pembeli ' . $i, 'buyer_phone' => '-', 'buyer_address' => '-',
            'created_at_formatted' => now()->format('d M Y, H:i'), 'create_time' => now()->timestamp - $i,
            'items' => [], 'total_amount' => 1000, 'subtotal' => 1000, 'seller_discount' => 0, 'buyer_message' => null,
            'shipping_courier' => '-', 'shipping_fee' => 0, 'tracking_number' => null, 'payment_method' => 'COD',
            'is_saved' => false, 'local_order_id' => null, 'local_order_number' => null, 'raw' => [],
        ];
    }
    Cache::put('tts_inbox_orders_list', $orders, now()->addMinutes(10));
    Cache::put('shopee_inbox_orders_list', [], now()->addMinutes(10));

    $c = Livewire::test(PenerimaanPesananTikTok::class)->assertSuccessful();
    expect(count($c->instance()->visibleOrders))->toBe(20);
    $c->assertSee('Menampilkan 20 dari 25 pesanan');

    $c->call('loadMore');
    expect(count($c->instance()->visibleOrders))->toBe(25);
    $c->assertDontSee('Tampilkan 20 pesanan lagi');
});

it('renders inventory stock rows incrementally', function () {
    $this->actingAs(User::factory()->create(['role' => 'owner']));

    for ($i = 1; $i <= 35; $i++) {
        $p = Product::create(['name' => "Produk Stok {$i}", 'slug' => "produk-stok-{$i}", 'series' => 'alat-kopi', 'stock' => 3, 'stock_status' => 'in_stock']);
        ProductVariant::create(['product_id' => $p->id, 'label' => 'Standard', 'sku' => "PS-{$i}", 'price' => 1000, 'stock' => 3, 'stock_status' => 'in_stock']);
    }

    Livewire::test(InventoriStok::class)
        ->assertSuccessful()
        ->assertSee('Menampilkan 30 dari 35 varian')
        ->call('loadMoreStock')
        ->assertDontSee('Tampilkan 30 produk lagi');
});
