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

class BarToolsAccessoriesProductsSeeder extends Seeder
{
    public function run(): void
    {
        $aksesorisBar = Category::where('slug', 'aksesoris-bar')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Bar', 'en' => 'Aksesoris Bar'], 'slug' => 'aksesoris-bar', 'parent_id' => null]);

        $aksesorisBarLainnya = Category::where('slug', 'aksesoris-bar-lainnya')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Bar Lainnya', 'en' => 'Aksesoris Bar Lainnya'], 'slug' => 'aksesoris-bar-lainnya', 'parent_id' => $aksesorisBar->id]);

        $creamSodaMaker = Category::where('slug', 'cream-soda-maker')->first()
            ?? Category::create(['name' => ['id' => 'Cream & Soda Maker', 'en' => 'Cream & Soda Maker'], 'slug' => 'cream-soda-maker', 'parent_id' => $aksesorisBar->id]);

        $toolkitEspresso = Category::where('slug', 'toolkit-espresso')->first()
            ?? Category::create(['name' => ['id' => 'Toolkit Espresso', 'en' => 'Toolkit Espresso'], 'slug' => 'toolkit-espresso', 'parent_id' => null]);

        $aksesorisEspresso = Category::where('slug', 'aksesoris-espresso')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Espresso', 'en' => 'Aksesoris Espresso'], 'slug' => 'aksesoris-espresso', 'parent_id' => $toolkitEspresso->id]);

        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $thermometer = Category::where('slug', 'thermometer')->first()
            ?? Category::create(['name' => ['id' => 'Thermometer', 'en' => 'Thermometer'], 'slug' => 'thermometer', 'parent_id' => $coffeeTools->id]);

        $coffeeCleaner = Category::where('slug', 'coffee-cleaner')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Cleaner', 'en' => 'Coffee Cleaner'], 'slug' => 'coffee-cleaner', 'parent_id' => $coffeeTools->id]);

        $aksesorisManualBrew = Category::where('slug', 'aksesoris-manual-brew')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Manual Brew', 'en' => 'Aksesoris Manual Brew'], 'slug' => 'aksesoris-manual-brew', 'parent_id' => $coffeeTools->id]);

        $otherEquipments = Category::where('slug', 'other-equipments')->first()
            ?? Category::create(['name' => ['id' => 'Other Equipments', 'en' => 'Other Equipments'], 'slug' => 'other-equipments', 'parent_id' => null]);

        $frother = Category::where('slug', 'frother')->first()
            ?? Category::create(['name' => ['id' => 'Frother', 'en' => 'Frother'], 'slug' => 'frother', 'parent_id' => $otherEquipments->id]);

        $blender = Category::where('slug', 'blender')->first()
            ?? Category::create(['name' => ['id' => 'Blender', 'en' => 'Blender'], 'slug' => 'blender', 'parent_id' => $otherEquipments->id]);

        $catMap = [
            'bar_lainnya' => [$aksesorisBar->id, $aksesorisBarLainnya->id],
            'cream_soda' => [$aksesorisBar->id, $creamSodaMaker->id],
            'aksesoris_espresso' => [$toolkitEspresso->id, $aksesorisEspresso->id],
            'thermometer' => [$coffeeTools->id, $thermometer->id],
            'cleaner' => [$coffeeTools->id, $coffeeCleaner->id],
            'manual_brew' => [$coffeeTools->id, $aksesorisManualBrew->id],
            'frother' => [$otherEquipments->id, $frother->id],
            'blender' => [$otherEquipments->id, $blender->id],
        ];

        $products = [
            [
                'name' => 'Box cup storage',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Box Cup Storage serbaguna untuk menyimpan gelas cup, tutup gelas, sedotan, dan perlengkapan bar kopi agar meja kasir & bar tetap rapi.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b190e1ad70d8.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '38484', 'weight_grams' => 3000, 'buy_price' => 0, 'sell_price' => 250000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'AIKEN Magnetic Puck Screen Remover N52 Adjustable Extendable - RP-10',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "AIKEN Magnetic Puck Screen Remover N52 (RP-10) memudahkan pengambilan puck screen dari portafilter secara praktis dengan gagang tekan-tarik dan magnet N52 berdaya tarik kuat.\n\nSpesifikasi:\n- Material: Metal dan Magnet N52\n- Dimensi: 1.8 x 5.4 cm\n- Fitur: Tekanan magnet dapat disesuaikan (adjustable) dengan desain ringkas dan ergonomis",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aeec0309e2f1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aeec033484aa.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHL45BK', 'weight_grams' => 200, 'buy_price' => 30000, 'sell_price' => 55000, 'stock_qty' => 14]],
            ],
            [
                'name' => 'Focket Termometer Digital Digital Single Probe - HY-2705',
                'brand' => 'No Brand',
                'cat' => 'thermometer',
                'description' => "Focket Termometer Digital Single Probe (HY-2705) berbahan Stainless Steel dengan pembacaan suhu cepat 2-3 detik untuk menyeduh kopi, susu, maupun keperluan dapur.\n\nSpesifikasi:\n- Rentang Pengukuran: -20 hingga 220 °C (-4 hingga 428 °F)\n- Akurasi: ±1 °C (0 - 100 °C) / ±2 °C (rentang lainnya)\n- Lama Pengukuran: 2 - 3 detik\n- Material: Stainless Steel\n- Dimensi: Panjang Total 135 mm, Probe 103 mm, Diameter Body 43 mm, Holder 4 x 1.5 x 3.8 cm\n- Baterai: 1 x CR2032 (termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ae423fcb6509.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ae423ff01d7e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ae424014b2ea.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ae4240461db4.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHL1WGY', 'weight_grams' => 200, 'buy_price' => 68000, 'sell_price' => 110000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Landis Kuas Pembersih Portafilter Gilingan Kopi Bendable Coffee Brush - JN75',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Landis Kuas Pembersih Portafilter & Grinder (JN75) dengan kepala kuas fleksibel (bendable) dan handle ABS motif kayu.\n\nSpesifikasi:\n- Material Handle: ABS Motif Kayu\n- Dimensi Total: 1.8 x 1.8 x 19.5 cm\n- Diameter Gagang: 1.8 cm | Kepala Kuas: 1.5 cm | Panjang Bulu Kuas: 4.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc495caa74a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc495cd8ca8.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHL49BR', 'weight_grams' => 200, 'buy_price' => 26500, 'sell_price' => 35000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'vesper flow jet pump water dispenser system / pompa air minum galon mesin kopi',
                'brand' => 'Vesper',
                'cat' => 'manual_brew',
                'description' => "Vesper Flow Jet Pump Water Dispenser System — sistem pompa air galon otomatis untuk suplai air mesin kopi espresso maupun dispenser bar kafe.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4714ec18f.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'QWEQW', 'weight_grams' => 1000, 'buy_price' => 1200000, 'sell_price' => 1400000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'One Two Cups Foldable Coffee Drip Holder Support Stand Machine V60 - KMS-01',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "One Two Cups Foldable Coffee Drip Holder (KMS-01) berbahan Aluminium Alloy yang kokoh dan dapat dilipat untuk menyangga dripper V60.\n\nSpesifikasi:\n- Material: Aluminium Alloy\n- Tinggi Total: 12.3 cm (Tinggi Ideal Penggunaan: 11.9 cm)\n- Diameter Lubang Holder: 6.7 cm\n- Dimensi Alas: 9.5 x 7.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6abc9eed06bb1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6abc9eef2a310.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW8ABK', 'weight_grams' => 300, 'buy_price' => 70000, 'sell_price' => 110000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Vesper magnetic WDT tools coffee needle distributor black phantom x 58mm',
                'brand' => 'Vesper',
                'cat' => 'aksesoris_espresso',
                'description' => "Vesper Magnetic WDT Tools Black Phantom X 58mm dilengkapi 14 jarum stainless steel dan ujung magnetik dengan mekanisme tekan otomatis (auto).\n\nSpesifikasi:\n- Brand: Vesper\n- Material: Aluminium Alloy & Stainless Steel\n- Warna: Black\n- Versi: Auto Magnetic (14 jarum)\n- Ukuran: 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aaa6f2903008.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aaa6f2cd7a10.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aaa6f2ce2d0f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'PHTMX58', 'weight_grams' => 600, 'buy_price' => 470000, 'sell_price' => 580000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'One Two Cups Tempat Kertas Kopi V60 Filter Paper Holder 100 Slot - V02 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Tempat Kertas Filter Kopi V60 One Two Cups (V02) warna hitam berbahan Food Grade Resin dengan kapasitas hingga 100 lembar kertas filter.\n\nSpesifikasi:\n- Material: Food Grade Resin\n- Dimensi Bodi Luar: 14.1 x 15.3 x 7.4 cm\n- Lebar Dalam Slot: 6.4 cm | Kedalaman Slot: 13.4 cm\n- Kapasitas: Hingga 100 lembar kertas filter",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7f6258ef6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7f623b438.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a9f7f5e795f0.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWH8BK', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 120000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'CLITON Hand Milk Frother USB Charge 300mAh - EF-B-BOX - Black',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "CLITON Hand Milk Frother USB Charge 300mAh (EF-B-BOX) dengan 3 tingkat kecepatan dan 3 kepala pengaduk Stainless Steel 304.\n\nSpesifikasi:\n- Kecepatan Motor: Low 7000 RPM, Medium 9000 RPM, High 11000 RPM\n- Material: Bodi ABS, Kepala Mixer Stainless Steel 304\n- Dimensi Bodi: 3.2 x 3.2 x 13 cm | Kotak Penyimpanan: 8.2 x 4 x 15.5 cm\n- Panjang Kepala Pengaduk: Balon 14 cm, Spring 11 cm, Hook Whisk 12.5 cm\n- Baterai: 300 mAh USB Type-C (pengisian ±2.5 jam)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f15b62641d.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f15b9b6da3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f15ba111d3.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWUIBK', 'weight_grams' => 300, 'buy_price' => 52000, 'sell_price' => 80000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Portafilter Bottomless Naked Detachable Stainless 51mm - NP55 - Wooden',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Portafilter Bottomless Naked 51mm (NP55) dengan sistem handle kayu yang dapat dilepas-pasang (detachable).\n\nSpesifikasi:\n- Material: Stainless Steel & Kayu\n- Panjang Total: 21.6 cm\n- Diameter Luar: 6.8 cm | Diameter Filter: 51 mm\n- Sistem Handle: Detachable / Lepas Pasang",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f146cc5563.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f146f3bcad.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWKQWD', 'weight_grams' => 600, 'buy_price' => 235000, 'sell_price' => 350000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Coffee Paper Filter Negotiator Cone Assistant V60 Dripper T1',
                'brand' => 'Vesper',
                'cat' => 'manual_brew',
                'description' => "V60 Drip Negotiator / Stamping Press Cone Assistant membantu merapatkan kertas filter ke dinding dripper untuk meminimalisir channeling saat manual brew.\n\nSpesifikasi:\n- Material: PC Food Grade (tahan air panas hingga 100 °C), 20 ribs\n- Kompatibilitas: Hario V60, Origami Dripper, Timemore Optical & B75",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7bfb4e461d7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7bfb51a274e.jpeg',
                ],
                'variants' => [
                    ['label' => 'Clear', 'sku' => 'STMRR-0', 'weight_grams' => 300, 'buy_price' => 61800, 'sell_price' => 90000, 'stock_qty' => 23],
                    ['label' => 'Ungu', 'sku' => 'STMRR-1', 'weight_grams' => 300, 'buy_price' => 45000, 'sell_price' => 90000, 'stock_qty' => 9],
                    ['label' => 'Hitam', 'sku' => 'STMRR-2', 'weight_grams' => 300, 'buy_price' => 45000, 'sell_price' => 90000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Slyz Blower Brush Aksesoris Pembersih Coffee Grinder Portafilter 2in1 - Slyz20 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Slyz Blower Brush 2-in-1 (Slyz20) menggabungkan blower angin dan kuas pembersih untuk membersihkan sisa bubuk kopi pada grinder dan portafilter.\n\nSpesifikasi:\n- Material Blower: TPE & Plastik | Kuas: Kayu & Nilon\n- Panjang Kuas: 13.5 cm\n- Dimensi Blower: Panjang 14.5 cm, Diameter Body 5.1 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a3a627e26.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a3ac592a0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a3ac64e60.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKTGBK', 'weight_grams' => 300, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 21]],
            ],
            [
                'name' => 'Hand Mixer Mini Pengocok Telur Kopi Milk Frother 300mAh - HMP10 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Hand Mixer Mini Milk Frother 300mAh (HMP10) dengan 3 mode kecepatan dan pengisian USB Type-C.\n\nSpesifikasi:\n- Material: ABS & Stainless Steel 304\n- Dimensi Hand Mixer: ±3 x 11.5 cm | Frother: 2.5 x 11.5 cm\n- Kecepatan: 3 Mode (4500, 6000, 8000 RPM) | Kebisingan: < 60 dB\n- Daya: 5 W | Baterai: Lithium 14500 300 mAh (USB Type-C, kabel ±30 cm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a696d26501b1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a696d292457c.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTZYBK', 'weight_grams' => 300, 'buy_price' => 20000, 'sell_price' => 45000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Dosing Ring Portafilter Magnetic Aluminium Alloy 58mm - CP1 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Dosing Ring Portafilter Magnetic Aluminium Alloy 58mm (CP1) warna hitam untuk menjaga bubuk kopi tetap rapi di dalam basket.\n\nSpesifikasi:\n- Material: Aluminium Alloy\n- Dimensi: 71 x 71 x 28 mm (58 mm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a434c395ab2e.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a434c3e4ed3b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a434c3e45f1c.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHW19BK', 'weight_grams' => 300, 'buy_price' => 26000, 'sell_price' => 45000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Puck Screen Portafilter Espresso Double Layer 150 Micron 51.5mm - SUS304 - Silver',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Puck Screen Portafilter Espresso Double Layer 150 Micron ukuran 51.5mm berbahan Stainless Steel 304 untuk distribusi air seduhan lebih merata dan menjaga kebersihan shower screen.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter: 51.5 mm | Tebal: 1.5 mm\n- Ukuran Lubang: 150 Micron",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed37ba126a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed37fe5f0c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed38043aa6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKAUSV', 'weight_grams' => 300, 'buy_price' => 15000, 'sell_price' => 40000, 'stock_qty' => 26]],
            ],
            [
                'name' => 'Saringan Teh Kain Kecil',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Saringan kain halus dan awet untuk menyaring Thai Tea, teh tarik, maupun kopi tubruk.\n\nSpesifikasi:\n- Diameter: 12 cm\n- Panjang Kain: 16 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2815cb7638c.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => '654674574', 'weight_grams' => 300, 'buy_price' => 11000, 'sell_price' => 15000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Trieste Mixer Elektrik Pengaduk Minuman Otomatis Lifting 100W - HSM-707S - Black',
                'brand' => 'Trieste',
                'cat' => 'frother',
                'description' => "Trieste Mixer Elektrik Pengaduk Minuman Otomatis Lifting 100W (HSM-707S) dilengkapi cangkir stainless steel 500 ml dan 2 tingkat kecepatan.\n\nSpesifikasi:\n- Voltase: 220-240 V, 50/60 Hz | Daya: 100 W\n- Material: Bodi ABS, Beater Plastik, Cup & Batang Pengaduk Stainless Steel\n- Dimensi Mesin: Base 173 x 121 x 26 mm, Tinggi 400 mm, Panjang Pengaduk 125 mm (tinggi 17 - 34 cm)\n- Kapasitas Cangkir: 500 ml (67 x 89 x 144 mm) | Panjang Kabel: 1 m\n- Kecepatan: 2 Kecepatan",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1fafe8d7e82.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1fafed2251f.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'T0HW04BK', 'weight_grams' => 2000, 'buy_price' => 330000, 'sell_price' => 450000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'One Two Cups Milk Frother 1200mAh - FM-NPQ - White',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "One Two Cups Milk Frother 1200mAh (FM-NPQ) warna putih lengkap dengan bracket dudukan, 2 jenis whisk Stainless Steel 304, dan 3 kecepatan.\n\nSpesifikasi:\n- Material: Kepala Pengaduk Stainless Steel 304, Bodi ABS\n- Dimensi Bodi: 3.6 x 3.6 x 16.4 cm | Bracket: 9 x 18.5 cm\n- Panjang Whisk: Balloon 15 cm, Milk Frother 11.5 cm | Kabel USB Type-C: ±45 cm\n- Kecepatan: 4500 / 6000 / 8000 RPM\n- Baterai: Lithium-Ion 18650 1200 mAh (USB Type-C)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0743954add9.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a07439ac94fc.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a07439ad5e24.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '22HT0OWH', 'weight_grams' => 500, 'buy_price' => 75000, 'sell_price' => 130000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Milk Frother One Two Cup USB Charge - Black',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Milk Frother One Two Cups USB Charge warna hitam dengan 3 mode kecepatan dan pengisian daya USB Type-C.\n\nSpesifikasi:\n- Material: Body Plastik PP, Pengaduk Stainless Steel 304\n- Dimensi Hand Mixer: ±2.5 x 12.9 cm | Frother: 2.5 x 11 cm\n- Kecepatan: 3 Mode (Low, Medium, High)\n- Baterai: Lithium 14500 500 mAh (USB Type-C, kabel ±15 cm, pengisian ±2 jam)\n- Daya: 3 W",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016eae9bde3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016eace8109.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016eb148ec8.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '22HT01BK', 'weight_grams' => 500, 'buy_price' => 22000, 'sell_price' => 40000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Cup Holder Plastik 4 Sekat Stand Segitiga',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Cup Holder Plastik 4 Sekat model stand segitiga untuk menata gelas cup, tutup cup, dan perlengkapan minuman di meja bar agar lebih rapi.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f8985f86436.webp'],
                'variants' => [['label' => 'Standard', 'sku' => 'CHB-4CupHolder', 'weight_grams' => 2000, 'buy_price' => 179714, 'sell_price' => 250000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'One Two Cups Toples Kaca Biji Kopi Coffee Beans Vacuum Sealed Lid 1800 ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Toples Kaca Borosilikat penyimpan biji kopi dengan tutup kedap udara (Vacuum Sealed Lid) kapasitas 1.800 ml.\n\nSpesifikasi:\n- Material: Kaca Borosilikat (tebal 3 mm) & Tutup Plastik\n- Dimensi 1.8 L: Diameter Tutup 10.2 cm, Diameter Alas 10.5 cm, Tinggi 23 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e654062521a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6540b25dec.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6540b3af78.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKCPBK', 'weight_grams' => 1000, 'buy_price' => 55000, 'sell_price' => 85000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Gelas Keramik Sensory Cup 300ml- PINK',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Gelas Keramik Sensory Cup warna Pink untuk menikmati karakter aroma dan rasa kopi specialty.\n\nSpesifikasi:\n- Bahan: Keramik\n- Kapasitas: ±300 - 360 ml\n- Berat: ±325 gr",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1db57cb82e.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'CERAMICSENSORYCUPPN', 'weight_grams' => 1000, 'buy_price' => 125000, 'sell_price' => 160000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'YUTAO Hand Mixer Milk Frother 400mAh with Glass',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "YUTAO Hand Mixer Mini Pengocok Kopi / Milk Frother 400mAh (SME-01) lengkap dengan gelas ukur kaca dan kabel USB Type-C.\n\nSpesifikasi:\n- Material: Mixer Plastik PP & Stainless Steel 304 | Gelas: Kaca\n- Dimensi Mixer: 2.7 x 2.7 x 23.5 cm | Gelas: 8.5 x 8.5 x 15.5 cm\n- Baterai: 400 mAh (USB Type-C, kabel 19 cm) | Daya: 3 W",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dd3519062.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '7RHTA2WH', 'weight_grams' => 700, 'buy_price' => 42000, 'sell_price' => 80000, 'stock_qty' => 11]],
            ],
            [
                'name' => 'Whipped Cream Dispenser Full Stainless 500 ml',
                'brand' => 'No Brand',
                'cat' => 'cream_soda',
                'description' => "Cream Whipper Dispenser kapasitas 500 ml dengan nozzle stainless steel untuk membuat whipped cream atau foam minuman.\n\nSpesifikasi:\n- Volume: 500 ml (diameter tabung 8 cm, tinggi 30.5 cm)\n- Berat: 540 gr\n- Kelengkapan: 3 ujung kepala dekorasi dan 1 sikat mini (tidak termasuk charger N2O)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1deeb5a34b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1def3cc71c.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'VSP1159/WHIPPER-BLK', 'weight_grams' => 800, 'buy_price' => 470000, 'sell_price' => 650000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Whipped Cream Dispenser 500 ml',
                'brand' => 'Vesper',
                'cat' => 'cream_soda',
                'description' => "Vesper Whipped Cream Dispenser 500 ml berbahan Stainless Steel 304 Food Grade untuk membuat whipped cream dengan mudah dan cepat.\n\nSpesifikasi:\n- Material Body: Stainless Steel 304 (Food Grade)\n- Dimensi: 8 x 26 cm | Berat: 700 gr\n- Isi Paket: Cream Dispenser, 3 kepala dekorasi, 1 sikat mini, manual instruksi",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1df3e4136a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1df44a08d6.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1df44a55ba.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '4232342-0', 'weight_grams' => 800, 'buy_price' => 215000, 'sell_price' => 320000, 'stock_qty' => 7],
                    ['label' => 'Silver', 'sku' => '4232342-1', 'weight_grams' => 800, 'buy_price' => 198333, 'sell_price' => 320000, 'stock_qty' => 0],
                    ['label' => 'Putih', 'sku' => '4232342-2', 'weight_grams' => 800, 'buy_price' => 190000, 'sell_price' => 320000, 'stock_qty' => 4],
                ],
            ],
            [
                'name' => 'Whipped Cream Dispenser 250 ml',
                'brand' => 'One Two Cups',
                'cat' => 'cream_soda',
                'description' => "Dispenser Whipped Cream kapasitas 250 ml dengan desain ergonomis, tuas mudah ditekan, serta sealing ring silikon anti bocor yang tahan tekanan tinggi gas N2O.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1df87658a6.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1df8b3386b.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT5VBK', 'weight_grams' => 800, 'buy_price' => 184285, 'sell_price' => 250000, 'stock_qty' => 6]],
            ],
            [
                'name' => 'Whipped Cream Dispenser 1LT',
                'brand' => 'No Brand',
                'cat' => 'cream_soda',
                'description' => "Whipped Cream Dispenser kapasitas besar 1000 ml (1 Liter) berbahan Stainless Steel dan Plastik untuk kebutuhan kafe maupun bakery.\n\nSpesifikasi:\n- Bahan: Stainless Steel & Plastik\n- Kapasitas: 1000 ml (1 Liter)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dfbeb604b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dfc327b4a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dfc790e9a.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BFGERER342', 'weight_grams' => 800, 'buy_price' => 340000, 'sell_price' => 450000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'Water Pump Dispenser With Stand',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Water Pump Dispenser lengkap dengan stand dudukan, selang silikon 120 cm, dan tutup galon.\n\nIsi Paket:\n- 1 x Stand Pompa\n- 1 x Selang Silikon 120 cm\n- 1 x Tutup Galon",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e1007b0ff.webp',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e13d77c41.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'MHGJYT65886767', 'weight_grams' => 300, 'buy_price' => 110000, 'sell_price' => 160000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'RDT Spray Coffee Beans',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Botol Spray Kopi Atomizer Mist RDT Technique 10 ml untuk mengurangi static pada biji kopi sebelum digiling.\n\nSpesifikasi:\n- Material: Body Luar ABS, Botol Kaca\n- Dimensi: 23 x 23 x 107 mm\n- Kapasitas: 10 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e18587e6e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e18b69ff9.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e18b85c1e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e196aa6d1.jpeg',
                ],
                'variants' => [
                    ['label' => 'Bulat', 'sku' => '7CHT9DBK', 'weight_grams' => 200, 'buy_price' => 10000, 'sell_price' => 15000, 'stock_qty' => 67],
                    ['label' => 'Kotak', 'sku' => '7RCS33GY', 'weight_grams' => 200, 'buy_price' => 10000, 'sell_price' => 15000, 'stock_qty' => 28],
                ],
            ],
            [
                'name' => 'RDT Electric Coffee Beans Spray OTC',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "RDT Electric Coffee Beans Spray One Two Cups dengan pengoperasian satu tombol untuk mengurangi static saat grinding.\n\nSpesifikasi:\n- Material: ABS Silicone | Berat: ±55 g\n- Kapasitas Tangki Air: ±20 ml\n- Daya: 2 W | Baterai: 150 mAh (USB Type-C, auto-off 5 menit)\n- Catatan: Gunakan air mineral atau air keran (jangan gunakan air murni/RO)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e2b047ae3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e2b772cb2.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e2b77e9e4.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWF9OC', 'weight_grams' => 200, 'buy_price' => 54000, 'sell_price' => 75000, 'stock_qty' => 37]],
            ],
            [
                'name' => 'Timemore B75 Testing Cup',
                'brand' => 'Timemore',
                'cat' => 'manual_brew',
                'description' => "Timemore B75 Tasting Cup original berbahan ABS warna hitam dengan kapasitas 50 ml.\n\nSpesifikasi:\n- Brand: Timemore Original\n- Material: ABS\n- Kapasitas: 50 ml | Warna: Hitam",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2114eafab3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e211517a693.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TMRB75TC', 'weight_grams' => 200, 'buy_price' => 38000, 'sell_price' => 60000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Tatakan Kompor Moka Pot',
                'brand' => 'No Brand',
                'cat' => 'aksesoris_espresso',
                'description' => "Moka Pot Stand Stovetop Rack / Tatakan Kompor Moka Pot berbahan baja kokoh, universal untuk berbagai ukuran tungku kompor gas.\n\nSpesifikasi:\n- Material: Steel\n- Diameter: ±13.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21637d6fb3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2163ca06ed.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BSWEWE454', 'weight_grams' => 200, 'buy_price' => 8764.9, 'sell_price' => 15000, 'stock_qty' => 33]],
            ],
            [
                'name' => 'Tatakan Kompor Gas Burner',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Dudukan / Tatakan Mini Gas Burner berbahan besi kokoh untuk menyangga moka pot atau syphon di atas kompor gas mini/spiritus.\n\nSpesifikasi:\n- Material: Besi Kokoh\n- Tinggi: 11.5 cm | Diameter Luar Dudukan: 13.5 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2168b72812.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '3445343', 'weight_grams' => 200, 'buy_price' => 70000, 'sell_price' => 120000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Tatakan Gelas Kayu',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Tatakan gelas (coaster) berbahan kayu mahoni pilihan dengan finishing halus untuk menjaga kebersihan meja dan mempercantik tampilan penyajian kopi di kafe maupun rumah.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e216d25006d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e216d63071b.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7645764', 'weight_grams' => 200, 'buy_price' => 5000, 'sell_price' => 8000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Tatakan Gelas Double Kayu 25 cm',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Tatakan Gelas Double Kayu / Bambu ukuran panjang (Long Oval) untuk menyajikan kopi beserta gelas air mineral atau camilan.\n\nSpesifikasi:\n- Material: Bambu\n- Dimensi Model Long Oval: Outer 24 x 8 x 0.9 cm, Inner 23 x 7 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2173f47080.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => '7CHXCTWD', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 18000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'Sendok Takar Stainless Wood Handle 15 ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Sendok Takar Biji Kopi Stainless Steel 304 dengan handle kayu kapasitas 15 ml.\n\nSpesifikasi:\n- Material: Kepala Stainless Steel 304, Handle Kayu\n- Diameter Kepala: 3.5 cm | Panjang Total: 16 cm | Kapasitas: 15 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25bd43aa24.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25bd925dbe.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25bd941327.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWGEBK', 'weight_grams' => 200, 'buy_price' => 42000, 'sell_price' => 55000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Sendok Takar Kopi Stainless OTC',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Sendok Takar Kopi One Two Cups berbahan Stainless Steel 304 kokoh untuk menakar biji atau bubuk kopi secara akurat.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Pilihan Ukuran: 20 ml & 30 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c6a8986a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c6fbc295.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c6fbfa8c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25c6fd44bc.jpg',
                ],
                'variants' => [
                    ['label' => '20 ml', 'sku' => '7CHTA9SV', 'weight_grams' => 200, 'buy_price' => 10588, 'sell_price' => 20000, 'stock_qty' => 0],
                    ['label' => '30 ml', 'sku' => '7RHKB0SV', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 63],
                ],
            ],
            [
                'name' => 'Sendok Kopi Stainless Jepit',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Sendok Takar Kopi Stainless Steel 430 dengan klip penjepit kemasan kopi di bagian gagangnya.\n\nSpesifikasi:\n- Material: Stainless Steel 430\n- Panjang: 17.5 cm | Diameter Kepala Sendok: 3.7 cm\n- Kapasitas: ±20 ml (±12 g)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25cc69a1f7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25ccbbdc8a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25ccbd4c1f.jpg',
                ],
                'variants' => [
                    ['label' => 'Silver', 'sku' => '7RHZ9JSV', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 24],
                    ['label' => 'Hitam', 'sku' => '7RHZ9JBK', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 7],
                    ['label' => 'Gold', 'sku' => '7RHZ9JGD', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 8],
                    ['label' => 'Rose Gold', 'sku' => '7RHZ9JRG', 'weight_grams' => 200, 'buy_price' => 17500, 'sell_price' => 20000, 'stock_qty' => 8],
                ],
            ],
            [
                'name' => 'Sendok Kopi Plastik',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Sendok Takar Kopi Plastik 2-in-1 dengan ujung datar yang juga dapat digunakan sebagai tamper ringan.\n\nSpesifikasi:\n- Material: PP\n- Panjang: 15 cm | Diameter Tamper: 5 cm | Diameter Sendok: 4.5 cm\n- Daya Tampung Sendok: 10 - 15 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25d0373a14.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25d07a6981.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHZ7CBK', 'weight_grams' => 200, 'buy_price' => 5000, 'sell_price' => 8000, 'stock_qty' => 69]],
            ],
            [
                'name' => 'Scoop Es Krim',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Scoop Es Krim berbahan Stainless Steel 430 dengan tuas pegas pelepas untuk mengambil es krim atau gelato dengan rapi.\n\nSpesifikasi:\n- Material: Stainless Steel 430\n- Panjang: 19 cm | Diameter Scoop: 5.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f1771eea.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f1c8707a.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'RHHT0GSV', 'weight_grams' => 200, 'buy_price' => 11578, 'sell_price' => 15000, 'stock_qty' => 14]],
            ],
            [
                'name' => 'Saringan Teh Kain Sedang',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Saringan kain ukuran sedang untuk menyaring Thai Tea, teh tarik, atau kopi tubruk dengan kain halus dan awet.\n\nSpesifikasi:\n- Diameter: 15 cm | Panjang Gagang: 15 cm | Panjang Kain: 27.5 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25ff91e315.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '4566756', 'weight_grams' => 200, 'buy_price' => 10000, 'sell_price' => 17000, 'stock_qty' => 8]],
            ],
            [
                'name' => 'Saringan Teh Kain Besar',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Saringan kain ukuran Jumbo (Saringan Aceh) untuk menyeduh teh tarik, Thai Tea, maupun kopi Aceh dalam kapasitas besar.\n\nSpesifikasi:\n- Diameter: 19 cm | Panjang Gagang: 17 cm | Panjang Kain: 25 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2601348363.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '4354353456', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Puck Screen Portafilter 58 MM',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Puck Screen Portafilter 58mm berbahan Stainless Steel 316 dengan ukuran lubang 150 micron untuk menjaga kestabilan tekanan air dan kebersihan group head.\n\nSpesifikasi:\n- Material: Stainless Steel 316\n- Ukuran Diameter: 58 mm | Ukuran Lubang: 150 micron\n- Pilihan Ketebalan: 1 mm, 1.7 mm, dan 2 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e266799c991.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26679d685d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26679d11e0.jpg',
                ],
                'variants' => [
                    ['label' => '1 mm', 'sku' => '7RHK4YSV-0', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 40000, 'stock_qty' => 13],
                    ['label' => '1.7 mm', 'sku' => '7RHK4YSV-1', 'weight_grams' => 200, 'buy_price' => 16000, 'sell_price' => 40000, 'stock_qty' => 23],
                    ['label' => '2 mm', 'sku' => '7RHK4YSV-2', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 40000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Puck Sreen Double Layer Portafilter 58 MM',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Puck Screen Double Layer Portafilter 58mm berbahan Stainless Steel 304 dengan kerapatan 150 micron dan ketebalan 1.5 mm.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Ketebalan: 1.5 mm | Ukuran Lubang: 150 Micron",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e266bfd6e95.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e266c4669e0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e266c46cd18.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKAWSV', 'weight_grams' => 200, 'buy_price' => 14212, 'sell_price' => 40000, 'stock_qty' => 20]],
            ],
            [
                'name' => 'Puck Screen Espresso 51 mm',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Puck Screen Espresso 51mm berbahan Stainless Steel 316 dengan lubang 150 micron untuk ekstraksi espresso lebih merata pada portafilter 51mm.\n\nSpesifikasi:\n- Material: Stainless Steel 316\n- Ukuran Diameter: 51 mm | Ukuran Lubang: 150 micron\n- Pilihan Ketebalan: 1 mm, 1.7 mm, dan 2 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26724578a7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2672487fff.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2672446cb1.jpg',
                ],
                'variants' => [
                    ['label' => '1 mm', 'sku' => '7RHK57SV-0', 'weight_grams' => 200, 'buy_price' => 8000, 'sell_price' => 40000, 'stock_qty' => 23],
                    ['label' => '1.7mm', 'sku' => '7RHK57SV-1', 'weight_grams' => 200, 'buy_price' => 8000, 'sell_price' => 40000, 'stock_qty' => 24],
                    ['label' => '2 mm', 'sku' => '7RHK57SV-2', 'weight_grams' => 200, 'buy_price' => 8000, 'sell_price' => 40000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Paper Filter Holder Plastik V60 Kayu',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Paper Filter Holder V60 bahan kayu dengan penutup (cover) agar kertas filter tetap bersih dan terlindung dari percikan air serta debu.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3048269216.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e304864b086.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3048995f9f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '4343545', 'weight_grams' => 500, 'buy_price' => 125714, 'sell_price' => 170000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Paper Filter Holder Plastik V60 Akrilic',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Wadah penyimpanan kertas filter kopi berbahan Plastik & Akrilik Food Grade untuk menyimpan paper filter tipe flat bottom (101/102) maupun V60 (01/02) dengan rapi.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e304d5a99ad.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e304db4684f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e304db7265a.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '2332532-0', 'weight_grams' => 500, 'buy_price' => 64230, 'sell_price' => 145000, 'stock_qty' => 13],
                    ['label' => 'Putih', 'sku' => '2332532-1', 'weight_grams' => 500, 'buy_price' => 95000, 'sell_price' => 145000, 'stock_qty' => 9],
                ],
            ],
            [
                'name' => 'One Two Cups Toples Stainless Biji Kopi Coffee Beans Vacuum Sealed Lid 1100 ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Toples Stainless Steel 304 penyimpan biji kopi dengan tutup vakum kedap udara kapasitas 1.100 ml untuk menjaga kesegaran biji kopi lebih lama.\n\nSpesifikasi:\n- Material: Wadah Stainless Steel 304, Tutup Plastik & Silikon\n- Ukuran 1.1 L: Diameter 14.2 cm, Tinggi 11.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30cadd8bee.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30cb1de062.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA9NBK', 'weight_grams' => 1000, 'buy_price' => 115000, 'sell_price' => 150000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'One Two Cups Toples Kaca Biji Kopi Coffee Beans Vacuum Sealed Lid 900ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Toples Kaca Borosilikat penyimpan biji kopi dengan tutup vakum kedap udara kapasitas 900 ml.\n\nSpesifikasi:\n- Material: Kaca Borosilikat (tebal 3 mm) & Tutup Plastik\n- Dimensi 900 ml: Diameter Tutup 10.2 cm, Diameter Alas 10.5 cm, Tinggi 14.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30ceb6bc95.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30cee7431f.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKBYBK', 'weight_grams' => 1000, 'buy_price' => 49000, 'sell_price' => 75000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'One Two Cups Toples Kaca Biji Kopi Coffee Beans Vacuum Sealed Lid 500ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Toples Kaca Borosilikat penyimpan biji kopi dengan tutup vakum kedap udara kapasitas 500 ml.\n\nSpesifikasi:\n- Material: Kaca Borosilikat (tebal 3 mm) & Tutup Plastik\n- Dimensi 500 ml: Diameter Tutup 10.2 cm, Diameter Alas 10.5 cm, Tinggi 10.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d1c99fa8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d2024872.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKBZBG', 'weight_grams' => 1000, 'buy_price' => 41759, 'sell_price' => 70000, 'stock_qty' => 20]],
            ],
            [
                'name' => 'One Two Cups Toples Kaca Biji Kopi Coffee Beans Vacuum Sealed Lid 1200ml',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Toples Kaca Borosilikat penyimpan biji kopi dengan tutup vakum kedap udara kapasitas 1200 ml.\n\nSpesifikasi:\n- Material: Kaca Borosilikat (tebal 3 mm) & Tutup Plastik\n- Dimensi 1.2 L: Diameter Tutup 10.2 cm, Diameter Alas 10.5 cm, Tinggi 18 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d4b8da8c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d4f37cdb.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKBXBG', 'weight_grams' => 1000, 'buy_price' => 53000, 'sell_price' => 80000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Mixer Mini Baloon',
                'brand' => 'No Brand',
                'cat' => 'frother',
                'description' => "Mixer Mini Balloon USB rechargeable dengan baterai 800 mAh untuk mengocok telur, susu, atau bahan minuman.\n\nSpesifikasi:\n- Daya: 23 W | Voltase: 5 V\n- Material: ABS & Stainless Steel\n- Dimensi: Lebar Dudukan 4.5 cm, Tinggi Hand Mixer 17 cm, Lebar Total 19 cm\n- Baterai: 800 mAh (USB, pengisian ±3 jam)",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3146d12ee1.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK3YWH', 'weight_grams' => 500, 'buy_price' => 53000, 'sell_price' => 75000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Milk Frother USB WHISK',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Milk Frother USB Whisk dengan 3 mode kecepatan (5800 - 12000 RPM) dan 2 kepala pengaduk Stainless Steel 304.\n\nSpesifikasi:\n- Material: ABS & Stainless Steel 304\n- Dimensi Bodi: 3 x 3 x 16.4 cm | Balloon Whisk: 15 cm | Milk Frother Whisk: 11 cm\n- Kecepatan: 3 Mode (5800 - 12000 RPM) | Suara: 30 dB\n- Daya: 4 W | Baterai: 850 mAh (Micro USB, pengisian ±3 jam)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31e6f8b702.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31e74702a2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31e7463a39.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31e7f08dd3.jpg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7RHAS6BK', 'weight_grams' => 300, 'buy_price' => 53000, 'sell_price' => 70000, 'stock_qty' => 23],
                    ['label' => 'Putih', 'sku' => '7RHAS6WH', 'weight_grams' => 300, 'buy_price' => 49000, 'sell_price' => 70000, 'stock_qty' => 25],
                ],
            ],
            [
                'name' => 'Milk Frother One Two Cup USB Charge - White',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Milk Frother One Two Cups USB Charge warna putih dengan 3 mode kecepatan dan pengisian daya USB Type-C.\n\nSpesifikasi:\n- Material: Body Plastik PP, Pengaduk Stainless Steel 304\n- Dimensi Hand Mixer: ±2.5 x 12.9 cm | Frother: 2.5 x 11 cm\n- Baterai: Lithium 14500 500 mAh (USB Type-C, kabel ±15 cm)\n- Daya: 3 W",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31eed841b6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31ef18a5bc.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '22HT01WH', 'weight_grams' => 300, 'buy_price' => 21000, 'sell_price' => 40000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Milk Frother MITA White',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Milk Frother MITA warna putih bertenaga baterai AA yang ringkas dan praktis untuk membuat buih susu di rumah.\n\nSpesifikasi:\n- Material: Plastik & Stainless Steel\n- Dimensi: Tinggi ±19.5 cm, Lebar ±3.3 cm, Tangkai ±9.2 cm\n- Baterai: 2 x Baterai AA (tidak termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31f28adb15.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31f31bb5a2.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHA5IWH', 'weight_grams' => 300, 'buy_price' => 14000, 'sell_price' => 30000, 'stock_qty' => 28]],
            ],
            [
                'name' => 'Milk Frother Electric Besar',
                'brand' => 'No Brand',
                'cat' => 'frother',
                'description' => "Milk Frother Elektrik Besar hemat listrik (15 Watt, langsung colok listrik tanpa baterai) untuk mengaduk powder, gula, kopi, dan membuat foam susu dengan cepat saat kedai ramai.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31f8b4e916.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31f916c6c6.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e31f918f017.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'FRTJRBSL-0', 'weight_grams' => 300, 'buy_price' => 115000, 'sell_price' => 190000, 'stock_qty' => 4],
                    ['label' => 'Putih', 'sku' => 'FRTJRBSL-1', 'weight_grams' => 700, 'buy_price' => 110000, 'sell_price' => 190000, 'stock_qty' => 12],
                ],
            ],
            [
                'name' => 'Milk Frother Baterai HMP30',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "Milk Frother Baterai HMP30 berbahan Plastik dan Stainless Steel untuk mengaduk minuman dan membuat foam susu praktis.\n\nSpesifikasi:\n- Material: Plastik & Stainless Steel\n- Dimensi: 5 x 2.5 x 21.8 cm\n- Baterai: 2 x AA 1.5 V (tidak termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e320d0b1546.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e320d56a239.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA1FBK', 'weight_grams' => 700, 'buy_price' => 11000, 'sell_price' => 25000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Matcha Set Kit Chawan Chasen 4 Pcs',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Matcha Set Kit Chawan Chasen 4 Pcs untuk meracik matcha tradisional dengan hasil busa lembut dan merata.\n\nSpesifikasi:\n- Material: Chawan & Chasen Stand (Keramik), Chasen & Chashaku (Bambu)\n- Chawan: ±14.5 x 12.5 x 7.2 cm (500 ml) | Chasen Stand: ±6 x 6 x 6.8 cm\n- Chasen: ±6.2 x 6.2 x 10.5 cm (74-78 helai bambu) | Chashaku: ±18 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e321bde3080.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e321c455e7d.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHW0KBL', 'weight_grams' => 500, 'buy_price' => 165000, 'sell_price' => 230000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Matcha Set Chasen Chakosi 4 Pcs',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Matcha Set Chasen Chakoshi 4 Pcs lengkap untuk menyaring dan mengaduk matcha tradisional.\n\nSpesifikasi:\n- Chasen (Bambu, 68 tangkai): Diameter 6 cm, Tinggi 10 cm\n- Chakoshi / Saringan (Stainless Steel): Diameter 7 cm, Tinggi 18 cm\n- Chasaku: 18 cm | Sendok Aduk: 16 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32223edf64.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e322296872e.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTYWBR', 'weight_grams' => 300, 'buy_price' => 70000, 'sell_price' => 120000, 'stock_qty' => 6]],
            ],
            [
                'name' => 'Mangkok Takar Biji Kopi Keramik',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Mangkok Takar / Dosing Tray Biji Kopi Keramik dengan kapasitas hingga 40 gr untuk menimbang biji kopi sebelum digiling.\n\nSpesifikasi:\n- Material: Keramik\n- Dimensi: 10 x 7.5 x 3.5 cm | Kapasitas: Hingga 40 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32b562caa0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32b5c70223.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32b5c77c44.png',
                ],
                'variants' => [
                    ['label' => 'Putih', 'sku' => '7RHKFAWH', 'weight_grams' => 300, 'buy_price' => 15000, 'sell_price' => 25000, 'stock_qty' => 28],
                    ['label' => 'Hitam', 'sku' => '7RHKFABK', 'weight_grams' => 300, 'buy_price' => 15000, 'sell_price' => 25000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Mangkok Takar Biji Kopi Kayu',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Mangkok Takar / Dosing Tray Biji Kopi berbahan kayu Walnut yang estetik dan praktis untuk menimbang biji kopi.\n\nSpesifikasi:\n- Material: Kayu Walnut\n- Dimensi: 10 x 8 x 3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32bb1cb949.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32bb5c411e.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW9RWD', 'weight_grams' => 300, 'buy_price' => 40594, 'sell_price' => 65000, 'stock_qty' => 42]],
            ],
            [
                'name' => 'Lap Microfiber Cantolan Besi',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Kain Lap Microfiber Barista dengan cantolan besi untuk membersihkan steam wand, portafilter, dan meja bar kopi.\n\nSpesifikasi:\n- Material: Polyester Microfiber\n- Dimensi: 30 x 30 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3404d4b94d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e34051f0cf6.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTIQBK', 'weight_grams' => 300, 'buy_price' => 14652, 'sell_price' => 20000, 'stock_qty' => 45]],
            ],
            [
                'name' => 'Kuas pembersih Grinder Kayu',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Kuas pembersih grinder kopi dengan gagang kayu ergonomis dan bulu nilon halus untuk menyapu sisa bubuk kopi.\n\nSpesifikasi:\n- Material: Kayu & Bulu Nilon\n- Panjang Total: 19 cm | Lebar Bulu Kuas: 3 cm | Panjang Bulu Kuas: 3.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e456b3df6d1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e456b79f387.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHZPUBR', 'weight_grams' => 300, 'buy_price' => 10000, 'sell_price' => 15000, 'stock_qty' => 18]],
            ],
            [
                'name' => 'Kuas Sikat Pembersih isi 5',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Paket 5 buah Kuas Sikat Pembersih dengan berbagai diameter untuk membersihkan area sempit pada grinder maupun mesin kopi.\n\nSpesifikasi:\n- Material: Plastik & Nilon\n- Panjang: ±21 - 23.5 cm\n- Diameter Sikat: 2.2 cm, 2.5 cm, 2.7 cm, 3 cm, 3.4 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45700b7b60.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => '7RRSCFBK', 'weight_grams' => 300, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 25]],
            ],
            [
                'name' => 'Kuas Sikat Pembersih Mesin Espresso Machine Clean Powder Brush GH5',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Kuas Sikat Pembersih Mesin Espresso (GH5) berbahan kayu Beech dan bulu kuda lembut untuk membersihkan meja bar dan area portafilter.\n\nSpesifikasi:\n- Material: Kayu Beech & Sikat Bulu Kuda\n- Tinggi Gagang Kayu: 5.2 cm | Tinggi Keseluruhan: 10 cm | Lebar: 16.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e457321d439.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45736ef0a6.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHW06BK', 'weight_grams' => 300, 'buy_price' => 55000, 'sell_price' => 100000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'High Speed Silent Blender',
                'brand' => 'No Brand',
                'cat' => 'blender',
                'description' => "High Speed Silent Blender heavy duty dengan penutup peredam suara (soundproof cover) untuk kebutuhan kafe & bar minuman.\n\nVarian Seri Referensi:\n- HL HS 607 / 607 Classic: Kapasitas 1.5 Liter (Heavy Duty & Silent)\n- HL HS 606 Classic: Kapasitas 2 Liter\n- HL HS 6001 Light: Kapasitas 1.5 Liter (380W, 220V 50-60Hz)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46843a9362.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46847f14ee.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '43543GRE', 'weight_grams' => 10000, 'buy_price' => 1300000, 'sell_price' => 1800000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'HOPING Mixer Electric Frother Putih',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "HOPING Mixer Electric Frother warna putih dengan 2 level kecepatan dan gelas stainless steel 450 ml.\n\nSpesifikasi:\n- Kekuatan Motor: 2300 RPM | Daya: 100 W | Voltase: 220-240 V, 50/60 Hz\n- Material: ABS Food Grade & Stainless Steel 304\n- Dimensi Mixer: 17 x 12.5 x 39 cm | Gelas: 8.2 x 14.4 cm (450 ml)\n- Panjang Pengaduk: 13 cm | Panjang Kabel: ±1 m (EU Plug)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46d6056037.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46d67923ab.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46d678d7e0.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHK1PWH', 'weight_grams' => 1000, 'buy_price' => 280000, 'sell_price' => 350000, 'stock_qty' => 5]],
            ],
            [
                'name' => 'HOPING Mixer Electric Frother Chrome',
                'brand' => 'One Two Cups',
                'cat' => 'frother',
                'description' => "HOPING Mixer Electric Frother warna Chrome dengan bodi kokoh dan gelas Stainless Steel.\n\nSpesifikasi:\n- Voltase: 230 V / 50 Hz | Daya: 100 W\n- Material: Gelas Stainless Steel, Bodi ABS, Mata Pengaduk ABS & Stainless Steel\n- Dimensi Mixer: ±17 x 12 x 38.5 cm | Gelas: 9 x 7 x 14.5 cm\n- Panjang Pengaduk: 12.5 cm | Panjang Kabel: ±1 m",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46d94d2788.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46d9866c9e.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXYRSV', 'weight_grams' => 1000, 'buy_price' => 316250, 'sell_price' => 430000, 'stock_qty' => 5]],
            ],
            [
                'name' => 'Flame Gun Gas Burner',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Flame Gun Gas Burner berbahan plastik dan kuningan berlapis krom dengan pemantik otomatis dan pengatur api.\n\nSpesifikasi:\n- Material: Plastik & Kuningan Berlapis Krom\n- Dimensi: 140 x 39 x 60 mm\n- Bahan Bakar: Gas Butane",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bb79c4244.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bb7de7243.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHASFBY', 'weight_grams' => 200, 'buy_price' => 28000, 'sell_price' => 35000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Dripper Assist',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Dripper Assist berbahan Tritan FDA untuk membantu membagi aliran air tuangan saat menyeduh pour-over V60 lebih merata.\n\nSpesifikasi:\n- Material: Tritan teregistrasi FDA\n- Dimensi: Diameter Luar 91 mm, Diameter Dalam 71 mm, Tengah 42 mm, Tinggi 28 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a7f15160e.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a7f47e29a.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHT0MGH', 'weight_grams' => 200, 'buy_price' => 107000, 'sell_price' => 150000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Digital Timer With Clock',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Digital Timer dengan fitur jam dan dudukan magnetik untuk membantu kontrol waktu seduh maupun dapur.\n\nSpesifikasi:\n- Material: ABS & Magnet\n- Dimensi: 7 x 2 x 6.4 cm\n- Baterai: 1 x AAA (sudah termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5abadf15e8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5abca4882c.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHK9LWH', 'weight_grams' => 200, 'buy_price' => 20000, 'sell_price' => 35000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Digital Timer Taffware',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Digital Timer Taffware berbahan plastik ABS dan magnet belakang dengan pengaturan waktu hingga 99 menit 59 detik.\n\nSpesifikasi:\n- Material: Plastik ABS & Magnet\n- Dimensi: 5.7 x 1.4 x 5.3 cm\n- Baterai: 1 x AAA (tidak termasuk)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac154c009.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac19612e2.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHA4EWH', 'weight_grams' => 200, 'buy_price' => 17000, 'sell_price' => 35000, 'stock_qty' => 21]],
            ],
            [
                'name' => 'Digital Timer Besar',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Digital Timer Layar Besar (LCD 6.2 x 3.8 cm) dengan fungsi countdown timer dan alarm masak.\n\nSpesifikasi:\n- Material: ABS\n- Dimensi Produk: 8 x 7 x 1.6 cm | LCD: 6.2 x 3.8 cm\n- Rentang Waktu: 0 - 99 Menit 59 Detik (akurasi 1 detik)\n- Baterai: 1 x LR44 / AG13 (sudah terpasang)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac4927126.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac4f8a884.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHASIWH', 'weight_grams' => 200, 'buy_price' => 37941, 'sell_price' => 40000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'Digital Timer Basic Mini',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Digital Timer Basic Mini ringkas untuk menghitung waktu seduh hingga 99 menit 59 detik.\n\nSpesifikasi:\n- Material: Plastik\n- Dimensi: 5.2 x 7 x 0.8 cm\n- Baterai: 1 x LR1130",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac8cc86b9.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac91d24d6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ac967d592.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHX1JBK', 'weight_grams' => 200, 'buy_price' => 12000, 'sell_price' => 25000, 'stock_qty' => 26]],
            ],
            [
                'name' => 'Cupping Spoon Rich Colour',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Cupping Spoon Barista berbahan 304 Stainless Steel dengan lapisan electroplating anti luntur yang kokoh dan elegan untuk sesi cupping kopi.\n\nSpesifikasi:\n- Material: 304 Stainless Steel (Food Grade)\n- Panjang: 15.5 cm | Lebar: 4.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b33064064.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b335bf1e8.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b335cc5f7.jpeg',
                ],
                'variants' => [
                    ['label' => 'Silver', 'sku' => '4354365675-0', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 0],
                    ['label' => 'Hitam', 'sku' => '4354365675-1', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 12],
                    ['label' => 'Gold', 'sku' => '4354365675-2', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 13],
                    ['label' => 'Rose Gold', 'sku' => '4354365675-3', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 0],
                    ['label' => 'Purple', 'sku' => '4354365675-4', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 0],
                    ['label' => 'Rainbow', 'sku' => '4354365675-5', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 0],
                    ['label' => 'Biru', 'sku' => '4354365675-6', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 50000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Cupping Spoon Brewista Artisan',
                'brand' => 'Brewista',
                'cat' => 'manual_brew',
                'description' => "Brewista Professional Coffee Cupping Spoon Titanium (SCAA Standard) dengan keseimbangan bobot ideal dan tahan gores untuk roaster serta cupper.\n\nFitur:\n- Titanium-coated Stainless Steel untuk ketahanan maksimal\n- Seimbang, ergonomis, dan tahan gores",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b37f37424.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3844bfd3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3843ccb3.jpeg',
                ],
                'variants' => [
                    ['label' => 'Titan Black', 'sku' => '3ED23-0', 'weight_grams' => 200, 'buy_price' => 110000, 'sell_price' => 170000, 'stock_qty' => 0],
                    ['label' => 'Titan Gold', 'sku' => '3ED23-1', 'weight_grams' => 200, 'buy_price' => 110000, 'sell_price' => 170000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Cupping Bowl',
                'brand' => 'Vesper',
                'cat' => 'manual_brew',
                'description' => "Cupping Bowl keramik kapasitas 200 ml lengkap dengan garis ukur 150 ml dan 200 ml untuk sesi cupping kopi.\n\nSpesifikasi:\n- Bahan: Keramik | Kapasitas: 200 ml (garis ukur 150 ml & 200 ml)\n- Berat Bersih: ±90 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3b757978.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3bc2cbb4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3bf0b8a4.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '8098708', 'weight_grams' => 200, 'buy_price' => 39000, 'sell_price' => 75000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'Cup Sealer Matrix',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Mesin Press Gelas Cup Sealer Matrix D1 untuk gelas ukuran 12 oz hingga 22 oz dengan bodi tebal dan kokoh.\n\nSpesifikasi:\n- Kompatibilitas Cup: 12, 14, 16, 18, 20, 22 oz (tinggi gelas maks 18 cm)\n- Daya: 300 Watt | Temperatur: 170 - 250 °C\n- Kapasitas: 300 - 500 gelas/jam | Berat: 11 kg",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3f53be67.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b3f933f38.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '25435', 'weight_grams' => 15000, 'buy_price' => 650000, 'sell_price' => 800000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Cup Sealer GETRA Putih',
                'brand' => 'Getra',
                'cat' => 'bar_lainnya',
                'description' => "Cup Sealer Getra ET-D8S warna putih dilengkapi counter angka press cup.\n\nSpesifikasi:\n- Dimensi Unit: 20.5 x 26.5 x 48 cm\n- Daya: 300 Watt | Tegangan: 220V / 50Hz | Berat Unit: 13.5 kg",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b462d37e5.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b466b0f42.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '234523523', 'weight_grams' => 15000, 'buy_price' => 877000, 'sell_price' => 1000000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Cup Sealer GETRA',
                'brand' => 'Getra',
                'cat' => 'bar_lainnya',
                'description' => "Getra SC-D8 Manual Cup Sealer untuk merekatkan tutup plastik pada gelas minuman secara rapat agar tidak tumpah.\n\nSpesifikasi:\n- Daya: 300 Watt | Kapasitas: 350 - 400 cup/jam\n- Suhu: 170 - 200 °C | Bonus: 1 Roll Plastik Film",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b49c7a7c4.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '567868764', 'weight_grams' => 15000, 'buy_price' => 800000, 'sell_price' => 900000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Cup Holder Plastik 4 Sekat Stand Lipat',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Rak Tempat Cup Dispenser 4 Slot Plastik Solid model lipat untuk cup panas maupun dingin (maksimal 16 oz), langsung pakai tanpa rakit dan tidak mudah pecah.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b4e235692.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b4e678709.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CHLD4', 'weight_grams' => 3000, 'buy_price' => 125000, 'sell_price' => 220000, 'stock_qty' => 33]],
            ],
            [
                'name' => 'Cup Holder Plastik 2 Sekat',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Bar Caddy Plastic Cup Holder 2 Sekat (HJ02) untuk tempat cup atau tisu agar meja bar lebih rapi.\n\nSpesifikasi:\n- Material: Plastik Solid (2 sekat)\n- Ukuran: 24.5 x 13.5 x 21.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b517043b4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b51b32613.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CHLD2', 'weight_grams' => 2000, 'buy_price' => 75000, 'sell_price' => 130000, 'stock_qty' => 26]],
            ],
            [
                'name' => 'Cup Holder Paper Cup Storage',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Box Multifungsi (HJ03) berbahan Plastik Food Grade untuk menyimpan paper cup, sedotan, dan tisu agar tertata rapi.\n\nSpesifikasi:\n- Material: Plastik Food Grade\n- Ukuran: 24 x 14 x 11 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b550b08e7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b553c00e3.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'PPCSTG', 'weight_grams' => 3000, 'buy_price' => 46000, 'sell_price' => 80000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Cup Holder Duduk 4 Slot',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Rak Cup / Paper Cup Organizer 4 Hole Flat (HJ05) berbahan Plastik Food Grade tebal untuk menyimpan hingga 200 cup ukuran sampai 22 oz.\n\nSpesifikasi:\n- Material: Plastik Food Grade\n- Ukuran: 49 x 14 x 28 cm | Kapasitas: 200 cup (hingga 22 oz)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b59131125.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b59486254.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'HLDR4D', 'weight_grams' => 3000, 'buy_price' => 150000, 'sell_price' => 250000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'Coffee Sifter',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Coffee Powder Sifter Sieve Shaker berbahan Stainless Steel yang dapat dicuci dan digunakan kembali untuk menyaring partikel halus (fines) pada bubuk kopi sehingga hasil seduhan lebih bersih dan konsisten.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5bb987fdd8.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5bb9cb48d9.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SFTR32', 'weight_grams' => 300, 'buy_price' => 56363, 'sell_price' => 120000, 'stock_qty' => 6]],
            ],
            [
                'name' => 'Chasen Bamboo 80 Prongs Pengaduk Powder',
                'brand' => 'One Two Cups',
                'cat' => 'manual_brew',
                'description' => "Chasen Bamboo Whisk 80 Prongs untuk mengaduk bubuk matcha secara tradisional hingga menghasilkan buih lembut.\n\nSpesifikasi:\n- Material: Bambu\n- Ukuran: 10.8 x 5.8 cm\n- Jumlah Prongs: 80 Prongs",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fbad0a348.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fbb04f471.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'VSP841MATCHABAMBOOWHISK', 'weight_grams' => 300, 'buy_price' => 60000, 'sell_price' => 85000, 'stock_qty' => 8]],
            ],
            [
                'name' => 'Brush Sikat Pembersih Portafilter',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'description' => "Brush Sikat Pembersih Portafilter 58mm berbahan kayu dan bulu nilon untuk membersihkan sisa bubuk kopi pada basket portafilter dengan cepat.\n\nSpesifikasi:\n- Material: Kayu & Nilon\n- Diameter: 58 mm | Tinggi: 102 mm\n- Kesesuaian: Portafilter 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dcaa7e7f2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dcb1b4882.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKLYBR', 'weight_grams' => 300, 'buy_price' => 34000, 'sell_price' => 55000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Brush Espresso Machine',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Brush Pembersih Group Head Mesin Espresso dengan sikat nilon dan sendok takar bubuk cleaner di ujung gagangnya.\n\nSpesifikasi:\n- Material: Sikat Nilon, Gagang Plastik\n- Panjang: 25.5 cm | Diameter Sendok: 3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dceae5469.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dcf099d65.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dcf0ac7a6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX3JXX', 'weight_grams' => 300, 'buy_price' => 14571, 'sell_price' => 25000, 'stock_qty' => 46]],
            ],
            [
                'name' => 'Blower Manual Grinder Ujung Besi',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Air Blower Manual ukuran 147 mm dengan ujung logam (metal mouth dual) yang dapat dilepas untuk meniup debu dan sisa bubuk kopi pada grinder di area yang sulit dijangkau.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e148f0fa0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e14f48e8e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e14f42a6f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '6940000000000', 'weight_grams' => 300, 'buy_price' => 19300, 'sell_price' => 35000, 'stock_qty' => 38]],
            ],
            [
                'name' => 'Blower Manual Grinder Set 3 in 1',
                'brand' => 'One Two Cups',
                'cat' => 'cleaner',
                'description' => "Set Pembersih Grinder Manual 3-in-1 berisi blower, pena sikat, dan kain microfiber.\n\nSpesifikasi:\n- Material: ABS, Karet, Kain Microfiber\n- Dimensi: Blower 14.4 cm, Pena Sikat 11.2 cm, Kain 14.5 x 14.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e18750986.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e18b2d786.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMCSCCXX', 'weight_grams' => 300, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 45]],
            ],
            [
                'name' => 'Blower Manual Grinder',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'description' => "Blower Manual praktis untuk meniup dan membersihkan sisa serbuk kopi di dalam grinder dan meja bar.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e1d8caac4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e1e0de8da.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BLWRMN', 'weight_grams' => 300, 'buy_price' => 5000, 'sell_price' => 10000, 'stock_qty' => 54]],
            ],
            [
                'name' => 'Blender Heavy Duty KeeOne',
                'brand' => 'No Brand',
                'cat' => 'blender',
                'description' => "Blender Heavy Duty KeeOne dengan 6 mata pisau dan jar food grade PCTG untuk membuat jus, milkshake, dan minuman blended.\n\nSpesifikasi:\n- Jumlah Bilah: 6 bilah\n- Daya: 450 W | Tegangan: 220 V\n- Ukuran: 28 x 35 x 20 cm | Bahan Jar: Food Grade PCTG",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e22a2fe70.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e2333882f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '43634323', 'weight_grams' => 8000, 'buy_price' => 285000, 'sell_price' => 370000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Barista Latte Art Pen 13 Cm',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Barista Latte Art Pen 13 cm berbahan Stainless Steel untuk menggambar dan membentuk detail pola latte art di permukaan foam susu.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e5047f010.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e508a69e6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e516258bf.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '3WHX01SV', 'weight_grams' => 200, 'buy_price' => 3000, 'sell_price' => 5000, 'stock_qty' => 5]],
            ],
            [
                'name' => 'Apron One Two Cups',
                'brand' => 'One Two Cups',
                'cat' => 'bar_lainnya',
                'description' => "Apron / Celemek Barista One Two Cups berbahan kanvas tebal dengan pengait metal dan kantong depan fungsional.\n\nSpesifikasi:\n- Material: Celemek Kanvas, Hook Metal\n- Panjang: ±75 cm | Lebar: ±66.5 cm | Panjang Tali: ±1.3 m\n- Kantong: ±16 x 19 cm & 9 x 14.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e6dab2a27.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e6e43e6c2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e6e44323d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e6e4a4c05.png',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7RHK7IBK', 'weight_grams' => 500, 'buy_price' => 41533, 'sell_price' => 65000, 'stock_qty' => 21],
                    ['label' => 'Dark Grey', 'sku' => '7RHK7IDG', 'weight_grams' => 500, 'buy_price' => 43000, 'sell_price' => 65000, 'stock_qty' => 10],
                    ['label' => 'Khaki', 'sku' => '7RHK7IKQ', 'weight_grams' => 500, 'buy_price' => 42000, 'sell_price' => 65000, 'stock_qty' => 10],
                    ['label' => 'Biru Navy', 'sku' => '7RHK7INB', 'weight_grams' => 500, 'buy_price' => 43000, 'sell_price' => 65000, 'stock_qty' => 10],
                    ['label' => 'Coklat', 'sku' => '7RHK7IDC', 'weight_grams' => 500, 'buy_price' => 43000, 'sell_price' => 65000, 'stock_qty' => 10],
                ],
            ],
            [
                'name' => 'Apron Canvas Strap Kulit Sintetis',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Apron Barista berbahan kain kanvas marsoto premium dengan tali kulit sintetis menyilang di belakang dan jahitan benang nilon yang kuat.\n\nSpesifikasi:\n- Bahan: Kain Kanvas Marsoto & Strap Kulit Sintetis\n- Ukuran: All Size (strap belakang menyilang)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e781efbdb.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e78775961.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e7878b6fe.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'APRN18-0', 'weight_grams' => 500, 'buy_price' => 115000, 'sell_price' => 160000, 'stock_qty' => 0],
                    ['label' => 'Abu', 'sku' => 'APRN18-1', 'weight_grams' => 500, 'buy_price' => 115000, 'sell_price' => 160000, 'stock_qty' => 0],
                    ['label' => 'Biru', 'sku' => 'APRN18-2', 'weight_grams' => 500, 'buy_price' => 115000, 'sell_price' => 160000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Apron Barista Leather Strap',
                'brand' => 'No Brand',
                'cat' => 'bar_lainnya',
                'description' => "Apron Barista berbahan kanvas tebal anti air dengan strap kulit sintetis premium.\n\nSpesifikasi:\n- Bahan: Kanvas Tebal Anti Air & Strap Kulit Sintetis Premium\n- Dimensi: Lebar Atas 25 cm, Lebar Bawah 63 cm, Panjang 75 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e7fca74b1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e803ae56f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e803e9223.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'APRN17-0', 'weight_grams' => 500, 'buy_price' => 170000, 'sell_price' => 220000, 'stock_qty' => 4],
                    ['label' => 'Biru Navy', 'sku' => 'APRN17-1', 'weight_grams' => 500, 'buy_price' => 170000, 'sell_price' => 220000, 'stock_qty' => 0],
                    ['label' => 'Coklat', 'sku' => 'APRN17-2', 'weight_grams' => 500, 'buy_price' => 170000, 'sell_price' => 220000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Alat Cungkil Portafilter Basket Prying Removal Stainless OTC',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris_espresso',
                'description' => "Alat Cungkil Portafilter Basket (Prying Removal) berbahan Stainless Steel SUS304 untuk melepas filter basket dari portafilter dengan mudah tanpa merusak tepi basket.\n\nSpesifikasi:\n- Material: Stainless Steel SUS304\n- Dimensi: 2.5 x 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c1b7aad50.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c1bb157bf.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKF3SV', 'weight_grams' => 200, 'buy_price' => 12500, 'sell_price' => 20000, 'stock_qty' => 16]],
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
                    'warranty' => 'Tidak Ada',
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

            $product->categories()->sync($catMap[$item['cat']]);

            foreach ($item['variants'] as $v) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'sku' => $v['sku'],
                    ],
                    [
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
