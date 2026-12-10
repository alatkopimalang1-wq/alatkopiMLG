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

class SparepartReplacementProductsSeeder extends Seeder
{
    public function run(): void
    {
        $otherEquipments = Category::where('slug', 'other-equipments')->first()
            ?? Category::create([
                'name' => ['id' => 'Other Equipments', 'en' => 'Other Equipments'],
                'slug' => 'other-equipments',
                'parent_id' => null,
            ]);

        $sparepart = Category::where('slug', 'sparepart-replacement')->first()
            ?? Category::create([
                'name' => ['id' => 'Sparepart / Replacement', 'en' => 'Sparepart / Replacement'],
                'slug' => 'sparepart-replacement',
                'parent_id' => $otherEquipments->id,
            ]);

        $toolkitEspresso = Category::where('slug', 'toolkit-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Toolkit Espresso', 'en' => 'Toolkit Espresso'],
                'slug' => 'toolkit-espresso',
                'parent_id' => null,
            ]);

        $aksesorisEspresso = Category::where('slug', 'aksesoris-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Aksesoris Espresso', 'en' => 'Aksesoris Espresso'],
                'slug' => 'aksesoris-espresso',
                'parent_id' => $toolkitEspresso->id,
            ]);

        $catSparepart = [$otherEquipments->id, $sparepart->id];
        $catAksesoris = [$toolkitEspresso->id, $aksesorisEspresso->id];

        $products = [
            [
                'name' => 'Molinio Mata Pisau Penggiling Biji Kopi Titanium Coated Flat Burr 64mm 2 pcs',
                'brand' => 'One Two Cups',
                'cat' => 'sparepart',
                'description' => "Mata pisau penggiling biji kopi Molinio Flat Burr 64mm (2 pcs) dengan lapisan Titanium untuk ketahanan aus dan konsistensi gilingan tinggi.\n\nSpesifikasi:\n- Material: Stainless Steel 420, Titanium Coated\n- Jenis Mata Grinder: Flat Burr\n- Diameter Bodi: 64 mm | Lubang Tengah: 38 mm\n- Diameter Lubang Baut: 5.7 mm | Jarak Antar Lubang Baut: 43 mm\n- Ketebalan: 8.5 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6af312413b17f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6af312436db62.png',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHL4SBZ', 'weight_grams' => 300, 'buy_price' => 340000, 'sell_price' => 650000, 'stock_qty' => 2],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder LD Series N500 60mm Stainless Steel',
                'brand' => 'One Two Cups',
                'cat' => 'sparepart',
                'description' => "Sparepart mata pisau (burr) pengganti untuk Coffee Grinder LD Series / N500 ukuran 60mm berbahan Stainless Steel yang tajam dan presisi.\n\nSpesifikasi:\n- Kompatibilitas: Grinder LD Series / N500\n- Diameter: 60 mm\n- Material: Stainless Steel",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7bf9915a476.jpg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'BYERE', 'weight_grams' => 300, 'buy_price' => 255000, 'sell_price' => 500000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder 600N 60mm Stainless Steel 420',
                'brand' => 'One Two Cups',
                'cat' => 'sparepart',
                'description' => "Sparepart mata pisau burr grinder 60mm berbahan Stainless Steel 420 untuk penggiling kopi tipe 600N.\n\nSpesifikasi:\n- Material: Stainless Steel 420\n- Diameter Bodi: 60 mm | Lubang Tengah: 30 mm | Tebal Bodi: 7 mm\n- Jarak Antar Lubang Baut: 45 mm\n- Kecocokan Coffee Grinder: One Two Cups 600N",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a48126934.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a480ed3f6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a4814f1ff.png',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHWTHSV', 'weight_grams' => 300, 'buy_price' => 175000, 'sell_price' => 250000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Stik Besi Pengaduk Sonifer Milk Frother Spiral SF-8073',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Sparepart stik besi pengaduk spiral original untuk Sonifer Milk Frother SF-8073 dengan dudukan penghubung warna putih yang presisi dan awet.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a195676922da.webp',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a195678cd56b.webp',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'SWSFW', 'weight_grams' => 200, 'buy_price' => 52000, 'sell_price' => 80000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'KissHome Espresso Coffee Filter Basket Portafilter Double Layer 58mm - KH304',
                'brand' => 'No Brand',
                'cat' => 'aksesoris',
                'description' => "KissHome Espresso Coffee Filter Basket Portafilter Double Layer 58mm (KH304) berbahan 304 Stainless Steel.\n\nSpesifikasi:\n- Material: 304 Stainless Steel\n- Diameter Atas: 69.5 mm | Diameter Bawah: 59 mm | Diameter Dalam: 58 mm | Tinggi: 24 mm\n- Berat Bersih: 18 g\n- Kecocokan Portafilter: 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0c168675673.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0c168b2ff95.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0c168b69d6a.png',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHW0YSV', 'weight_grams' => 200, 'buy_price' => 83000, 'sell_price' => 130000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Flexible Hose / Selang Inlet Mesin Kopi 3/8" 2m Elbow',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Selang inlet fleksibel mesin kopi espresso ukuran 3/8\" panjang 2 meter dengan konektor elbow (buatan Italia), cocok untuk penggunaan universal.\n\nSpesifikasi:\n- Ukuran: 3/8\"\n- Panjang: 2 m\n- Jenis: Selang Inlet Elbow\n- Asal: Italia",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0560550b324.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0560596b3dd.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0560596dba3.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'FX2MELBOW', 'weight_grams' => 500, 'buy_price' => 270000, 'sell_price' => 370000, 'stock_qty' => 1],
                ],
            ],
            [
                'name' => 'Whipper Cream Sparepart 3 Item',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Set sparepart dispenser whipped cream (3 item nozzle) yang mudah dipasang, dilepas, dan dibersihkan untuk pemakaian praktis.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1de4d7ef5b.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '435345', 'weight_grams' => 200, 'buy_price' => 30000, 'sell_price' => 50000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Whipped Cream Dispenser Sparepart Atas 5 Item',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Paket sparepart atas Cream Whipper Dispenser berisi 5 item: 3 jenis kepala dekorasi (nozzle), charger housing, dan sikat pembersih. Dikemas dalam box higienis, cocok untuk Latina WhipCloud dan berbagai merek cream whipper lainnya.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1de8d0cb5b.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'SPRWC33', 'weight_grams' => 200, 'buy_price' => 37000, 'sell_price' => 70000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Ulka Pump crm 3601/3605',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Pompa ULKA Solenoid Valve Model E Type EP5 untuk mesin espresso FCM 3601 / 3605.\n\nSpesifikasi:\n- Model: ULKA Solenoid Valve Model E Type EP5 (EX5)\n- Tegangan: 230 V | Frekuensi: 50 Hz | Daya: 48 W\n- Output Thread: 1/8\" (drat 9.5 mm / 3/8\")",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e69e2f09d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e6a4ececf.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e6a531dbb.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '214124121', 'weight_grams' => 300, 'buy_price' => 270000, 'sell_price' => 370000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Three Way Connector Copper Ferratti Ferro',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Coffee Machine Sparepart — Three Way Connector berbahan tembaga (Copper) original.\n\nSpesifikasi:\n- Model Kompatibel: FCM-3601, 3603, 3605, 3005E, 3006\n- Nama Part: Three Way Connector\n- Material: Copper",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e212230aa43.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'HORECA-15601-4002', 'weight_grams' => 300, 'buy_price' => 86000, 'sell_price' => 130000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Steam Valve Ferratti Ferro 3200 D/DX',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Espresso Machine Sparepart — Steam Valve ASM berbahan tembaga (Copper) original untuk seri FCM-3200D dan FCM-3200DX.\n\nSpesifikasi:\n- Model Kompatibel: FCM-3200DX, FCM-3200D\n- Nama Part: Steam Valve ASM\n- Material: Copper\n- Berat Bersih: 90 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21d90d9982.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '432432', 'weight_grams' => 300, 'buy_price' => 374000, 'sell_price' => 500000, 'stock_qty' => 1],
                ],
            ],
            [
                'name' => 'Steam Connector Ferratti 3605/3601',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Sparepart — Steam Connector berbahan Copper original untuk mesin kopi FCM-3601 dan FCM-3605.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21de69473e.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'BFRGE433', 'weight_grams' => 300, 'buy_price' => 110000, 'sell_price' => 150000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Sparepart Rok GC Set',
                'brand' => 'Rok',
                'cat' => 'sparepart',
                'description' => "Paket Sparepart Rok Presso GC Set (versi 2020+, mendukung tekanan 13 bar++).\n\nKelengkapan:\n- Cylinder GC\n- Plunger GC\n- O-Ring untuk Rok GC\n- Filter Seal untuk Rok GC",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e24ef482bd4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e24ef946a1f.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '8787689899', 'weight_grams' => 300, 'buy_price' => 700000, 'sell_price' => 800000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Shower Screen Simonelli',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Shower Screen pengganti untuk mesin espresso Nuova Simonelli agar distribusi air seduhan tetap merata dan bersih.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2532f1dc7f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e253325e831.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'SHOWERSCREENSIMONELI', 'weight_grams' => 300, 'buy_price' => 70000, 'sell_price' => 100000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Shower Screen E61',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Shower Screen E61 kompatibel untuk berbagai mesin espresso group E61 seperti Faema, Rocket, Sanremo, Iberital, Expibar, Lelit, Orchestrale, dan lainnya.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2536a1de64.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2536dadb56.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'SHOWERSCREENE61', 'weight_grams' => 300, 'buy_price' => 70000, 'sell_price' => 100000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Selenoid 3 Way Mesin 3605/3601',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Coffee Machine Sparepart — Three Way Solenoid Valve original untuk mesin espresso tipe FCM-3601 dan FCM-3605.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25d3883007.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'HORECA-725-531', 'weight_grams' => 300, 'buy_price' => 252000, 'sell_price' => 320000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Selenoid 3 Way Ferratti Ferro 3200D Series',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Sparepart — Three Way Solenoid Valve untuk mesin espresso seri FCM-3200B, 3200D, 3101, 3201, 3200DX, FCM-3209, dan FCM-3109.\n\nSpesifikasi:\n- Berat: 150 gr\n- Panjang: 8 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25d87e9c5d.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'HORECA-12453-338', 'weight_grams' => 300, 'buy_price' => 39000, 'sell_price' => 450000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Selenoid 2 Way Mesin Espresso 3605/3601',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Sparepart Solenoid 2 Way Valve katup saluran air panas untuk mesin espresso seri 3605 (Gustino GS 675, FF3605, Gemilai CRM3605, Jen, Rockwood, dll).\n\nSpesifikasi:\n- Tipe: Solenoid 2 Way Valve\n- Material: Metal\n- Ukuran: ±5.5 x 3.5 x 2.5 cm\n- Berat Bersih: ±112 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25dc631419.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '34342323', 'weight_grams' => 300, 'buy_price' => 270000, 'sell_price' => 320000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Protect Valve Copper Ferratti Ferro 3601 3200',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Coffee Machine Sparepart — Protect Valve / Over Pressure Valve (OPV) berbahan tembaga (Copper) original untuk seri FCM-3601, 3605, 3200B, 3200D, dan 3200DX.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e267a4e7454.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '563452345', 'weight_grams' => 300, 'buy_price' => 460000, 'sell_price' => 550000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Portafilter Naked 51 mm Kuping 3',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris',
                'description' => "Portafilter Naked (Bottomless) 51mm Kuping 3 untuk mesin espresso DeLonghi seri EC680, EC685, EC785, hingga EC885. Tersedia dalam varian Handle Kayu dan Handle Plastik.\n\nSpesifikasi:\n- Material: Stainless Steel & Handle Kayu/Plastik\n- Diameter: 51 mm | Panjang: 21.5 cm\n- Dimensi Kuping Portafilter: Tebal 5 mm, Panjang 20 mm\n- Kompatibilitas: DeLonghi EC680, EC685, EC785, EC885",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e269511430d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e269571772d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2695742789.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e269574e2f4.jpg',
                ],
                'variants' => [
                    ['label' => 'Handle Kayu', 'sku' => '7RHXNESV', 'weight_grams' => 600, 'buy_price' => 135000, 'sell_price' => 250000, 'stock_qty' => 2],
                    ['label' => 'Handle Plastik', 'sku' => '7RHT2MBK', 'weight_grams' => 600, 'buy_price' => 165000, 'sell_price' => 250000, 'stock_qty' => 1],
                ],
            ],
            [
                'name' => 'Per Doser Lever Spring Grinder',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Doser lever spring (per manual doser / doser returning spring) pengganti untuk grinder Mazzer manual, Latina manual doser, Gino manual doser, dan SAB manual doser.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fd4eb5615.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'RTERTETW', 'weight_grams' => 300, 'buy_price' => 40000, 'sell_price' => 60000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'PCB Control Ferratti Ferro 3200 D',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Espresso Machine Sparepart — PCB Control Board (warna hijau) untuk mesin kopi seri FCM-3200D / FCM-3200DX.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30969393f0.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '2342134231', 'weight_grams' => 300, 'buy_price' => 525000, 'sell_price' => 650000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'PCB Control 3605',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "PCB Control Board pengganti untuk mesin espresso seri 3605, kompatibel dengan Jen 1688, Gustino GS 675, Gemilai CRM 3605, dan Ferratti Ferro FCM 3605.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e309957e5d8.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '325235235', 'weight_grams' => 300, 'buy_price' => 550000, 'sell_price' => 650000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'O Ring Rok Presso',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "O-Ring Silicone Food Grade original untuk ROK Presso (GC New Version ke atas).\n\nSpesifikasi:\n- Material: Silicone Food Grade\n- Diameter Lubang Ring: ±29 mm\n- Berat Bersih: ±4.2 gr\n- Isi Kemasan: 1 pcs",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30e71974cc.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'RINGROKPRESSO', 'weight_grams' => 300, 'buy_price' => 63000, 'sell_price' => 75000, 'stock_qty' => 16],
                ],
            ],
            [
                'name' => 'Adaptor Burr Ceramic / Klip Mata Grinder Manual Type RH200',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Adaptor Burr Ceramic / Klip mata grinder manual pengganti untuk coffee grinder One Two Cups RH200.\n\nSpesifikasi:\n- Material: Plastik\n- Diameter Atas: 24 mm | Diameter Batang: 10 mm | Panjang Total: 24 mm | Diameter Lubang: 6.5 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45d3342689.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aef006162184.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aef006167bda.jpg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHWE1TP', 'weight_grams' => 300, 'buy_price' => 10500, 'sell_price' => 16000, 'stock_qty' => 12],
                ],
            ],
            [
                'name' => 'Hopper Grinder N900 /Maquinos/ Mazzer',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Hopper Coffee Grinder tipe 900N / N900 original, kompatibel untuk grinder Mazzer, Latina X64-OD, Maquinos, dan Feima 900N.\n\nSpesifikasi:\n- Diameter Soket: 58 - 60 mm\n- Kapasitas Volume: 1.5 Liter\n- Diameter Atas: ±25 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e466e84bd1e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e466ebe5d2d.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '34543534JHY', 'weight_grams' => 2000, 'buy_price' => 295000, 'sell_price' => 550000, 'stock_qty' => 1],
                ],
            ],
            [
                'name' => 'Latina Metal hopper + pompa utk X60/ DX60 coffee grinder insert 39mm',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Latina Metal Hopper (Aluminium + Pompa Bellow + Cover) ukuran insert 39mm warna hitam untuk grinder Latina seri X60M, X60-ODT, dan DX60 Vega.\n\nSpesifikasi:\n- Kapasitas: 50 - 60 g kopi\n- Diameter Luar Ring Insert: 39 mm\n- Berat: ±50 g\n- Fitur: Pompa silikon kedap untuk menghembus sisa bubuk kopi hingga bersih (silikon & tutup dapat dilepas)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46733d7952.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46738aae32.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '54454', 'weight_grams' => 1000, 'buy_price' => 265000, 'sell_price' => 350000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Hopper Grinder N500 Kapasitas 500 gr',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Hopper Grinder akrilik transparan lengkap dengan sekat kopi dan cover hitam, kompatibel untuk grinder Latina seri X-60M2, X60-ODT, dan X60E.\n\nSpesifikasi:\n- Kapasitas Maksimal: 750 g (Hopper Besar) | Berat: 205 g\n- Material: Akrilik transparan dengan cover hitam\n- Diameter Soket: 39.2 mm (luar) | Tinggi: 200 mm | Diameter Silinder: 149 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4677e037e1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46780e5455.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '436634643', 'weight_grams' => 1000, 'buy_price' => 189600, 'sell_price' => 300000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Hopper Grinder N600 Blue',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Hopper Grinder N600 warna biru berbahan plastik untuk pengganti corong biji kopi pada grinder tipe N600.\n\nSpesifikasi:\n- Material: Plastik\n- Diameter Luar Bodi Utama: 10.5 cm\n- Tinggi: 13 cm (tanpa tutup), 14.5 cm (dengan tutup)\n- Diameter Corong Bawah: 3.5 cm (luar) / 3 cm (dalam)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e467c485f25.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e467c7d84b0.jpg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7RHABUXX', 'weight_grams' => 1000, 'buy_price' => 25000, 'sell_price' => 60000, 'stock_qty' => 14],
                ],
            ],
            [
                'name' => 'Gear Grinder N600',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Sparepart Front Gear / gerigi kalibrasi original warna hitam untuk coffee grinder N600 merek Latina dan Feima.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b710d28d6.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b71451023.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '76896796', 'weight_grams' => 400, 'buy_price' => 24000, 'sell_price' => 60000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Gasket Seal Simonelli Oscar',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Gasket Heating Element original untuk mesin espresso Nuova Simonelli Oscar 2 dan Musica.\n\nSpesifikasi:\n- Kode Part Original: 02280009\n- Ukuran: Ø 32.93 x 3.53 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b747872bf.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '452352', 'weight_grams' => 100, 'buy_price' => 53000, 'sell_price' => 80000, 'stock_qty' => 16],
                ],
            ],
            [
                'name' => 'Gasket Seal Simonelli Appia',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Gasket Group Head mesin kopi Nuova Simonelli Appia original (dengan logo NS) berbentuk conical/kerucut.\n\nSpesifikasi:\n- Ukuran: 71 x 56 x 8.2 mm\n- Bentuk: Conical / Kerucut",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b79a76aff.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '324532423', 'weight_grams' => 100, 'buy_price' => 53000, 'sell_price' => 80000, 'stock_qty' => 9],
                ],
            ],
            [
                'name' => 'Gasket Seal Mesin Espresso Include Grinder/5700',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Gasket Seal pengganti untuk mesin espresso tipe Include Grinder / 5700 agar tekanan group head tetap rapat tanpa bocor.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b7dccf02d.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '3245234523', 'weight_grams' => 100, 'buy_price' => 80000, 'sell_price' => 120000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Gasket Seal La Marzocco',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Karet Gasket Silicone Group Head / Portafilter La Marzocco (Made in Italy) ukuran 72 x 55 x 6.1/8 mm.\n\nKompatibilitas: La Marzocco L105/B9, FB70, FB80, GB5, GS3, Linea, Mistral, Strada.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b818f0209.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'GSKETLM', 'weight_grams' => 100, 'buy_price' => 55000, 'sell_price' => 80000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Gasket Seal Iberital VBM E61',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Gasket Group Head / Portafilter VBM / Vibiemme Original (PN: GUARSOT) ukuran 73 x 57 x 8 mm, cocok untuk mesin espresso group E61 / Vibiemme / Iberital.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b84d04f62.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '3253252', 'weight_grams' => 100, 'buy_price' => 50000, 'sell_price' => 80000, 'stock_qty' => 9],
                ],
            ],
            [
                'name' => 'Gasket Seal Ferratti Ferro 3605/3601/3200D Series',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Espresso Machine Sparepart — Gasket Seal Group Head berbahan silikon ukuran 58mm untuk seri FCM-3601, 3603, 3605, dan 3200D.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b87999c05.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '435435345', 'weight_grams' => 100, 'buy_price' => 83000, 'sell_price' => 120000, 'stock_qty' => 12],
                ],
            ],
            [
                'name' => 'Flow Meter Ferratti Ferro 3200D',
                'brand' => 'Ferratti Ferro',
                'cat' => 'sparepart',
                'description' => "Ferratti Ferro Sparepart — Flow Meter berbahan plastik food grade untuk mesin espresso seri FCM-3200D.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bb4dafa46.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '643546346', 'weight_grams' => 100, 'buy_price' => 230000, 'sell_price' => 280000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Filter Seal Rok Presso Stainless',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Filter Seal Rok Presso kombinasi silikon dan stainless steel mesh yang tahan lama, tidak mudah melar, serta menghasilkan tekanan ekstraksi lebih optimal.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bbf6ce14f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bbfaf29d6.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'HGJYT65T5', 'weight_grams' => 100, 'buy_price' => 240000, 'sell_price' => 300000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Filter Seal Rok Presso',
                'brand' => 'One Two Cups',
                'cat' => 'sparepart',
                'description' => "Filter Seal Rok Presso berbahan fleksibel dengan lubang presisi untuk mengembalikan performa dan tekanan ekstraksi pada ROK Presso.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bc26a85a7.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7687676889', 'weight_grams' => 100, 'buy_price' => 69320, 'sell_price' => 110000, 'stock_qty' => 8],
                ],
            ],
            [
                'name' => 'Filter Seal Moka Pot',
                'brand' => 'One Two Cups',
                'cat' => 'sparepart',
                'description' => "Karet Silikon Seal Gasket Moka Pot One Two Cups tahan suhu tinggi berbahan Silikon Food Grade untuk mencegah kebocoran uap/air dan menjaga tekanan internal moka pot.\n\nPilihan Ukuran:\n- 3 Cup: Diameter Luar 65 mm, Diameter Dalam 51 mm, Tebal 2 mm\n- 6 Cup: Diameter Luar 70 mm, Diameter Dalam 54 mm, Tebal 2 mm\n- 9 Cup: Diameter Luar 81 mm, Diameter Dalam 65 mm, Tebal 2 mm\n- 12 Cup: Diameter Luar 90 mm, Diameter Dalam 72 mm, Tebal 2 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0a9a8f92e2b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0a9a9682823.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0a9a969d49c.jpg',
                ],
                'variants' => [
                    ['label' => '3 Cup', 'sku' => '7CHWGHWH', 'weight_grams' => 100, 'buy_price' => 2500, 'sell_price' => 5000, 'stock_qty' => 158],
                    ['label' => '6 Cup', 'sku' => '7CHX26WH', 'weight_grams' => 100, 'buy_price' => 2717, 'sell_price' => 5000, 'stock_qty' => 160],
                    ['label' => '9 Cup', 'sku' => '7CHWGGWH', 'weight_grams' => 100, 'buy_price' => 2500, 'sell_price' => 5000, 'stock_qty' => 165],
                    ['label' => '12 Cup', 'sku' => '7CHWGFWH', 'weight_grams' => 100, 'buy_price' => 2500, 'sell_price' => 5000, 'stock_qty' => 67],
                ],
            ],
            [
                'name' => 'Burr Manual Grinder Keramik dan Adaptor Klip',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Set Conical Burr Keramik + Adaptor Klip Plastik sparepart untuk grinder manual tabung stainless steel (Maximo, Porlex, Latina).\n\nIsi Paket:\n- 1 x Ceramic Burr\n- 1 x Clip Conical Plastik",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6518f429b6.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e651929e516.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHWE0WH', 'weight_grams' => 100, 'buy_price' => 17000, 'sell_price' => 35000, 'stock_qty' => 11],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder N900 64mm Stainless Steel',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Sparepart mata pisau burr grinder 64mm (3 lubang baut) untuk Latina X64 Ceros / Dracos, 900N, maupun Mazzer Super Jolly dengan dimensi yang sesuai.\n\nSpesifikasi:\n- Diameter Luar: 64 mm | Diameter Dalam: 38 mm\n- Tebal: 8.8 mm | Diameter Lubang Baut: 5.6 mm\n- Catatan: Tidak kompatibel dengan Fiorenzato F64E / F64EVO / F5",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fb5b1e512.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fb63f4239.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHL4MSV', 'weight_grams' => 500, 'buy_price' => 240000, 'sell_price' => 550000, 'stock_qty' => 5],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder N600 60mm Cast Iron',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Sparepart mata pisau burr grinder kopi N600 ukuran 60mm.\n\nSpesifikasi:\n- Diameter Luar: 60 mm | Diameter Dalam: 35 mm\n- Lubang Pemasangan: 4 mm | Ketebalan: 5.8 mm\n- Harga tertera untuk 1 pcs",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dbb0c6c2f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dbb9982c7.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'BRN600', 'weight_grams' => 500, 'buy_price' => 56000, 'sell_price' => 120000, 'stock_qty' => 18],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder 64mm Titanium Gold',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Mata pisau burr grinder 64mm Titanium Gold (Carbon Steel berlapis Titanium, anti karat dan sangat keras) untuk Latina 900N, Latina X64 Ceros / Dracos, dan grinder 64mm 3-lubang baut lainnya.\n\nSpesifikasi:\n- Diameter Cakram: 64 mm | Diameter Dalam: 37.9 mm | Tebal: 8.4 mm\n- Diameter Lubang Baut: 5.5 mm | Diameter Kepala Baut: 9.0 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dbfeaa74b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dc02ebf88.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'BURRTITANIUM64', 'weight_grams' => 500, 'buy_price' => 522500, 'sell_price' => 850000, 'stock_qty' => 2],
                ],
            ],
            [
                'name' => 'Sparepart Mata Pisau Burr Grinder Latina 600N 60mm Stainless Steel',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Sparepart burr disc 60mm Stainless Steel untuk grinder Latina T-60, X60-M, X60-ODT, DX-60E, dan Latina 600N (2 lubang baut M4).\n\nSpesifikasi:\n- Diameter Luar: 60 mm | Diameter Dalam: 35.8 mm | Tebal: 7.8 mm\n- Jarak Antar Lubang: 45 mm | Diameter Lubang Baut: 5 mm (2 lubang standar M4)\n- Berat: 156 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dc3af3438.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5dc4129724.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => 'HDEHE', 'weight_grams' => 500, 'buy_price' => 400000, 'sell_price' => 550000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Bayonet Rok Presso Sparepart',
                'brand' => 'No Brand',
                'cat' => 'sparepart',
                'description' => "Bayonet Ring original berbahan Stainless Steel yang terletak pada bagian tengah ROK Presso sebagai tempat memasang portafilter agar presisi dan kokoh.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e2662c28e.jpeg',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '24342344', 'weight_grams' => 400, 'buy_price' => 210000, 'sell_price' => 280000, 'stock_qty' => 4],
                ],
            ],
            [
                'name' => 'Andralyn Portafilter Single 58 MM',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris',
                'description' => "Andralyn Portafilter Single Spout 58mm berbahan 304 Stainless Steel untuk ekstraksi single shot espresso.\n\nSpesifikasi:\n- Material Kepala: 304 Stainless Steel\n- Diameter: 58 mm\n- Panjang: ±21 - 22.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e8426b70b.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e84a8141e.png',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHW0VBK', 'weight_grams' => 600, 'buy_price' => 190000, 'sell_price' => 400000, 'stock_qty' => 6],
                ],
            ],
            [
                'name' => 'Andralyn Portafilter Double 58 MM',
                'brand' => 'One Two Cups',
                'cat' => 'aksesoris',
                'description' => "Andralyn Portafilter Double Spout 58mm berbahan 304 Stainless Steel untuk ekstraksi double shot espresso sekaligus ke dua cangkir.\n\nSpesifikasi:\n- Material Kepala: 304 Stainless Steel\n- Diameter: 58 mm\n- Panjang: ±21 - 22.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c24559ced.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c24b03ed8.png',
                ],
                'variants' => [
                    ['label' => 'Standard', 'sku' => '7CHW0SBK', 'weight_grams' => 600, 'buy_price' => 198000, 'sell_price' => 400000, 'stock_qty' => 6],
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

            $product->categories()->sync($item['cat'] === 'aksesoris' ? $catAksesoris : $catSparepart);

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
