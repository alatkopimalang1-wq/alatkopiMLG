<?php

use App\Filament\Resources\EquipmentProducts\Pages\ListEquipmentProducts;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'owner', 'pos_role' => 'owner']));

    for ($i = 1; $i <= 35; $i++) {
        $name = $i <= 3 ? "Grinder Khusus {$i}" : "Alat Seduh {$i}";
        $p = Product::create(['name' => $name, 'slug' => "alat-{$i}", 'series' => 'alat-kopi', 'stock' => 2, 'stock_status' => 'in_stock']);
        ProductVariant::create(['product_id' => $p->id, 'label' => 'Standard', 'sku' => "ALT-{$i}", 'price' => 1000, 'stock' => 2, 'stock_status' => 'in_stock']);
    }
});

it('replaces per-page pagination with load more on the equipment product list', function () {
    $c = Livewire::test(ListEquipmentProducts::class)
        ->assertSuccessful()
        ->assertDontSee('per halaman')
        ->assertSee('Tampilkan 30 produk lagi')
        ->assertSee('Menampilkan 30 dari 35 produk');

    expect($c->instance()->getTableRecords()->count())->toBe(30);

    $c->call('loadMoreProducts')
        ->assertDontSee('Tampilkan 30 produk lagi')
        ->assertSee('Menampilkan semua 35 produk');
    expect($c->instance()->getTableRecords()->count())->toBe(35);
});

it('counts only matching products when searching', function () {
    Livewire::test(ListEquipmentProducts::class)
        ->set('tableSearch', 'Grinder Khusus')
        ->assertSee('Menampilkan semua 3 produk')
        ->assertDontSee('Tampilkan 30 produk lagi');
});
