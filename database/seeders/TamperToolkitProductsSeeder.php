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

class TamperToolkitProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori tanpa duplikasi
        $toolkitEspresso = Category::where('slug', 'toolkit-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Toolkit Espresso', 'en' => 'Toolkit Espresso'],
                'slug' => 'toolkit-espresso',
                'parent_id' => null,
            ]);

        $tampingMatt = Category::where('slug', 'tamping-matt')->first()
            ?? Category::create([
                'name' => ['id' => 'Tamping & Bar Matt', 'en' => 'Tamping & Bar Matt'],
                'slug' => 'tamping-matt',
                'parent_id' => $toolkitEspresso->id,
            ]);

        $tamperDistributor = Category::whereIn('slug', ['tamper', 'tamper-distributor'])->first()
            ?? Category::create([
                'name' => ['id' => 'Tamper & Distributor', 'en' => 'Tamper & Distributor'],
                'slug' => 'tamper',
                'parent_id' => $toolkitEspresso->id,
            ]);

        $aksesorisEspresso = Category::where('slug', 'aksesoris-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Aksesoris Espresso', 'en' => 'Aksesoris Espresso'],
                'slug' => 'aksesoris-espresso',
                'parent_id' => $toolkitEspresso->id,
            ]);

        $items = [
            [
                'name' => 'Vesper macaron gravity coffee distributor  tools - 58MM',
                'brand' => 'Vesper',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => 'VSMCRN58',
                'buy_price' => 220000,
                'sell_price' => 320000,
                'stock_qty' => 6,
                'description' => "Vesper Macaron Gravity Coffee Distributor Tool 58mm dirancang untuk meratakan bubuk kopi di portafilter secara presisi dengan mekanisme gravity base.\n\nSpesifikasi:\n- Brand: Vesper\n- Tipe: Gravity Base\n- Material: Walnut Wood, Aluminium Alloy, Stainless Steel 304\n- Ukuran Tersedia (Seri): 51 mm, 53 mm, 58 mm (Varian ini: 58 mm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6afb04c0bb51a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6afb04c4bf7e3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6afb04c4bdff4.jpeg',
                ],
            ],
            [
                'name' => 'IKOFEE Tamper Stainless Steel Spring Threaded Bottom 51mm - JN-30',
                'brand' => 'One Two Cups',
                'weight_grams' => 300,
                'cat' => 'tamper',
                'sku' => '7CHL0DBK',
                'buy_price' => 150000,
                'sell_price' => 250000,
                'stock_qty' => 8,
                'description' => "IKOFEE Tamper Stainless Steel Spring Threaded Bottom 51mm (JN-30) dilengkapi pegas dan alas berulir (threaded bottom) untuk pemadatan kopi espresso yang konsisten.\n\nSpesifikasi:\n- Material Base: Stainless Steel 304\n- Material Handle: Aluminium\n- Diameter: 51 mm\n- Tinggi: 85 mm\n- Tipe Bottom: Threaded",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac9c5664e7c8.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac9c56a1d10f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac9c56a36485.png',
                ],
            ],
            [
                'name' => 'Coffee Tamper Vesper Munder M2 Impact Tamper 58 mm',
                'brand' => 'Vesper',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => 'VSPRIMPRT',
                'buy_price' => 400000,
                'sell_price' => 550000,
                'stock_qty' => 5,
                'description' => "Coffee Tamper Vesper Munder M2 Impact Tamper (Triple Spring Tamper) dengan gagang kayu walnut yang halus dan nyaman digenggam.\n\nSpesifikasi:\n- Material Tamper: Stainless Steel 304\n- Material Handle: Natural Walnut Wood\n- Ukuran: 58 mm (Seri: 51 mm & 58 mm)\n- Tinggi: 104 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac76d76b6235.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac76d7c42089.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac76d7c33e98.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Espresso 2in1 Jarum Threaded Spring Loaded 58mm - FEN60',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => 'RHHL05BK',
                'buy_price' => 160000,
                'sell_price' => 250000,
                'stock_qty' => 5,
                'description' => "Tamper Espresso 2-in-1 dengan fitur jarum distribusi (WDT) dan tamper spring-loaded berulir (threaded) ukuran 58mm untuk meminimalkan channeling.\n\nSpesifikasi:\n- Material Handle: Aluminium Alloy\n- Material Base: Stainless Steel 304\n- Diameter: 58 mm (Seri tersedia: 51 mm & 58 mm)\n- Tinggi Total: 97 mm\n- Panjang Jarum: 33 mm\n- Jumlah Jarum: 8 Jarum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3bad4c2d1a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3bada6d785.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3bada51b50.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Espresso 2in1 Jarum Threaded Spring Loaded 51mm - FEN60',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => 'RHHL04BK',
                'buy_price' => 160000,
                'sell_price' => 250000,
                'stock_qty' => 8,
                'description' => "Tamper Espresso 2-in-1 dengan fitur jarum distribusi (WDT) dan tamper spring-loaded berulir (threaded) ukuran 51mm untuk hasil tamping yang rapi dan merata.\n\nSpesifikasi:\n- Material Handle: Aluminium Alloy\n- Material Base: Stainless Steel 304\n- Diameter: 51 mm (Seri tersedia: 51 mm & 58 mm)\n- Tinggi Total: 97 mm\n- Panjang Jarum: 33 mm\n- Jumlah Jarum: 8 Jarum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3ba78e0182.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3ba7b398ab.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ac3ba7d5ce4c.jpeg',
                ],
            ],
            [
                'name' => 'Timemore Impulse Impact Tamper flat base 58 MM',
                'brand' => 'Timemore',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => 'TMRIMPCT',
                'buy_price' => 490000,
                'sell_price' => 650000,
                'stock_qty' => 7,
                'description' => "Timemore Impulse Impact Tamper Espresso Coffee Tools 58.4mm dengan alas datar (flat base) yang dirancang khusus untuk proses ekstraksi espresso yang konsisten dan optimal.\n\nSpesifikasi:\n- Brand: Timemore\n- Diameter: 58.4 mm (58 mm)\n- Tipe Base: Flat Base\n- Mekanisme: Impact Tamper",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab4ebbf9c205.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab4ebc41288b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ab4ebc3f3b2c.jpeg',
                ],
            ],
            [
                'name' => 'Guerrero Impact Tamper 58.35mm Force Coffee Tamper Kopi Motif Ripple Flat',
                'brand' => 'Guererro',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => 'GRBHFGH',
                'buy_price' => 480000,
                'sell_price' => 650000,
                'stock_qty' => 1,
                'description' => "Guerrero Impact Tamper 58.35mm Force Coffee Tamper dengan desain Ripple Base untuk menghasilkan tamping yang konsisten, mencegah channeling, dan memberikan efek gelombang (ripple) yang estetik.\n\nKeunggulan:\n- Mekanisme 4 pegas (4 springs) dengan tekanan yang dapat disesuaikan.\n- Memberikan umpan balik klik saat tekanan tamping tercapai.\n- Desain ripple base untuk ekstraksi espresso lebih optimal.\n\nSpesifikasi:\n- Diameter: 58.35 mm\n- Material: Stainless Steel\n- Berat Bersih: 322 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aa2b76c4762c.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aa2b7705a398.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aa2b77066f4e.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Kopi Espresso Pressure Spring Ripple Base 58mm - JN-24 - Black',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7CHWO2BK',
                'buy_price' => 130000,
                'sell_price' => 220000,
                'stock_qty' => 9,
                'description' => "Tamper Kopi Espresso Pressure Spring dengan Ripple Base (JN-24) warna hitam, membantu menghasilkan tekanan tamping yang stabil dan rata.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter Bodi / Base Cover: 58 mm\n- Diameter Handle: 40.5 mm\n- Tinggi Total: 90 mm\n- Kesesuaian Portafilter: 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8fff91096cd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8fff93507df.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8fff95bfa4d.jpg',
                ],
            ],
            [
                'name' => 'MHW-3BOMBER FORCE TAMPER 58mm',
                'brand' => 'Bomber',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => 'TMPBMBR58',
                'buy_price' => 1300000,
                'sell_price' => 1450000,
                'stock_qty' => 0,
                'description' => "MHW-3BOMBER Yu Series Impact Tamper Thread 58.35mm — tamper presisi dengan pengaturan kedalaman dan mekanisme impact 4-pegas untuk tekanan konstan di setiap shot.\n\nFitur Utama:\n- Original Four-Spring Design: Menjaga stabilitas horizontal agar tamping tidak miring.\n- Impact Tamping & Automatic Rebound: Memberikan bunyi klik saat tekanan tercapai dan kembali otomatis.\n- Adjustable Height: Menyesuaikan ketinggian bubuk kopi hingga ±13 mm tanpa setting manual.\n- Threaded Base: Memperluas area kontak untuk ekstraksi yang lebih merata.\n\nSpesifikasi:\n- Material: SUS304 Stainless Steel, Silicone Rubber, Aluminium Alloy\n- Ukuran: 58.35 mm\n- Berat Bersih: 450 gr\n\nCatatan Perawatan: Jangan dibongkar sendiri, jangan dicuci dengan air, dan hindari benturan keras.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a74152f1d2c8.webp',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a74152f2e739.webp',
                ],
            ],
            [
                'name' => 'Macaron Tamper Coffee Distribution Tool 3 Angled Base 51mm - 3153 - Black',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7RHXNKBK',
                'buy_price' => 75000,
                'sell_price' => 160000,
                'stock_qty' => 16,
                'description' => "Macaron Tamper Coffee Distribution Tool 3 Angled Base 51mm (3153) warna hitam untuk meratakan permukaan bubuk kopi sebelum ekstraksi espresso.\n\nSpesifikasi:\n- Material: Aluminium Alloy dan Stainless Steel 304\n- Ukuran Varian 51 mm:\n  - Diameter Bagian Tamper: 51 mm\n  - Diameter Luar: 57 mm\n  - Tinggi: 35 mm\n  - Berat Bersih: ±320 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed25e77ef5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed26240bbd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a2ed2624bb23.jpg',
                ],
            ],
            [
                'name' => 'Tamper Calibrated Stainless Steel 51mm - FEN59',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7CHKC6BK',
                'buy_price' => 70000,
                'sell_price' => 180000,
                'stock_qty' => 13,
                'description' => "Tamper Calibrated Stainless Steel 51mm (FEN59) dengan pegas terkalibrasi untuk menghasilkan tekanan tamping yang konsisten.\n\nSpesifikasi:\n- Material Base: Stainless Steel 304\n- Material Handle: Aluminium Alloy\n- Diameter: 51 mm\n- Tinggi: 87 mm\n- Tekanan Kalibrasi: 4 kg (8.8 LB)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed56668783.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed568b1a29.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed56b55c64.jpg',
                ],
            ],
            [
                'name' => 'Stirrer Distribusi Kopi Espresso WDT Barista 10 Needle 51mm - AK-325 - Black',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'aksesoris',
                'sku' => '7CHW8GBK',
                'buy_price' => 128800,
                'sell_price' => 300000,
                'stock_qty' => 9,
                'description' => "Stirrer Distribusi Kopi Espresso WDT Barista 10 Needle 51mm (AK-325) dirancang untuk memberikan hasil seduhan espresso yang lebih rapi dan konsisten.\n\nKeunggulan:\n- Material premium food-grade.\n- 10 jarum halus untuk mengurai gumpalan bubuk kopi secara merata.\n- Dilengkapi dosing ring magnetik untuk mencegah tumpahan bubuk.\n- Kedalaman jarum dapat disesuaikan dengan portafilter 51mm.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fc26d20f3e7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fc26d23cab4.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fc26d252b9f.jpg',
                ],
            ],
            [
                'name' => 'Tamper Kopi Espresso Barista Threaded Base Stainless 304 58mm - JN-24 - Black',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7CHW8CBK',
                'buy_price' => 94571,
                'sell_price' => 180000,
                'stock_qty' => 17,
                'description' => "Tamper Kopi Espresso Barista dengan alas berulir (threaded base) berbahan Stainless Steel 304 ukuran 58mm.\n\nSpesifikasi:\n- Material Alas: Stainless Steel 304\n- Material Handle: Aluminium\n- Diameter: 58 mm\n- Tinggi: 95 mm\n- Tipe Bottom: Threaded",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e65306ab3ec.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6530c95dde.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6530c91b8f.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6530c9cc88.jpg',
                ],
            ],
            [
                'name' => 'ALIKISSCAFE Alat Kopi Stirrer Distribusi Espresso WDT Barista 10 Needle 58mm AK-325',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'aksesoris',
                'sku' => '7CHW8FBK',
                'buy_price' => 119511,
                'sell_price' => 300000,
                'stock_qty' => 9,
                'description' => "Alat Distribusi Kopi Espresso WDT Barista 10 Needle 58mm (AK-325) untuk mengaduk dan meratakan bubuk kopi di portafilter 58mm agar ekstraksi lebih maksimal.\n\nSpesifikasi:\n- Material Jarum: Stainless Steel 304\n- Material Handle: Aluminium Alloy\n- Material Bodi: ABS\n- Dimensi Varian 58 mm: Diameter Luar 82 mm, Diameter Dalam 58 mm, Tinggi 115 mm\n- Diameter Jarum: 0.25 mm\n- Jumlah Jarum: 10 Jarum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e2066edd9.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e20b39b62.jpeg',
                ],
            ],
            [
                'name' => 'WDT Needle Distribution 49 mm Rockpresso',
                'brand' => 'No Brand',
                'weight_grams' => 500,
                'cat' => 'aksesoris',
                'sku' => '3242342332CD',
                'buy_price' => 195000,
                'sell_price' => 300000,
                'stock_qty' => 0,
                'description' => "WDT Needle Distribution 49mm khusus untuk portafilter Rok Presso, membantu mengurai gumpalan kopi sebelum tamping.\n\nSpesifikasi:\n- Produk: Needle Distribution\n- Material Jarum: Stainless Steel\n- Material Pegangan: Aluminium\n- Material Frame: Plastik\n- Ukuran Bodi: ±85 mm\n- Jumlah Jarum: 10 Helai (diameter ±0.2 mm, panjang ±28 mm)\n- Berat Produk: ±120 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e2670e204.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 58 mm Klik Calibrated',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7CHKC5BK',
                'buy_price' => 70000,
                'sell_price' => 180000,
                'stock_qty' => 14,
                'description' => "Tamper Stainless 58mm Klik Calibrated dengan pegas terkalibrasi untuk menghasilkan tekanan tamping yang seragam pada setiap penyeduhan.\n\nSpesifikasi:\n- Material Base: Stainless Steel 304\n- Material Handle: Aluminium Alloy\n- Diameter: 58 mm\n- Tinggi: 87 mm\n- Tekanan Kalibrasi: 4 kg (8.8 LB)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21942105a3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e219469f614.jpg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 58 mm Klik',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '9868900',
                'buy_price' => 167000,
                'sell_price' => 210000,
                'stock_qty' => 0,
                'description' => "Klik Tamper 58mm adalah tamper khusus kopi dengan sistem pegas terkalibrasi di dalamnya sehingga ketika ditekan otomatis menghasilkan pemadatan yang presisi dan konsisten, meminimalisir tamping terlalu lemah atau terlalu keras.\n\nSpesifikasi:\n- Ukuran: 58 mm\n- Material Base: Stainless Steel 304\n- Material Handle: Kayu ergonomis, lembut dan nyaman digenggam",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e219beb24ad.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e219c23afaa.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '7CHKPVBK',
                'buy_price' => 45000,
                'sell_price' => 140000,
                'stock_qty' => 16,
                'description' => "Tamper Stainless 58mm dengan handle kayu klasik yang kokoh dan nyaman digenggam untuk pemadatan kopi harian.\n\nSpesifikasi:\n- Material: Stainless Steel & Kayu\n- Diameter: 58 mm\n- Tinggi: 85 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21a249cbcd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21a28bcf90.jpg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 51 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => 'Z2HX02DW',
                'buy_price' => 36000,
                'sell_price' => 90000,
                'stock_qty' => 9,
                'description' => "Tamper Stainless 51mm dengan handle kayu ergonomis untuk mesin espresso rumahan berdiameter portafilter 51mm.\n\nSpesifikasi:\n- Material: Kayu & Stainless Steel 304\n- Diameter Base: 51 mm\n- Panjang Gagang: ±70 mm\n- Diameter Gagang: ±45 mm\n- Panjang Keseluruhan: 85 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21a5daef4d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21a60cf064.jpg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 49 mm Rok presso',
                'brand' => 'Rok',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '89879879',
                'buy_price' => 129000,
                'sell_price' => 190000,
                'stock_qty' => 9,
                'description' => "Tamper Solid Stainless Steel 49mm khusus untuk portafilter Rok Presso.\n\nSpesifikasi:\n- Bahan: Solid Stainless Steel\n- Diameter: 49 mm\n- Berat Bersih: 581 gr\n- Tipe Base: Flat\n- Warna: Silver",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21ab4b3e5d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21ab9b7de0.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Stainless 49 mm Klik',
                'brand' => 'Rok',
                'weight_grams' => 500,
                'cat' => 'tamper',
                'sku' => '756323',
                'buy_price' => 165000,
                'sell_price' => 220000,
                'stock_qty' => 10,
                'description' => "Tamper Klik 49mm dilengkapi per/pegas untuk memudahkan pemadatan bubuk kopi di portafilter Rok Presso agar lebih presisi.\n\nSpesifikasi:\n- Diameter: 49 mm\n- Material: Aluminium & Stainless\n- Fitur: Pegas / Per Kalibrasi",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21aff4ae78.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21b05315c9.jpeg',
                ],
            ],
            [
                'name' => 'Tamper Mat Storage OTC Silicone',
                'brand' => 'One Two Cups',
                'weight_grams' => 400,
                'cat' => 'tamping_matt',
                'sku' => '7CHWH6BK',
                'buy_price' => 28000,
                'sell_price' => 45000,
                'stock_qty' => 19,
                'description' => "Tamper Mat Storage Silicone OTC berfungsi sebagai alas tamping sekaligus tempat penyimpanan rapi untuk portafilter, tamper, distributor, filter, dan kuas kopi.\n\nSpesifikasi:\n- Material: Silikon Tebal\n- Dimensi Keseluruhan: 24 x 9.4 x 2.2 cm\n- Diameter Slot Portafilter: 72 mm\n- Diameter Slot Tamper: 60 mm\n- Diameter Slot Distribution Tool: 60 mm\n- Slot Filter: 56 x 3 mm\n- Slot Brush: 190 x 16 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21b4998e2d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21b4e35c04.png',
                ],
            ],
            [
                'name' => 'OLOEY Jarum Kopi Espresso 12 Needle Distribution Tool Detachable',
                'brand' => 'One Two Cups',
                'weight_grams' => 300,
                'cat' => 'aksesoris',
                'sku' => '7CHKTIBK',
                'buy_price' => 22375,
                'sell_price' => 60000,
                'stock_qty' => 11,
                'description' => "OLOEY Jarum Kopi Espresso 12 Needle Distribution Tool (Detachable) dilengkapi holder penyimpanan sehingga jarum tetap higienis dan aman.\n\nSpesifikasi:\n- Material Permukaan: PP\n- Material Jarum: Stainless Steel 304\n- Dimensi Tool: Diameter 3.2 cm, Tinggi 11.7 cm\n- Panjang Jarum: ±7.2 cm\n- Dimensi Holder: Diameter 4.5 cm, Tinggi 8.5 cm\n- Jumlah Jarum: 12 Buah",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30db0f0827.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30db566fd4.jpg',
                ],
            ],
            [
                'name' => 'Needle Distribution Magnetic Base HM8',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '7CHKTHBK',
                'buy_price' => 93000,
                'sell_price' => 150000,
                'stock_qty' => 9,
                'description' => "Needle Distribution Magnetic Base (HM8) hadir dengan dudukan magnetik yang kokoh dan 8 jarum presisi untuk mengurai gumpalan bubuk espresso.\n\nSpesifikasi:\n- Material: Stainless Steel, Aluminium, Besi\n- Jumlah Jarum: 8 Jarum\n- Diameter Jarum: Tengah 0.4 mm, Ujung 0.25 mm\n- Panjang Jarum: 60 mm\n- Dimensi Handle: Panjang 34 mm, Diameter 22 mm\n- Dimensi Total: 93 mm\n- Dimensi Base: 58 x 70 x 130 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30eaf93d49.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30eb663d3b.jpg',
                ],
            ],
            [
                'name' => 'Macaron Smoothing Tamper 58 mm Flat',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '45567876',
                'buy_price' => 185000,
                'sell_price' => 220000,
                'stock_qty' => 0,
                'description' => "Macaron Smoothing Tamper 58mm Flat Base untuk meratakan dan memadatkan bubuk kopi di portafilter 58mm dengan presisi.\n\nSpesifikasi:\n- Material: Aluminium Alloy + Stainless Steel\n- Diameter: 58 mm\n- Dimensi: 62 x 42.5 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32c8f6a1f2.jpg',
                ],
            ],
            [
                'name' => 'Macaron Smoothing Distribution Double Head 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '7CHW2EBK',
                'buy_price' => 106000,
                'sell_price' => 200000,
                'stock_qty' => 5,
                'description' => "Macaron Smoothing Distribution Double Head 58mm menggabungkan sisi distributor dan sisi tamper dalam satu alat praktis.\n\nSpesifikasi:\n- Material: Stainless Steel 304 & Aluminium Alloy\n- Dimensi Keseluruhan: 64 x 64 x 38 mm\n- Kecocokan Portafilter: 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32cb462f7e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32cb792b0d.jpeg',
                ],
            ],
            [
                'name' => 'Macaron Smoothing Distribution 49 mm',
                'brand' => 'Rok',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '678768789',
                'buy_price' => 135000,
                'sell_price' => 220000,
                'stock_qty' => 19,
                'description' => "Macaron Smoothing Distribution Tool 49mm yang dirancang khusus untuk portafilter Rok Presso.\n\nSpesifikasi:\n- Ukuran: 49 mm (cocok untuk Rok Presso)\n- Material: Stainless Steel 304 Food Grade",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32cf3bfc5e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32cf9ce1a9.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32cf9c99a8.jpeg',
                ],
            ],
            [
                'name' => 'Macaron Smoothing Distribution 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '7RHXB9BK',
                'buy_price' => 73390,
                'sell_price' => 180000,
                'stock_qty' => 19,
                'description' => "Macaron Smoothing Distribution Tool 58mm untuk meratakan permukaan bubuk kopi sebelum proses tamping.\n\nSpesifikasi:\n- Material: Aluminium Alloy & Stainless Steel 304\n- Ukuran Varian 58 mm:\n  - Diameter Bagian Tamper: 58 mm\n  - Diameter Luar: 63 mm\n  - Tinggi: 35 mm\n  - Berat Bersih: ±215 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32d26b508b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32d2a8a30b.jpg',
                ],
            ],
            [
                'name' => 'Macaron Distribution 58 mm Grey Auto',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'cat' => 'tamper',
                'sku' => '7CHKXVGY',
                'buy_price' => 110000,
                'sell_price' => 200000,
                'stock_qty' => 10,
                'description' => "Macaron Distribution 58mm Grey Auto dengan mekanisme otomatis yang menyesuaikan kedalaman bubuk kopi di portafilter 58mm.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter: 58 mm\n- Tinggi: 30 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32d7109664.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32d83114a1.jpg',
                ],
            ],
            [
                'name' => 'Macaron Distribusi Tamper OTC Alloy 51mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 400,
                'cat' => 'tamper',
                'sku' => '7CHKXSBK',
                'buy_price' => 38000,
                'sell_price' => 65000,
                'stock_qty' => 9,
                'description' => "Macaron Distribusi Tamper OTC Alloy 51mm yang ringan dan praktis untuk meratakan bubuk kopi di portafilter 51mm.\n\nSpesifikasi:\n- Material Tamper: Stainless Steel\n- Material Body: ABS\n- Ukuran Varian 51 mm:\n  - Diameter Atas: 59 mm\n  - Diameter Bawah: 51 mm\n  - Tinggi: 35 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32db0553fa.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32db46909d.jpg',
                ],
            ],
            [
                'name' => 'Espresso Needle Distribution 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'aksesoris',
                'sku' => '7CHKJ7BK',
                'buy_price' => 95000,
                'sell_price' => 190000,
                'stock_qty' => 7,
                'description' => "Espresso Needle Distribution 58mm dengan 28 jarum untuk mendistribusikan bubuk kopi secara merata di portafilter 58mm.\n\nSpesifikasi:\n- Material: Aluminium Alloy & Stainless Steel\n- Diameter: ±64 mm (cocok untuk portafilter 58 mm)\n- Tinggi: ±67 mm\n- Panjang Jarum: ±20 mm\n- Jumlah Jarum: 28 Jarum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bf80f3e5b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bf848d96b.jpg',
                ],
            ],
            [
                'name' => 'Espresso Needle Distribution 51 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'cat' => 'aksesoris',
                'sku' => '7RHKFDBK',
                'buy_price' => 90000,
                'sell_price' => 190000,
                'stock_qty' => 6,
                'description' => "Espresso Needle Distribution 51mm dengan 24 jarum presisi untuk mencegah penggumpalan dan channeling saat menyeduh espresso.\n\nSpesifikasi:\n- Material: Aluminium Alloy & Stainless Steel\n- Diameter Portafilter: 51 mm\n- Dimensi Keseluruhan: 5.7 x 5.7 x 6.7 cm\n- Jumlah Jarum: 24 Buah",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bfad379fd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4bfb09e76e.jpg',
                ],
            ],
            [
                'name' => 'Coffee Tamper Station Kayu OTC',
                'brand' => 'One Two Cups',
                'weight_grams' => 800,
                'cat' => 'tamping_matt',
                'sku' => '7RHW0TBR',
                'buy_price' => 218363,
                'sell_price' => 250000,
                'stock_qty' => 10,
                'description' => "Coffee Tamper Station Kayu Ebony OTC untuk meletakkan portafilter, tamper, dan distributor dengan rapi dan stabil saat tamping.\n\nSpesifikasi:\n- Material: Kayu Ebony & Silikon\n- Dimensi Keseluruhan: ±24 x 9.7 x 7 cm\n- Kompatibilitas Tamper: 51 mm, 53 mm, dan 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b74c5c91a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b752f2608.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b752e3939.png',
                ],
            ],
            [
                'name' => 'Coffee Tamper Station Espresso Portafilter',
                'brand' => 'One Two Cups',
                'weight_grams' => 800,
                'cat' => 'tamper',
                'sku' => '7CHW77BK',
                'buy_price' => 127200,
                'sell_price' => 180000,
                'stock_qty' => 6,
                'description' => "Coffee Tamper Station Espresso Portafilter dengan 6 partisi untuk menyimpan tamper, distributor, portafilter, kuas, dan jarum WDT.\n\nSpesifikasi:\n- Material: ABS\n- Dimensi Total: 245 x 100 x 77 mm\n- Slot Kuas & Jarum Kopi: 20 x 20 x 70 mm\n- Slot Portafilter: 60 x 60 x 70 mm\n- Kompatibilitas: Tamper 51 - 58 mm\n- Jumlah Partisi: 6 Partisi",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b78a0c824.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b791b469a.png',
                ],
            ],
            [
                'name' => 'Coffee Tamper Station 180x180x75mm AK324',
                'brand' => 'One Two Cups',
                'weight_grams' => 800,
                'cat' => 'tamper',
                'sku' => '7CHW9BBK',
                'buy_price' => 108846.15,
                'sell_price' => 150000,
                'stock_qty' => 13,
                'description' => "Coffee Tamper Station 180x180x75mm (AK324) dengan 9 partisi multifungsi untuk menjaga meja bar espresso tetap rapi.\n\nSpesifikasi:\n- Material: ABS\n- Dimensi Total: 180 x 180 x 75 mm\n- Diameter Lubang Tamper: 60 mm\n- Kompatibilitas: Tamper 51 mm, 53 mm, dan 58 mm\n- Jumlah Partisi: 9 Partisi",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b7c568165.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b7ca9790f.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b7ca9e529.jpg',
                ],
            ],
            [
                'name' => 'Coffee Needle Jarum Distribution Brown',
                'brand' => 'One Two Cups',
                'weight_grams' => 300,
                'cat' => 'aksesoris',
                'sku' => '7CHK50DW',
                'buy_price' => 10652,
                'sell_price' => 40000,
                'stock_qty' => 34,
                'description' => "Coffee Needle Jarum Distribution Brown dengan pegangan kayu dan 6 jarum stainless steel untuk mengurai gumpalan bubuk kopi.\n\nSpesifikasi:\n- Material: Stainless Steel 304 & Kayu\n- Diameter Bodi: 17 mm\n- Tinggi Bodi: 82 mm\n- Diameter Jarum: 0.4 mm\n- Panjang Jarum: 45 mm\n- Jumlah Jarum: 6 Jarum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5beae8a833.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5beb41ec07.jpg',
                ],
            ],
        ];

        $categoryMap = [
            'tamper' => [$toolkitEspresso->id, $tamperDistributor->id],
            'aksesoris' => [$toolkitEspresso->id, $aksesorisEspresso->id],
            'tamping_matt' => [$toolkitEspresso->id, $tampingMatt->id],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $stockStatus = $item['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => trim(preg_replace('/\s+/', ' ', $item['name'])),
                    'series' => 'alat-kopi',
                    'origin' => $item['brand'],
                    'warranty' => 'Tidak Ada',
                    'description' => ['id' => $item['description'], 'en' => $item['description']],
                    'short_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                    'freshness_days' => 365,
                    'min_price' => $item['sell_price'],
                    'max_price' => $item['sell_price'],
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                    'channel' => 'all',
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($categoryMap[$item['cat']]);

            ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'sku' => $item['sku'],
                ],
                [
                    'label' => 'Standard',
                    'weight_grams' => $item['weight_grams'],
                    'price' => $item['sell_price'],
                    'cost_price' => $item['buy_price'],
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                ]
            );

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
                            'alt' => $product->name,
                            'is_primary' => $index === 0,
                        ]
                    );
                }
            }

            $product->syncPricesFromVariants();
        }
    }
}
