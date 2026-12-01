<?php

use App\Filament\Pages\LaporanKeuangan;
use App\Models\Order;
use App\Models\PosCashFlow;
use App\Models\User;

test('arus kas POS dengan metode tunai atau rekening otomatis mempengaruhi saldo keuangan real', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $this->actingAs($owner);

    // Penjualan awal: 500.000 Tunai, 1.000.000 Rekening
    Order::create([
        'order_number' => 'POS-TEST-TUNAI-1',
        'customer_name' => 'Pelanggan Tunai',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 500000,
        'shipping_cost' => 0,
        'total_amount' => 500000,
        'payment_details' => ['source' => 'pos'],
    ]);

    Order::create([
        'order_number' => 'POS-TEST-REK-1',
        'customer_name' => 'Pelanggan QRIS',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'qris',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 1000000,
        'shipping_cost' => 0,
        'total_amount' => 1000000,
        'payment_details' => ['source' => 'pos'],
    ]);

    // Pengeluaran Rp 50.000 dari Tunai
    $this->postJson('/pos/cash-flows', [
        'type' => 'out',
        'payment_method' => 'tunai',
        'category' => 'operasional',
        'amount' => 50000,
        'description' => 'Beli es batu',
    ])->assertSuccessful()
        ->assertJsonPath('flow.payment_method', 'tunai')
        ->assertJsonPath('summary.net_cash', 450000);

    // Pengeluaran Rp 200.000 dari Rekening (tidak mengurangi laci tunai)
    $this->postJson('/pos/cash-flows', [
        'type' => 'out',
        'payment_method' => 'rekening',
        'category' => 'bahan_baku',
        'amount' => 200000,
        'description' => 'Transfer beli bahan baku',
    ])->assertSuccessful()
        ->assertJsonPath('flow.payment_method', 'rekening')
        ->assertJsonPath('summary.net_cash', 450000);

    // Pemasukan Rp 150.000 masuk ke Rekening
    $this->postJson('/pos/cash-flows', [
        'type' => 'in',
        'payment_method' => 'rekening',
        'category' => 'pendapatan_lain',
        'amount' => 150000,
        'description' => 'Pemasukan lain via transfer',
    ])->assertSuccessful();

    expect(PosCashFlow::count())->toBe(3);

    $page = new LaporanKeuangan();
    $page->period = 'all';
    $report = $page->reportData;

    // Tunai: 500.000 - 50.000 = 450.000
    // Rekening: 1.000.000 - 200.000 + 150.000 = 950.000
    expect($report['tunai_cashflow_net'])->toBe(-50000.0)
        ->and($report['rekening_cashflow_net'])->toBe(-50000.0)
        ->and($report['tunai_total'])->toBe(450000.0)
        ->and($report['rekening_total'])->toBe(950000.0)
        ->and($report['grand_total'])->toBe(1400000.0);
});

test('arus kas POS tidak dibagikan ke akun POS lain kecuali owner', function () {
    $owner = User::factory()->create(['role' => 'owner', 'name' => 'Owner']);
    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin A']);
    $kasir = User::factory()->create(['role' => 'kasir', 'name' => 'Kasir B']);

    PosCashFlow::create([
        'user_id' => $owner->id,
        'type' => 'out',
        'payment_method' => 'rekening',
        'category' => 'operasional',
        'amount' => 500000,
        'description' => 'Pengeluaran Owner',
        'recorded_at' => now(),
    ]);

    PosCashFlow::create([
        'user_id' => $admin->id,
        'type' => 'out',
        'payment_method' => 'tunai',
        'category' => 'operasional',
        'amount' => 30000,
        'description' => 'Pengeluaran Admin A',
        'recorded_at' => now(),
    ]);

    PosCashFlow::create([
        'user_id' => $kasir->id,
        'type' => 'in',
        'payment_method' => 'tunai',
        'category' => 'modal_awal',
        'amount' => 100000,
        'description' => 'Modal Kasir B',
        'recorded_at' => now(),
    ]);

    // Admin A hanya melihat catatannya sendiri
    $this->actingAs($admin)
        ->getJson('/pos/cash-flows')
        ->assertSuccessful()
        ->assertJsonCount(1, 'flows')
        ->assertJsonPath('flows.0.description', 'Pengeluaran Admin A');

    // Kasir B hanya melihat catatannya sendiri
    $this->actingAs($kasir)
        ->getJson('/pos/cash-flows')
        ->assertSuccessful()
        ->assertJsonCount(1, 'flows')
        ->assertJsonPath('flows.0.description', 'Modal Kasir B');

    // Owner melihat semua catatan dari semua akun
    $this->actingAs($owner)
        ->getJson('/pos/cash-flows')
        ->assertSuccessful()
        ->assertJsonCount(3, 'flows');
});
