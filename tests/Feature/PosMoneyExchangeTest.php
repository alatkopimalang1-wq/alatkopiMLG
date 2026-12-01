<?php

use App\Filament\Pages\LaporanKeuangan;
use App\Models\Order;
use App\Models\PosMoneyExchange;
use App\Models\User;

test('tukar uang tunai ke qris dan sebaliknya mengubah rincian metode pembayaran harian dan saldo kas real', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $kasir = User::factory()->create(['role' => 'kasir']);

    Order::create([
        'order_number' => 'POS-EX-1',
        'user_id' => $kasir->id,
        'customer_name' => 'Pelanggan Tunai',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 140000,
        'shipping_cost' => 0,
        'total_amount' => 140000,
        'payment_details' => ['source' => 'pos', 'cashier_id' => $kasir->id],
    ]);

    // Kasir mencatat tukar uang: Tunai (-) -> QRIS (+) Rp 40.000
    $this->actingAs($kasir)
        ->postJson('/pos/money-exchanges', [
            'direction' => 'tunai_to_qris',
            'amount' => 40000,
            'notes' => 'Pelanggan scan QRIS ambil tunai',
        ])
        ->assertSuccessful()
        ->assertJsonPath('exchange.direction', 'tunai_to_qris');

    $report = $this->actingAs($kasir)
        ->getJson('/pos/reports?period=daily&date=' . now()->format('Y-m-d'))
        ->assertSuccessful()
        ->json('report');

    $cashRow = collect($report['payment_breakdown'])->firstWhere('method', 'cash');
    $qrisRow = collect($report['payment_breakdown'])->firstWhere('method', 'qris');

    // Tunai: 140.000 - 40.000 = 100.000; QRIS: 0 + 40.000 = 40.000
    expect((float) $cashRow['total'])->toBe(100000.0)
        ->and((float) $cashRow['exchange_net'])->toBe(-40000.0)
        ->and((float) $qrisRow['total'])->toBe(40000.0)
        ->and((float) $qrisRow['exchange_net'])->toBe(40000.0)
        ->and((float) $report['cash_drawer']['net_cash'])->toBe(100000.0);

    // Non-owner tidak bisa menghapus
    $exId = PosMoneyExchange::first()->id;
    $this->actingAs($kasir)
        ->deleteJson("/pos/money-exchanges/{$exId}")
        ->assertForbidden();

    // Laporan Keuangan Admin juga otomatis menyesuaikan Kas Tunai & Kas Rekening
    $this->actingAs($owner);
    $keuangan = new LaporanKeuangan();
    $keuangan->period = 'all';
    $data = $keuangan->reportData;

    expect($data['tunai_exchange_net'])->toBe(-40000.0)
        ->and($data['rekening_exchange_net'])->toBe(40000.0)
        ->and($data['tunai_total'])->toBe(100000.0)
        ->and($data['rekening_total'])->toBe(40000.0)
        ->and($data['grand_total'])->toBe(140000.0);
});
