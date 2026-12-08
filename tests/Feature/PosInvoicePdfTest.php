<?php

use App\Services\PosInvoicePdfGenerator;

it('generates multi-page A4 PDF when invoice items exceed one page', function () {
    $items = [];
    for ($i = 1; $i <= 25; $i++) {
        $items[] = [
            'product_name' => "Gooseneck Kettle Test Item #{$i} Stainless",
            'variant_label' => 'Hitam 600ml',
            'price' => 200000,
            'quantity' => 1,
            'subtotal' => 200000,
        ];
    }

    $pdf = PosInvoicePdfGenerator::generate([
        'customer_name' => 'Pelanggan Sanubari',
        'subtotal' => 5000000,
        'discount_amount' => 7250,
        'total_amount' => 4992750,
        'bank_info' => 'BCA 123-456-7890 a/n Alat Kopi Malang',
        'qris_instructions' => 'Tunjukkan kode QRIS Kasir Sanubari di kasir',
        'items' => $items,
    ]);

    expect($pdf)->toStartWith('%PDF-1.4')
        ->toContain('Gooseneck Kettle Test Item #1 Stainless')
        ->toContain('Gooseneck Kettle Test Item #25 Stainless')
        ->toContain('LANJUTAN INVOICE')
        ->toContain('Rp 4.992.750')
        ->toContain('Halaman 1 dari')
        ->toMatch('/\/Type \/Pages \/Kids \[.*\] \/Count [2-9]/');
});
