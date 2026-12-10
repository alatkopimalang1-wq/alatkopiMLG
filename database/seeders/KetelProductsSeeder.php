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

class KetelProductsSeeder extends Seeder
{
    public function run(): void
    {
        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $ketel = Category::where('slug', 'ketel')->first()
            ?? Category::create(['name' => ['id' => 'Ketel', 'en' => 'Ketel'], 'slug' => 'ketel', 'parent_id' => $coffeeTools->id]);

        $categoryIds = [$coffeeTools->id, $ketel->id];

        $products = [
            [
                'name' => 'Gooseneck Kettle Vesper Electric Temperature Control 600 ML 1000 Watt',
                'brand' => 'Vesper',
                'description' => "Vesper Gooseneck Kettle Electric Temperature Control (VS-877) kapasitas 600 ml dengan kontrol suhu presisi 40 - 100 °C.\n\nSpesifikasi:\n- Brand: Vesper | Model: VS-877\n- Material: Stainless Steel SUS304, ABS, PP\n- Kapasitas: 600 ml | Daya: 1000 W (220-240V, 50/60Hz)\n- Rentang Suhu: 40 - 100 °C\n- Dimensi Kettle: Diameter Bawah 12.2 cm, Atas 9.5 cm, Tinggi 14.5 cm\n- Dimensi Base: 16.4 x 16.4 x 3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac78618d28f4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac7861d2bd19.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac7861d27ef6.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '322323', 'weight_grams' => 3000, 'buy_price' => 770000, 'sell_price' => 900000, 'stock_qty' => 8],
                    ['label' => 'Putih', 'sku' => '23234234', 'weight_grams' => 3000, 'buy_price' => 770000, 'sell_price' => 900000, 'stock_qty' => 4],
                ],
            ],
            [
                'name' => 'Teko Listrik Kopi Pemanas Air Leher Angsa Pour Over 1350W - PD-0600 - Black',
                'brand' => 'One Two Cups',
                'description' => "Teko Listrik Leher Angsa Pour Over 1350W (PD-0600) warna hitam dengan tutup dan gagang kayu serta pengaturan suhu 40 - 98 °C.\n\nSpesifikasi:\n- Kapasitas: 600 ml | Daya: 1100 - 1350 W (220-240V, 50/60Hz)\n- Material: Bodi Stainless Steel 304, Tutup & Gagang Kayu\n- Dimensi Teko: Alas 14 cm, Mulut 7 cm, Tinggi 12 cm (16 cm dengan tutup), Spout 15 cm\n- Base Pemanas: 19 x 3.3 x 23 cm | Kabel: ±83 cm | Suhu: 40 - 98 °C",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a5cf37a1b74a.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a5cf3800b8bb.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHWFVBK', 'weight_grams' => 2000, 'buy_price' => 900000, 'sell_price' => 1200000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Brewista Electric Kettle 1000 cc Wood Panel- SILVER',
                'brand' => 'Brewista',
                'description' => "Brewista Gooseneck Pro Kettle 3rd Gen (1000 ml) Wood Panel Silver dengan daya 1500W untuk pemanasan cepat, fitur Keep Warm, dan Auto Shutdown.\n\nSpesifikasi:\n- Daya: 1500 W | Tegangan: 220V ~ 50Hz | Kapasitas: 1000 ml (Food Grade)\n- Fitur: Satuan suhu °C/°F, Keep Warm, Auto Shutdown (idle 1 jam), Colokan Kaki 3",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a21449215a2a.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'BRWSL1000cc', 'weight_grams' => 3000, 'buy_price' => 1700000, 'sell_price' => 2200000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'One Two Cups Teko Kopi Leher Angsa Gooseneck Pour Over Kettle 500ml - TC-51 - Black',
                'brand' => 'One Two Cups',
                'description' => "One Two Cups Gooseneck Pour Over Kettle 500ml (TC-51) warna hitam dilengkapi termometer tutup 0 - 100 °C dan gagang kayu.\n\nSpesifikasi:\n- Material: Stainless Steel & Kayu | Kapasitas: 500 ml\n- Dimensi: Mulut 7.5 cm, Alas 9.2 cm, Tinggi Total 13.7 cm, Lebar Total 22.5 cm\n- Termometer: 0 - 100 °C",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fc08b69b638.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fc08bca972e.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKZRBK', 'weight_grams' => 2000, 'buy_price' => 210000, 'sell_price' => 300000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Brewista Electric Kettle 700 cc Wood Panel - WHITE',
                'brand' => 'Brewista',
                'description' => "Brewista Gooseneck Pro Kettle 3rd Gen (Wood Panel White) dengan daya 1500W, fitur Keep Warm, dan Auto Shutdown.\n\nSpesifikasi:\n- Daya: 1500 W | Tegangan: 220V ~ 50Hz | Kapasitas: 600-700 ml (Food Grade)\n- Fitur: Satuan suhu °C/°F, Keep Warm, Auto Shutdown (idle 1 jam), Colokan Kaki 3",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc2c441b5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc3650d55.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BRWWP212', 'weight_grams' => 3000, 'buy_price' => 1830000, 'sell_price' => 2200000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'Gooseneck kettle Timemore Electric 600 ml Putih',
                'brand' => 'Timemore',
                'description' => "Timemore Fish Smart Electric Pour-Over Kettle 600 ml warna Putih dengan panel touch + slider, dual display, dan kontrol suhu per 1 °C.\n\nSpesifikasi:\n- Kapasitas: 600 ml (ideal 400 - 560 ml)\n- Material: Stainless Steel 304 Food Grade\n- Daya: 1000 W (220V AC) | Rentang Suhu: 40 - 100 °C\n- Fitur: Mode HOLD/Keep Warm, Boil-dry Protection, Spout 90° vertikal",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e472c443912.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e472c8c8ac3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e472c8ed753.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TIMEKETW', 'weight_grams' => 2000, 'buy_price' => 1060000, 'sell_price' => 1450000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'Gooseneck kettle Timemore Electric 600 ml Hitam',
                'brand' => 'Timemore',
                'description' => "Timemore Fish Smart Electric Pour-Over Kettle 600 ml warna Hitam dengan kontrol suhu digital akurat.\n\nSpesifikasi:\n- Seri: Fish Smart Electric Pour-Over Kettle | Kapasitas: 600 ml\n- Daya: 1000 W (220V) | Rentang Suhu: 40 - 100 °C\n- Material: 304 Stainless Steel & ABS",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e472ff18e07.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e47302b8e5c.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TIMEKETB', 'weight_grams' => 2000, 'buy_price' => 1150000, 'sell_price' => 1400000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Gooseneck Wood Handle Kettle 600ml',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Wood Handle Kettle 600 ml berbahan Stainless Steel 304 dengan handle dan knop tutup kayu.\n\nSpesifikasi:\n- Material: Bodi Stainless Steel 304, Handle & Kepala Tutup Kayu\n- Dimensi 600 ml: Mulut 8 cm, Alas 8.8 cm, Tinggi Total 14 cm, Lebar Total 26 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e47346b8225.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4734c97542.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e47350bd1c1.jpg',
                ],
                'variants' => [
                    ['label' => 'Silver', 'sku' => 'RHHT03BK-0', 'weight_grams' => 1000, 'buy_price' => 125000, 'sell_price' => 230000, 'stock_qty' => 11],
                    ['label' => 'Hitam', 'sku' => 'RHHT03BK-1', 'weight_grams' => 1000, 'buy_price' => 161041, 'sell_price' => 250000, 'stock_qty' => 10],
                    ['label' => 'Putih', 'sku' => 'RHHT03BK-2', 'weight_grams' => 1000, 'buy_price' => 172500, 'sell_price' => 250000, 'stock_qty' => 10],
                ],
            ],
            [
                'name' => 'Gooseneck Kettle Stainless 1 Lt Plus Thermo Silver',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Stainless Silver kapasitas 900-1000 ml lengkap dengan termometer analog di tutupnya.\n\nSpesifikasi:\n- Kapasitas Isi: 900 ml | Material: Stainless Steel 304 & Plastik\n- Dimensi: Panjang Total 30.5 cm, Diameter 14.3 cm, Tinggi 13.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a7f136046.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a7f6dec09.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX80SV', 'weight_grams' => 1000, 'buy_price' => 123000, 'sell_price' => 230000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gooseneck Kettle Pour Over Drip Kettle 350ml - AGB',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Pour Over Drip Kettle kapasitas 350 ml (AGB) dengan gagang dan penutup kayu.\n\nSpesifikasi:\n- Material: Stainless Steel 304 & Kayu | Kapasitas: 350 ml\n- Dimensi: Diameter Alas 8 cm, Tutup 7.5 cm, Tinggi 12 cm, Corong 0.6 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a831c6a0c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a83c8b6c6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a83c8e2eb.jpg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7CHKG1BK', 'weight_grams' => 1000, 'buy_price' => 105000, 'sell_price' => 180000, 'stock_qty' => 6],
                    ['label' => 'Putih', 'sku' => '7CHKG1WH', 'weight_grams' => 1000, 'buy_price' => 105000, 'sell_price' => 180000, 'stock_qty' => 8],
                ],
            ],
            [
                'name' => 'Gooseneck Kettle Olive 540 ml',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Olive berbahan Stainless Steel 201 kapasitas ±500-540 ml.\n\nSpesifikasi:\n- Material: Stainless Steel 201 | Kapasitas: 500 - 540 ml\n- Dimensi: Diameter Atas 7 cm, Bawah 7.5 cm, Tinggi Total 12.5 cm, Spout 6.7 x 8.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a8a83bd0f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a8b02f8f4.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHX0LSV', 'weight_grams' => 1000, 'buy_price' => 52000, 'sell_price' => 80000, 'stock_qty' => 23]],
            ],
            [
                'name' => 'Gooseneck Kettle KBX Pro 1 Liter',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Elektrik KBX Pro kapasitas 1 Liter dengan Rapid Boil 3-5 menit, Mode Memory 30 menit, dan Mode Hold 1-24 jam.\n\nSpesifikasi:\n- Kapasitas: 1 L | Daya: 1200 W (220-240V, 50/60Hz) | Plug: EU\n- Material: Stainless Steel 304 & Base ABS\n- Pengaturan Suhu: 40 - 100 °C / 104 - 212 °F (akurasi 1°)\n- Dimensi: Teko 14 x 19 cm (Panjang Total ±26 cm), Base 19.5 x 15.5 x 3 cm, Kabel 75 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a8fd8a9a7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a90526c4c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a9052ae8a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a905233f1.jpg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7CHK60BK', 'weight_grams' => 2000, 'buy_price' => 570000, 'sell_price' => 650000, 'stock_qty' => 7],
                    ['label' => 'Putih', 'sku' => '7CHK60WH', 'weight_grams' => 2000, 'buy_price' => 523333, 'sell_price' => 650000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Fellow - Stagg EKG Pro Electric Pour Over Kettle (Matte Black)',
                'brand' => 'Fellow',
                'description' => "Fellow Stagg EKG Pro Electric Pour-Over Kettle kapasitas 900 ml berbahan 304 Stainless Steel dengan kontrol suhu presisi (Designed in San Francisco).\n\nSpesifikasi:\n- Brand: Fellow | Kapasitas: 900 ml | Berat: 1.250 gr\n- Daya: 1200 W (220V ~ 50/60Hz) | Rentang Suhu: 40 - 100 °C (104 - 212 °F)\n- Material: 304 Stainless Steel & Plastic Base | Ukuran: 28.2 x 17.2 x 19.6 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a97937c26.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a97d5625d.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'FLWSTAG', 'weight_grams' => 3000, 'buy_price' => 3000000, 'sell_price' => 3550000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Gooseneck Kettle Electric KT90 Pro',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Electric KT90 Pro kapasitas 900 ml dengan layar digital dan pengaturan suhu 40 - 100 °C.\n\nSpesifikasi:\n- Kapasitas: 900 ml | Daya: 1200 W (220-240V, 50/60Hz) | Plug: EU\n- Material: Stainless Steel & Base PP\n- Dimensi: Teko 14 x 9.5 x 19 cm (±27.5 cm total), Base 20.5 x 16.5 x 3 cm, Kabel ±90 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a9c815881.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a9f49b628.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4a9f4b504f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTY0BK', 'weight_grams' => 3000, 'buy_price' => 540000, 'sell_price' => 700000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gooseneck Kettle ASHATA Kettle Elektrik 1200 W GY',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Elektrik ASHATA 1200 W kapasitas 800 ml hingga suhu 100 °C.\n\nSpesifikasi:\n- Kapasitas: ±800 ml | Daya: 1000 - 1200 W (AC 220-240V, 50-60Hz)\n- Material: Stainless Steel & Gagang Plastik\n- Dimensi: Tinggi Teko 19 cm, Bawah 14 cm, Atas 8 cm, Base 23 x 19 x 5 cm, Kabel ±1 m",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aa328bff1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aa385c27c.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXXGBK', 'weight_grams' => 3000, 'buy_price' => 614000, 'sell_price' => 700000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gooseneck Kettle 600 ml Teflon',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 600 ml lapisan Teflon berbahan Stainless Steel 304 untuk penyeduhan pour-over V60 yang presisi.\n\nSpesifikasi:\n- Kapasitas: 600 ml | Material: Stainless Steel 304\n- Dimensi: Tinggi Total 132 mm (Tanpa Tutup 111 mm), Alas 90 mm, Mulut 80 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aa6633d50.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aa6a948fe.jpg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7RHX82BK', 'weight_grams' => 1000, 'buy_price' => 106714, 'sell_price' => 180000, 'stock_qty' => 13],
                    ['label' => 'Putih', 'sku' => '7RHX82WH', 'weight_grams' => 1000, 'buy_price' => 110400, 'sell_price' => 180000, 'stock_qty' => 14],
                ],
            ],
            [
                'name' => 'Gooseneck Kettle 350 ml Teflon',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 350 ml lapisan Teflon berbahan Stainless Steel 304 yang ringkas untuk single cup pour-over.\n\nSpesifikasi:\n- Kapasitas: 350 ml | Material: Stainless Steel 304\n- Dimensi: Mulut 70 mm, Alas 76 mm, Tinggi Tanpa Tutup 90 mm (120 mm dengan tutup)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aa9b94828.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aaa28ed74.jpg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '7RHXCKBK', 'weight_grams' => 1000, 'buy_price' => 79000, 'sell_price' => 160000, 'stock_qty' => 11],
                    ['label' => 'Putih', 'sku' => '7RHXCKWH', 'weight_grams' => 1000, 'buy_price' => 79000, 'sell_price' => 160000, 'stock_qty' => 15],
                ],
            ],
            [
                'name' => 'Gooseneck Kettle 1200 ml with Thermometer Hitam',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 1200 ml warna Hitam berbahan Stainless Steel 304 lengkap dengan termometer.\n\nSpesifikasi:\n- Material: Stainless Steel 304 | Kapasitas Nyata: 1.2 L (1159 ml)\n- Dimensi: Mulut 8 cm, Alas 14.3 cm, Tinggi 15.5 cm, Lebar Total 28 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aad5e3bad.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aada73b4a.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX8LBK', 'weight_grams' => 2000, 'buy_price' => 222826, 'sell_price' => 270000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'Gooseneck Kettle 1200 ml With Thermometer Silver',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 1200 ml warna Silver dilengkapi termometer analog hingga 100 °C.\n\nSpesifikasi:\n- Material: Stainless Steel 201 & Gagang Resin | Kapasitas: 1.2 L\n- Dimensi: Mulut 7.8 cm, Alas 14.2 cm, Tinggi Total 16 cm, Spout 13.9 cm, Lebar Total 28 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab1164ba7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab1631c73.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'RHHT08SV', 'weight_grams' => 2000, 'buy_price' => 160906, 'sell_price' => 250000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'Gooseneck Kettle 600 ml Stainless',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 600 ml berbahan Stainless Steel 304 untuk seduhan pour-over harian.\n\nSpesifikasi:\n- Material: Stainless Steel 304 | Kapasitas: 600 ml\n- Dimensi: Alas 9 cm, Mulut 8 cm, Tinggi Total 14 cm, Spout 9 cm, Lebar Total 21 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab4550e1d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab4de1c6b.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXCMSV', 'weight_grams' => 1000, 'buy_price' => 85416, 'sell_price' => 150000, 'stock_qty' => 11]],
            ],
            [
                'name' => 'Gooseneck Kettle 350 ml Stainless',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 350 ml berbahan Stainless Steel 304 yang ringan dan mudah dikontrol.\n\nSpesifikasi:\n- Material: Stainless Steel 304 | Kapasitas: 350 ml\n- Dimensi: Alas 8 cm, Mulut 8 cm, Tinggi Total 11.5 cm, Spout 9 cm, Lebar Total 18 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab7fca8df.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ab8665b2b.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXCKSV', 'weight_grams' => 1000, 'buy_price' => 78000, 'sell_price' => 120000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Gooseneck Kettle Stainless 650 ml',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Stainless 650 ml berbahan Stainless Steel 18/8.\n\nSpesifikasi:\n- Material: Stainless Steel 18/8 | Kapasitas: 650 ml\n- Dimensi: Tinggi Teko 12.5 cm (16.5 cm dengan tutup), Alas 9.5 cm, Atas 8 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4abc583f50.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4abc8c1b47.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXAPSV', 'weight_grams' => 1000, 'buy_price' => 106666, 'sell_price' => 180000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Gooseneck Kettle Black 650 ml',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Black 650 ml berbahan Stainless Steel 18/8.\n\nSpesifikasi:\n- Material: Stainless Steel 18/8 | Kapasitas: 650 ml\n- Dimensi: Tinggi Teko 12.5 cm (16.5 cm dengan tutup), Alas 9.5 cm, Atas 8 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4abf60e5bd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4abf9cac1b.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXAPBK', 'weight_grams' => 1000, 'buy_price' => 115000, 'sell_price' => 200000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Gooseneck kettle Leher Angsa Elektrik KBX Digital 800 ml',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Elektrik KBX Digital kapasitas 800-900 ml dengan pengatur suhu hingga 100 °C.\n\nSpesifikasi:\n- Kapasitas: 800 - 900 ml | Daya: 1000 - 1300 W (220-240V, 50/60Hz) | Plug: EU\n- Material: Stainless Steel & Plastik ABS\n- Dimensi: Teko 13 x 9 x 18.5 cm, Base 15.5 x 19 x 3.2 cm, Kabel 70 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ac2acf5de.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ac2fbf5a2.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHXBJBK', 'weight_grams' => 2000, 'buy_price' => 450000, 'sell_price' => 600000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gooseneck Kettle Stainless 1 lt Silver',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle Stainless 1 Liter warna Silver berbahan Stainless Steel 201 dengan gagang resin.\n\nSpesifikasi:\n- Material: Stainless Steel 201 & Gagang Resin | Kapasitas: 1 Liter\n- Dimensi: Lebar Total 30 cm, Alas 14 cm, Tinggi Total 14 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ac616d5b0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ac65ce19b.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHXDDSV', 'weight_grams' => 1000, 'buy_price' => 110000, 'sell_price' => 200000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gooseneck Kettle 1 LT+ Themometer Hitam',
                'brand' => 'One Two Cups',
                'description' => "Gooseneck Kettle 1 Liter warna Hitam lengkap dengan termometer untuk memantau suhu air seduhan.\n\nSpesifikasi:\n- Material: Stainless Steel 201 | Kapasitas: 1 L\n- Dimensi: Lebar Total ±28 cm, Tinggi Total ±14.3 cm, Alas ±13.9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ac9f7f5b0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4aca308a85.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'RHHX03BK', 'weight_grams' => 1000, 'buy_price' => 125000, 'sell_price' => 220000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Brewista Electric Kettle 700 cc X Yearn Tour Series',
                'brand' => 'Brewista',
                'description' => "Brewista X Yearn Tour Electric Gooseneck Coffee Kettle 3rd Gen Pro Artisan kapasitas 600-700 ml, ideal untuk seduhan pour-over V60.\n\nSpesifikasi:\n- Model: 3rd Gen Pro Artisan (X Yearn Tour Series)\n- Kapasitas: 0.6 - 0.7 L",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dface817a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dfb6c5503.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dfb709e36.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dfb6ed510.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '65467546-0', 'weight_grams' => 3000, 'buy_price' => 2000000, 'sell_price' => 2600000, 'stock_qty' => 1],
                    ['label' => 'Putih', 'sku' => '65467546-1', 'weight_grams' => 3000, 'buy_price' => 2350000, 'sell_price' => 2600000, 'stock_qty' => 0],
                    ['label' => 'Biru', 'sku' => '65467546-2', 'weight_grams' => 3000, 'buy_price' => 2000000, 'sell_price' => 2600000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Brewista Electric Kettle 700 cc Wood Panel- SILVER',
                'brand' => 'Brewista',
                'description' => "Brewista Gooseneck Pro Kettle 3rd Gen Wood Panel Silver dengan daya 1500W, fitur Keep Warm, dan Auto Shutdown.\n\nSpesifikasi:\n- Daya: 1500 W | Tegangan: 220V ~ 50Hz | Kapasitas: 600-700 ml (Food Grade)\n- Fitur: Satuan suhu °C/°F, Keep Warm, Auto Shutdown (idle 1 jam), Colokan Kaki 3",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc67686e0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc6bb8028.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BRWSL', 'weight_grams' => 3000, 'buy_price' => 1566500, 'sell_price' => 2100000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Brewista Electric Kettle 700 cc Wood Panel -BLACK',
                'brand' => 'Brewista',
                'description' => "Brewista Gooseneck Pro Kettle 3rd Gen Wood Panel Black dengan daya 1500W, fitur Keep Warm, dan Auto Shutdown.\n\nSpesifikasi:\n- Daya: 1500 W | Tegangan: 220V ~ 50Hz | Kapasitas: 600-700 ml (Food Grade)\n- Fitur: Satuan suhu °C/°F, Keep Warm, Auto Shutdown (idle 1 jam), Colokan Kaki 3",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc882d4a4.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dc8c224db.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BRWWP', 'weight_grams' => 3000, 'buy_price' => 1825000, 'sell_price' => 2200000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Brewista Electric Kettle 700 cc Full Black/White',
                'brand' => 'Brewista',
                'description' => "Brewista Electric Gooseneck Kettle 600-700 ml Full Black/White dengan handle ergonomis, panel LCD kontrol suhu elektronik, Flash Boil, dan Keep Warm.\n\nSpesifikasi:\n- Kapasitas: 600 - 700 ml | Daya: 1000 W (220V / 50Hz)\n- Fitur: Electronic Temperature Control LCD Panel, Flash Boil, Keep Warm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e02b391ef.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e03543e23.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e0355c13a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e03545eed.jpeg',
                ],
                'variants' => [
                    ['label' => 'Full Black', 'sku' => 'BRWFD-0', 'weight_grams' => 3000, 'buy_price' => 1733333, 'sell_price' => 2200000, 'stock_qty' => 2],
                    ['label' => 'Full White', 'sku' => 'BRWFD-1', 'weight_grams' => 3000, 'buy_price' => 1760000, 'sell_price' => 2200000, 'stock_qty' => 1],
                ],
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
                    'warranty' => '1 Minggu',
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
