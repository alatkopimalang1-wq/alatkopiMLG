<?php

use App\Models\Order;
use App\Models\User;

test('staf admin di POS hanya melihat laporan penjualan dan transaksi miliknya sendiri', function () {
    $owner = User::factory()->create(['role' => 'owner', 'name' => 'Owner']);
    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Staf Admin']);
    $kasir = User::factory()->create(['role' => 'kasir', 'name' => 'Kasir Lain']);

    Order::create([
        'order_number' => 'POS-ADMIN-1',
        'user_id' => $admin->id,
        'customer_name' => 'Pelanggan Admin',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 100000,
        'shipping_cost' => 0,
        'total_amount' => 100000,
        'payment_details' => ['source' => 'pos', 'cashier_id' => $admin->id],
    ]);

    Order::create([
        'order_number' => 'POS-KASIR-1',
        'user_id' => $kasir->id,
        'customer_name' => 'Pelanggan Kasir Lain',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'qris',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 250000,
        'shipping_cost' => 0,
        'total_amount' => 250000,
        'payment_details' => ['source' => 'pos', 'cashier_id' => $kasir->id],
    ]);

    // Staf admin meskipun meminta staff_id=all tetap hanya melihat transaksinya sendiri
    $this->actingAs($admin)
        ->getJson('/pos/reports?period=daily&staff_id=all&date=' . now()->format('Y-m-d'))
        ->assertSuccessful()
        ->assertJsonPath('is_staff_restricted', true)
        ->assertJsonPath('total_transactions', 1)
        ->assertJsonPath('total_revenue', 100000)
        ->assertJsonCount(0, 'staff_breakdown');

    $this->actingAs($admin)
        ->getJson('/pos/orders')
        ->assertSuccessful()
        ->assertJsonCount(1, 'orders')
        ->assertJsonPath('orders.0.order_number', 'POS-ADMIN-1');

    // Owner tetap melihat semua transaksi
    $this->actingAs($owner)
        ->getJson('/pos/reports?period=daily&staff_id=all&date=' . now()->format('Y-m-d'))
        ->assertSuccessful()
        ->assertJsonPath('is_staff_restricted', false)
        ->assertJsonPath('total_transactions', 2)
        ->assertJsonPath('total_revenue', 350000);
});
