<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TimbanganProductsSeeder extends Seeder
{
    public function run(): void
    {
        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $timbangan = Category::where('slug', 'timbangan')->first()
            ?? Category::create(['name' => ['id' => 'Timbangan', 'en' => 'Timbangan'], 'slug' => 'timbangan', 'parent_id' => $coffeeTools->id]);

        $categoryIds = [$coffeeTools->id, $timbangan->id];

        $products = [
            [
                'name' => 'Digital Scale Timemore Basic 3 Black Mirror',
                'brand' => 'Timemore',
                'warranty' => '1 Minggu',
                'description' => "Timemore Basic 3 Black Mirror Digital Coffee Scale — timbangan kopi digital presisi dengan desain minimalis modern, dilengkapi timer bawaan untuk menyeduh espresso dan pour-over V60.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b07bea50fec1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b07beaaed2e1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b07beaaf32fa.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b07beaae211e.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'TMRBMBLK3', 'weight_grams' => 600, 'buy_price' => 460000, 'sell_price' => 650000, 'stock_qty' => 3],
                    ['label' => 'Putih', 'sku' => 'TMRBMWHT3', 'weight_grams' => 600, 'buy_price' => 460000, 'sell_price' => 650000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Gemi Timbangan Kopi Digital Coffee Scale Timer 0.1g 3kg Charging - MS-K10',
                'brand' => 'One Two Cups',
                'warranty' => '3 Minggu',
                'description' => "Gemi Timbangan Kopi Digital Coffee Scale Timer 0.1g 3kg (MS-K10) dengan mode Espresso, Manual, dan Auto Timer serta pengisian daya USB Type-C.\n\nSpesifikasi:\n- Satuan Ukur: g / oz / ml\n- Kapasitas Maksimal: 3 kg | Akurasi: 0.1 g\n- Material: Bodi ABS & Alas Silikon (113 x 113 mm)\n- Dimensi: 183 x 130 x 29 mm\n- Rentang Timer: Hingga 9:59 (PR1 Espresso Mode, PR2 Manual Mode, Auto Timer)\n- Daya: USB Type-C Charging & 3 x AAA (termasuk)\n- Lisensi: No. MKG IMKG.2376.10.2026",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4a02c9437.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4a06ee603.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4a07033bf.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHL2FBK', 'weight_grams' => 600, 'buy_price' => 130000, 'sell_price' => 200000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'HENGTE Timbangan Kopi Digital Coffee Scale Timer 0.1g 5kg - MS-K09',
                'brand' => 'One Two Cups',
                'warranty' => '4 Minggu',
                'description' => "HENGTE Timbangan Kopi Digital Coffee Scale Timer 0.1g 5kg (MS-K09) dengan timer hitung maju dan hitung mundur.\n\nSpesifikasi:\n- Satuan Ukur: g, oz, g/ml, ml, lb\n- Kapasitas Maksimal: 5 kg | Akurasi: 0.1 g\n- Material: Bodi ABS & Alas Silikon (13 x 13 cm)\n- Dimensi Bodi: 19 x 13 x 2.6 cm\n- Tipe Timer: Hitung Maju & Hitung Mundur (3 - 8 Menit)\n- Baterai: 2 x AAA (termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab93c4680d5a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab93c4aba70d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab93c4acdc56.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab93c4ae458b.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWZ3BK', 'weight_grams' => 600, 'buy_price' => 63000, 'sell_price' => 110000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Indeljens Coffee Scale Alte Timbangan Kopi Digital Espresso Flow Rate & Ratio Calculator 2Kg / 0.1g',
                'brand' => 'Indeljens',
                'warranty' => '5 Minggu',
                'description' => "Indeljens Coffee Scale Alte — timbangan kopi digital presisi dengan fitur penghitung Flow Rate dan Automatic Ratio Calculation.\n\nSpesifikasi:\n- Kapasitas Maksimum: 2 kg | Akurasi: 0.1 g\n- Satuan: g / ml / oz\n- Fitur: Tare (Zero), Timer, Flow Rate Calculation, Automatic Ratio Calculation\n- Sensor: High Precision Strain Gauge Sensor\n- Daya: Rechargeable Battery",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7c8a0b352.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7c8e59f75.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7c8e6d31b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7c8e724fe.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'INJVFFHGR', 'weight_grams' => 600, 'buy_price' => 216000, 'sell_price' => 260000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'FREESIA Timbangan Kopi Digital Timer Coffee Scale 2kg 0.1g - C06 - Black',
                'brand' => 'One Two Cups',
                'warranty' => '6 Minggu',
                'description' => "FREESIA Timbangan Kopi Digital Timer Coffee Scale 2kg 0.1g (C06) warna hitam dengan baterai isi ulang USB Type-C.\n\nSpesifikasi:\n- Satuan Ukur: oz, g, ml\n- Rentang Pengukuran: 0.2 g - 2 kg (akurasi 0.1 g)\n- Material: ABS & Silikon | Dimensi: 144 x 124 x 22 mm\n- Baterai: 400 mAh (3.7 V, USB Type-C, kabel ±50 cm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0eaa9815f69.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0eaa980b68d.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW02BK', 'weight_grams' => 600, 'buy_price' => 118000, 'sell_price' => 200000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Sendok Takar Scale Thermometer',
                'brand' => 'One Two Cups',
                'warranty' => '7 Minggu',
                'description' => "Sendok Takar Scale Thermometer (ANENG HTC-6) — sendok takar digital multifungsi dengan jarum pengukur suhu.\n\nSpesifikasi:\n- Material: ABS & 304 Stainless Steel\n- Dimensi: Panjang Alat Ukur 128 mm, Sendok Ukur 70 mm, Jarum Suhu 20 mm\n- Baterai: 1 x CR2032 (termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c0ea0aae.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c1303030.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '3232233232', 'weight_grams' => 600, 'buy_price' => 52000, 'sell_price' => 80000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Digital Scale XMARK Timer USB',
                'brand' => 'One Two Cups',
                'warranty' => '8 Minggu',
                'description' => "Digital Scale XMARK Timer USB dengan layar HD LED Digits Display dan 4 mode penyeduhan otomatis maupun manual.\n\nSpesifikasi:\n- Beban Maksimal: 3 kg (akurasi 0.1 g) | Satuan: g / oz\n- Material: Plastik & Karet | Dimensi: 16.9 x 12.9 x 3 cm (Pad 10.5 x 13 cm)\n- Waktu Timer: Hingga 9 Menit 59 Detik | Baterai: 300 mAh (USB Type-C, kabel ±25 cm)\n- Mode: 4 Mode Penimbangan & Timer (termasuk Mode Konsentrasi Italia)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5accb02e1d.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5acd20873c.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHAAFBK', 'weight_grams' => 600, 'buy_price' => 123000, 'sell_price' => 180000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Digital Scale V60 Timer Digipounds Cap 3 kg',
                'brand' => 'One Two Cups',
                'warranty' => '9 Minggu',
                'description' => "Digital Scale V60 Timer Digipounds kapasitas 3 kg dengan akurasi 0.1 g dan layar LCD lebar.\n\nSpesifikasi:\n- Satuan Ukur: oz, lb, g/ml, g, ml | Akurasi: 0.1 g (maks 3 kg)\n- Material: Plastik & Karet\n- Dimensi: Timbangan 19.5 x 13 x 3 cm, Area Pengukuran 12.8 x 12.8 cm, LCD 6.5 x 2.5 cm\n- Baterai: 2 x AAA (termasuk) | Lisensi: No. MKG IMKG.225.01.2026",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ad0ee5388.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ad126a530.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'LHHW01BK', 'weight_grams' => 600, 'buy_price' => 62137, 'sell_price' => 110000, 'stock_qty' => 21]],
            ],
            [
                'name' => 'Digital Scale Timer USB KC 803',
                'brand' => 'No Brand',
                'warranty' => '10 Minggu',
                'description' => "Digital Scale Timer USB KC 803 dengan full rubber case anti slip & tahan percikan air serta panel LED tempered glass.\n\nSpesifikasi:\n- Kapasitas Maksimal: 2 kg (increment 0.1 g) | Satuan: gram, oz, ml\n- Display: Tempered Glass Panel LED (87 x 18 mm)\n- Baterai: Lithium 3.7V / 1000 mAh rechargeable (kabel micro USB)\n- Fitur: 4 mode operasi, Auto Tare, Auto Off\n- Dimensi: 164 x 164 x 25 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ada2b9ce7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ada9d716d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ada9e7fc2.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '23423423-0', 'weight_grams' => 600, 'buy_price' => 330000, 'sell_price' => 400000, 'stock_qty' => 8],
                    ['label' => 'Putih', 'sku' => '23423423-1', 'weight_grams' => 600, 'buy_price' => 330000, 'sell_price' => 400000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Digital Scale Timer Mini Buit in Strap',
                'brand' => 'One Two Cups',
                'warranty' => '12 Minggu',
                'description' => "Digital Scale Timer Mini Built-in Strap dengan ukuran ringkas 10 x 9 x 2 cm untuk espresso maupun travel.\n\nSpesifikasi:\n- Satuan Ukur: g, ml, oz | Kapasitas Maksimal: 2 kg (akurasi 0.1 g)\n- Material: Plastik & Silikon | Dimensi: 10 x 9 x 2 cm\n- Baterai: 800 mAh (3.7 V, kabel USB Type-C 50 cm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5adeb6232f.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5adeedf567.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5adfc59522.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT3JBK', 'weight_grams' => 600, 'buy_price' => 157766, 'sell_price' => 225000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'Digital Scale Timer BK01 USB',
                'brand' => 'One Two Cups',
                'warranty' => '13 Minggu',
                'description' => "Digital Scale Timer BK01 USB — timbangan kopi digital presisi dengan fitur timer dan pengisian daya USB.",
                'photos' => [],
                'variants' => [['label' => 'Standard', 'sku' => '4535', 'weight_grams' => 600, 'buy_price' => 110000, 'sell_price' => 160000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Digital Scale Timemore Dual Sensor',
                'brand' => 'Timemore',
                'warranty' => '14 Minggu',
                'description' => "Timemore Dual Sensor Digital Coffee Scale dengan sensor ganda untuk mengukur berat air tuangan dan hasil ekstraksi secara bersamaan.\n\nSpesifikasi:\n- Rentang Pengukuran: 0.5 gr - 2000 gr\n- Baterai: 2300 mAh Lithium (Port USB-C)\n- Kelengkapan: 1 Unit Base, 1 Bracket, 1 Dripper Holder, 1 Silicone Pad, 1 Kabel Type-C",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aebc43344.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aec0d3d5f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TMRDS2', 'weight_grams' => 600, 'buy_price' => 1975000, 'sell_price' => 2300000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Digital Scale Timemore Basic 2 Black Mirror White',
                'brand' => 'Timemore',
                'warranty' => '15 Minggu',
                'description' => "Timemore Black Mirror Basic 2 White Original — timbangan kopi digital dengan timer terintegrasi dan indikator flow rate.\n\nSpesifikasi:\n- Dimensi: 152 x 130 x 26 mm | Kapasitas: Maks 2 kg (Akurasi 0.1 gr)\n- Baterai: 1600 mAh rechargeable (USB Type-C)\n- Kelengkapan: Unit Scale, Kabel USB-C, Silicon Heat Pad, User Manual",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af57e9bdb.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af637b59e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af6359078.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TMRBMWHT2', 'weight_grams' => 600, 'buy_price' => 477777, 'sell_price' => 650000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Digital Scale Timemore Basic 2 Black Mirror Hitam',
                'brand' => 'Timemore',
                'warranty' => '16 Minggu',
                'description' => "Timemore Black Mirror Basic 2 Hitam Original — timbangan kopi digital presisi dengan timer dan silicone heat pad.\n\nSpesifikasi:\n- Dimensi: 152 x 130 x 26 mm | Kapasitas: Maks 2 kg (Akurasi 0.1 gr)\n- Baterai: 1600 mAh rechargeable (USB Type-C)\n- Kelengkapan: Unit Scale, Kabel USB-C, Silicon Heat Pad, User Manual",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af82d061f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af931a234.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5af9e3492c.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TMRBMBLK2', 'weight_grams' => 600, 'buy_price' => 441666, 'sell_price' => 600000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Digital Scale Small Cap 3 Kg',
                'brand' => 'One Two Cups',
                'warranty' => '17 Minggu',
                'description' => "Digital Scale Small kapasitas 3 kg dengan akurasi 0.1 g, ringkas dan dilengkapi 2 wadah plastik.\n\nSpesifikasi:\n- Satuan Ukur: g, gn, oz, ozt, dwt, ct, lb, tl, ml\n- Kapasitas: 3 kg (Akurasi 0.1 g) | Material: Plastik & Aluminium\n- Dimensi Timbangan: 10.6 x 12.7 x 2.1 cm (Area Ukur 10 x 10 cm)\n- Baterai: 2 x AAA (termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5afda1d161.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5afdf6124d.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHA3USV', 'weight_grams' => 600, 'buy_price' => 46454, 'sell_price' => 60000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Digital Scale Nano Type C KC200',
                'brand' => 'One Two Cups',
                'warranty' => '18 Minggu',
                'description' => "Digital Scale Nano Type-C (KC200) berukuran ultra-compact 9 x 9.5 x 1.9 cm yang pas di drip tray mesin espresso.\n\nSpesifikasi:\n- Satuan Ukur: oz, g | Rentang: 0.3 - 2000 g (Akurasi 0.1 g)\n- Material: ABS & Silikon | Dimensi: 9 x 9.5 x 1.9 cm (Pad 9 x 7 x 1.5 cm)\n- Baterai: 3.7 V Li-Ion (USB Type-C, kabel ±50 cm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b00df1ac2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b017e63e9.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b018023b7.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT81BK', 'weight_grams' => 600, 'buy_price' => 176666, 'sell_price' => 320000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Digital Scale Mini Timer',
                'brand' => 'One Two Cups',
                'warranty' => '19 Minggu',
                'description' => "Digital Scale Mini Timer ramping berbahan ABS dan Stainless Steel dengan kapasitas 2 kg.\n\nSpesifikasi:\n- Satuan Ukur: g, g/ml, ml, oz, lb | Kapasitas: 2 kg (Akurasi 0.1 g)\n- Material: ABS & Stainless Steel | Dimensi: 7.7 x 14.2 x 1.7 cm (Alas 7.5 x 10 cm)\n- Baterai: 2 x AAA (termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b04a7adc4.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b051d0591.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b051c94fd.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT3PBK', 'weight_grams' => 600, 'buy_price' => 90444, 'sell_price' => 150000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'Digital Scale Kona with Timer',
                'brand' => 'One Two Cups',
                'warranty' => '20 Minggu',
                'description' => "Digital Scale Kona with Timer kapasitas 3 kg dilengkapi rubber pad tahan panas dan timer hingga 9 menit 59 detik.\n\nSpesifikasi:\n- Satuan: g, oz, ml | Rentang: 0.3 g - 3000 g (3 kg)\n- Akurasi: 0.1 g (0.3-500 g), 0.5 g (501-1000 g), 1 g (1001-3000 g)\n- Material: Plastik & Karet | Dimensi: 18 x 13 x 2.5 cm\n- Baterai: 3 x AAA (tidak termasuk) | Auto-Off: 2 Menit",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b089127c7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b08e0f2c4.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b08e32fbb.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAC6BK', 'weight_grams' => 600, 'buy_price' => 78000, 'sell_price' => 120000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Digital Scale KONA Timer with USB Charge',
                'brand' => 'One Two Cups',
                'warranty' => '21 Minggu',
                'description' => "Digital Scale KONA Timer versi USB Charge berbahan ABS dengan pilihan daya baterai Lithium rechargeable atau 3 x AAA.\n\nSpesifikasi:\n- Satuan: g / oz / ml | Kapasitas: 3 kg\n- Akurasi: 0.1 g (0.3-500 g), 0.5 g (501-1000 g), 1 g (>1000 g)\n- Dimensi: 18 x 13 x 2.5 cm | Kabel USB Type-C: ±50 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b0d89fcf5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b0dd4731d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b0dd82f7c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b109364ea.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHW21BK', 'weight_grams' => 600, 'buy_price' => 89015, 'sell_price' => 150000, 'stock_qty' => 18]],
            ],
            [
                'name' => 'Digital Scale Invisible Screen',
                'brand' => 'One Two Cups',
                'warranty' => '22 Minggu',
                'description' => "Digital Scale Invisible Screen dengan permukaan mulus dan layar LED tersembunyi serta pengisian USB Type-C.\n\nSpesifikasi:\n- Satuan: oz, ml, g | Kapasitas: 3 kg (Akurasi 0.1 g)\n- Material: ABS, Karet, Stainless Steel | Dimensi: 13 x 15 x 2.2 cm\n- Baterai: Lithium Rechargeable 400 mAh (3.7 V, USB Type-C 27 cm) | Auto-Off: 180 Detik",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b152a79c8.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b15921dea.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b15c7ff47.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHZ2JBK', 'weight_grams' => 600, 'buy_price' => 84571, 'sell_price' => 150000, 'stock_qty' => 25]],
            ],
            [
                'name' => 'Digital Scale 5KW',
                'brand' => 'One Two Cups',
                'warranty' => '23 Minggu',
                'description' => "Digital Scale 5KW dengan platform Stainless Steel dan nampan pelindung untuk menimbang kopi maupun bahan dapur.\n\nSpesifikasi:\n- Satuan Ukur: g, gn, ct, oz, ozt, dwt | Kapasitas: 3 kg (Resolusi 0.1 g)\n- Dimensi Timbangan: 180 x 115 x 25 mm | Platform: 100 x 100 mm | Nampan: 190 x 145 x 25 mm\n- Daya: 2 x Baterai AAA",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b18d6a702.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b192159a7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b1921612f.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHA1QBK', 'weight_grams' => 600, 'buy_price' => 92000, 'sell_price' => 140000, 'stock_qty' => 13]],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            $totalStock = array_sum(array_column($item['variants'], 'stock_qty'));
            $prices = array_column($item['variants'], 'sell_price');
            $productStockStatus = $totalStock > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'series' => 'alat-kopi',
                    'origin' => $item['brand'],
                    'warranty' => $item['warranty'],
                    'description' => ['id' => $item['description'], 'en' => $item['description']],
                    'short_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                    'freshness_days' => 365,
                    'min_price' => min($prices),
                    'max_price' => max($prices),
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $totalStock,
                    'stock_status' => $productStockStatus,
                    'channel' => 'all',
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($categoryIds);

            foreach ($item['variants'] as $v) {
                ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'weight_grams' => $v['weight_grams'],
                        'price' => $v['sell_price'],
                        'cost_price' => $v['buy_price'],
                        'stock' => $v['stock_qty'],
                        'stock_status' => $v['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock',
                    ]
                );
            }

            foreach ($item['photos'] as $index => $photoUrl) {
                $ext = pathinfo(parse_url($photoUrl, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION) ?: 'jpg';
                $imagePath = "products/{$slug}-" . ($index + 1) . ".{$ext}";

                if (! $disk->exists($imagePath)) {
                    $response = Http::timeout(20)->get($photoUrl);
                    if ($response->successful()) {
                        $disk->put($imagePath, $response->body());
                    }
                }

                if ($disk->exists($imagePath)) {
                    ProductImage::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'sort_order' => $index,
                        ],
                        [
                            'path' => $imagePath,
                            'alt' => $item['name'],
                            'is_primary' => $index === 0,
                        ]
                    );
                }
            }

            $product->syncPricesFromVariants();
        }
    }
}
