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

class AksesorisBarTambahanProductsSeeder extends Seeder
{
    public function run(): void
    {
        $aksesorisBar = Category::where('slug', 'aksesoris-bar')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Bar', 'en' => 'Aksesoris Bar'], 'slug' => 'aksesoris-bar', 'parent_id' => null]);

        $aksesorisBarLainnya = Category::where('slug', 'aksesoris-bar-lainnya')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Bar Lainnya', 'en' => 'Aksesoris Bar Lainnya'], 'slug' => 'aksesoris-bar-lainnya', 'parent_id' => $aksesorisBar->id]);

        $jigger = Category::where('slug', 'jigger')->first()
            ?? Category::create(['name' => ['id' => 'Jigger', 'en' => 'Jigger'], 'slug' => 'jigger', 'parent_id' => $aksesorisBar->id]);

        $shaker = Category::where('slug', 'shaker')->first()
            ?? Category::create(['name' => ['id' => 'Shaker', 'en' => 'Shaker'], 'slug' => 'shaker', 'parent_id' => $aksesorisBar->id]);

        $longBarSpoon = Category::where('slug', 'long-bar-spoon')->first()
            ?? Category::create(['name' => ['id' => 'Long Bar Spoon', 'en' => 'Long Bar Spoon'], 'slug' => 'long-bar-spoon', 'parent_id' => $aksesorisBar->id]);

        $creamSodaMaker = Category::where('slug', 'cream-soda-maker')->first()
            ?? Category::create(['name' => ['id' => 'Cream & Soda Maker', 'en' => 'Cream & Soda Maker'], 'slug' => 'cream-soda-maker', 'parent_id' => $aksesorisBar->id]);

        $catMap = [
            'jigger' => [$aksesorisBar->id, $jigger->id],
            'lainnya' => [$aksesorisBar->id, $aksesorisBarLainnya->id],
            'shaker' => [$aksesorisBar->id, $shaker->id],
            'spoon' => [$aksesorisBar->id, $longBarSpoon->id],
            'cream_soda' => [$aksesorisBar->id, $creamSodaMaker->id],
        ];

        $products = [
            [
                'name' => 'Jigger Stainless 25 /50 ml',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Double Jigger Stainless Steel 304 kapasitas 25 ml dan 50 ml yang anti asam, tidak memengaruhi rasa minuman, serta memiliki bagian atas datar sehingga minim risiko tumpah.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6af314f311bc6.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6af314f667e99.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKHDSV', 'weight_grams' => 100, 'buy_price' => 10000, 'sell_price' => 17000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Tutup Botol Syrup/Pourer Stainless',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Tutup Botol Syrup / Pourer berbahan Stainless Steel multifungsi untuk menuang sirup, gula cair, maupun minyak secara rapi dan terkontrol.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e6dde1ae3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e6e48b418.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'POURERST', 'weight_grams' => 100, 'buy_price' => 6909, 'sell_price' => 8000, 'stock_qty' => 63]],
            ],
            [
                'name' => 'Tutup Botol Syrup/Pourer Plastik',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Tutup Botol Syrup / Pourer dengan penutup flip-top untuk menjaga isi tetap higienis serta mengatur aliran sirup agar tidak tumpah berlebihan.\n\nSpesifikasi:\n- Material: Karet & Plastik (warna silver)\n- Panjang Total: 8 cm (bagian karet masuk botol 4 cm)\n- Diameter Tutup: 3.5 cm | Diameter Karet Dalam: 1.4 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e71faf5a1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e7251f989.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'PUORERP', 'weight_grams' => 100, 'buy_price' => 3000, 'sell_price' => 6000, 'stock_qty' => 109]],
            ],
            [
                'name' => 'Shaker Boston 11 Set Bartender + Holder - SILVER',
                'brand' => 'One Two Cups',
                'cat' => 'shaker',
                'description' => "Paket lengkap Bartender Cocktail Boston Shaker 11 Pcs Set warna Silver lengkap dengan stand holder berbahan Stainless Steel.",
                'photos' => [],
                'variants' => [['label' => 'Standard', 'sku' => '32432423', 'weight_grams' => 2000, 'buy_price' => 280000, 'sell_price' => 450000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Scoop Es Batu Sedang',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Scoop / Sekop Es Batu ukuran Sedang (9 Inch) berbahan Stainless Steel yang kuat dan higienis untuk mengambil es batu di bar.\n\nSpesifikasi:\n- Ukuran: 9 Inch (Medium)\n- Panjang Sekop: 13 cm | Panjang Gagang: 9 cm | Lebar: 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f58adfd5.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f5d75bb3.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SCPESM', 'weight_grams' => 500, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 32]],
            ],
            [
                'name' => 'Scoop Es Batu Kecil',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Scoop / Sekop Es Batu ukuran Kecil (8 Inch) berbahan Stainless Steel yang praktis untuk mengambil es batu.\n\nSpesifikasi:\n- Ukuran: 8 Inch (Small)\n- Panjang Sekop: 11 cm | Panjang Gagang: 8.5 cm | Lebar: 7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f773bfd2.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f802ecc6.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SCPESS', 'weight_grams' => 500, 'buy_price' => 10428, 'sell_price' => 15000, 'stock_qty' => 29]],
            ],
            [
                'name' => 'Scoop Es Batu Besar',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Scoop / Sekop Es Batu ukuran Besar (10 Inch) berbahan Stainless Steel untuk mengambil es batu dalam jumlah banyak dengan cepat.\n\nSpesifikasi:\n- Ukuran: 10 Inch (Large)\n- Panjang Sekop: 15 cm | Panjang Gagang: 9.5 cm | Lebar: 10 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25f9cb75dc.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e25fa10872c.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SCPESL', 'weight_grams' => 500, 'buy_price' => 14135, 'sell_price' => 25000, 'stock_qty' => 23]],
            ],
            [
                'name' => 'Saringan Shaker Coctail Shaker Silver dan Gold',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Saringan Cocktail Shaker (Hawthorne Strainer) berbahan Stainless Steel 304 untuk menyaring es dan potongan buah saat menuang minuman dari shaker.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter Strainer: 9.5 cm | Panjang Total: 21 cm | Panjang Gagang: 12 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e260695a639.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e260700c8bc.jpg',
                ],
                'variants' => [
                    ['label' => 'Silver', 'sku' => '7CHXCVSV-0', 'weight_grams' => 500, 'buy_price' => 25000, 'sell_price' => 35000, 'stock_qty' => 10],
                    ['label' => 'Gold', 'sku' => '7CHXCVSV-1', 'weight_grams' => 500, 'buy_price' => 25000, 'sell_price' => 35000, 'stock_qty' => 7],
                ],
            ],
            [
                'name' => 'Saringan Shaker Coctail Shaker Rich Colour',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Saringan Cocktail Shaker Rich Colour berbahan Stainless Steel 304 dengan pilihan warna electroplating yang elegan.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter Strainer: 9.5 cm | Panjang Total: 21 cm | Panjang Gagang: 12 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e260bfbf23e.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e260c372b44.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e260c7517ca.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '234232-0', 'weight_grams' => 500, 'buy_price' => 46000, 'sell_price' => 60000, 'stock_qty' => 10],
                    ['label' => 'Gold', 'sku' => '234232-1', 'weight_grams' => 500, 'buy_price' => 43777, 'sell_price' => 60000, 'stock_qty' => 18],
                    ['label' => 'Rose Gold', 'sku' => '234232-2', 'weight_grams' => 500, 'buy_price' => 41000, 'sell_price' => 60000, 'stock_qty' => 0],
                    ['label' => 'Rainbow', 'sku' => '234232-3', 'weight_grams' => 500, 'buy_price' => 41000, 'sell_price' => 60000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Saringan Cocktail Stainer Kerucut Rich Colour',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Mesh Strainer Cocktail model kerucut berbahan Solid 304 Stainless Steel dengan finishing mirror polished dan lapisan warna electroplating anti luntur untuk menyaring minuman lebih halus.\n\nSpesifikasi:\n- Material: 304 Stainless Steel\n- Panjang: 23 cm | Lebar Saringan: 7.8 cm | Lebar Gagang: 2.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26200b9eae.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2620640d96.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2620654829.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '63463463-0', 'weight_grams' => 500, 'buy_price' => 30000, 'sell_price' => 50000, 'stock_qty' => 7],
                    ['label' => 'Gold', 'sku' => '63463463-1', 'weight_grams' => 500, 'buy_price' => 30000, 'sell_price' => 50000, 'stock_qty' => 4],
                    ['label' => 'Rose Gold', 'sku' => '63463463-2', 'weight_grams' => 500, 'buy_price' => 30000, 'sell_price' => 50000, 'stock_qty' => 8],
                ],
            ],
            [
                'name' => 'Long Tweez Bar',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Long Tweezer Bar / Pinset Barista berbahan Stainless Steel tebal panjang 25 cm untuk menata garnish minuman dan makanan dengan higienis.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32ecc6a7d8.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e32ed083a92.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '45445', 'weight_grams' => 200, 'buy_price' => 15000, 'sell_price' => 25000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Long Bar Spoon Rich Colour 40 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Long Bar Spoon Rich Colour panjang 40 cm berbahan Stainless Steel 304 untuk mengaduk mocktail, cocktail, dan minuman berlapis di gelas tinggi.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Panjang: 40 cm | Kepala Sendok: 4.5 x 3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33ecd35b83.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33ed1f3440.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKELRG', 'weight_grams' => 200, 'buy_price' => 27000, 'sell_price' => 35000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'Long Bar Spoon Rich Colour 30 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Long Bar Spoon Rich Colour panjang 30 cm berbahan Stainless Steel 304 untuk mengaduk minuman di bar.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Panjang: 30 cm | Kepala Sendok: 5.1 x 3.1 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33f0cc9bab.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33f115d861.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKGFRG', 'weight_grams' => 200, 'buy_price' => 25000, 'sell_price' => 30000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'Long Bar Spoon 50 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Bar Spoon 50 cm bentuk spiral dengan ujung teardrop untuk kestabilan putaran yang presisi saat mengaduk minuman di mixing glass tinggi.\n\nSpesifikasi:\n- Dimensi: 50 x 3 x 0.5 cm | Berat: 50 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33f5df227a.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33f619fed3.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'LNGBR50', 'weight_grams' => 200, 'buy_price' => 26000, 'sell_price' => 35000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Long Bar Spoon 40 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Long Bar Spoon 40 cm berbahan Stainless Steel untuk mengaduk es kopi, sirup, dan cocktail di gelas tinggi.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Panjang: 40 cm | Kepala Sendok: 3 x 2 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33fc01d038.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e33fc5ac86a.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKHWSV', 'weight_grams' => 200, 'buy_price' => 15250, 'sell_price' => 25000, 'stock_qty' => 31]],
            ],
            [
                'name' => 'Long Bar Spoon 32 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Long Bar Spoon 32 cm berbahan Stainless Steel yang kokoh untuk mengaduk minuman kopi, teh, dan mocktail.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e340027eaa3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e340070cee1.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'LNGBR32', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 59]],
            ],
            [
                'name' => 'Long Bar Spoon 26 cm',
                'brand' => 'No Brand',
                'cat' => 'spoon',
                'description' => "Long Bar Spoon 26 cm berbahan Stainless Steel untuk mengaduk minuman di gelas standar kafe.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3401c121e2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e340200d3bf.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'LNGBR26', 'weight_grams' => 200, 'buy_price' => 6500, 'sell_price' => 12000, 'stock_qty' => 52]],
            ],
            [
                'name' => 'Jigger Stainless 30/50',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Stainless Steel 304 kapasitas 30 ml / 50 ml untuk menakar sirup, gula cair, dan espresso dengan presisi.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f74615edf18.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f7461befeb0.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHZE3SV', 'weight_grams' => 200, 'buy_price' => 15900, 'sell_price' => 25000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Jigger Stainless 20/40',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Stainless Steel 304 kapasitas 20 ml / 40 ml untuk menakar sirup, susu, dan bahan minuman secara konsisten.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Tinggi: ±8.1 cm | Diameter Mulut Cup: 3.5 cm (20 ml) & 4.1 cm (40 ml)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45fef1f9a4.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45ff3641ad.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKHCSV', 'weight_grams' => 200, 'buy_price' => 11710, 'sell_price' => 20000, 'stock_qty' => 36]],
            ],
            [
                'name' => 'Jigger Stainless 15/30',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Stainless Steel kapasitas 15 ml / 30 ml untuk takaran sirup dan espresso di bar kopi.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Tinggi: 6.7 cm | Diameter Mulut Cup: 3.7 cm (15 ml) & 4.1 cm (30 ml)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4603220fb9.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHKHFSV', 'weight_grams' => 200, 'buy_price' => 8000, 'sell_price' => 15000, 'stock_qty' => 42]],
            ],
            [
                'name' => 'Jigger Bar 3in1 75ml',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Bar 3-in-1 kapasitas 75 ml berbahan Stainless Steel 304 dengan 3 satuan ukur sekaligus (ml, oz, dan Tbsp).\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Dimensi: Diameter Atas 5.5 cm, Bawah 4.5 cm, Tinggi 7 cm\n- Satuan Ukur: ml (15/20/30/45/60/75), oz (0.5 - 2.5), Tbsp (1 - 5)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e460af87c90.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e460b5609b0.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHZFDBK', 'weight_grams' => 200, 'buy_price' => 33000, 'sell_price' => 50000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Jigger Acrylic 20/40 ml',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Acrylic / PC Resin transparan kapasitas 20 ml & 40 ml dengan skala ukur yang jelas dan mudah dibaca.\n\nSpesifikasi:\n- Material: PC Resin | Kapasitas: 20 cc & 40 cc\n- Dimensi: Tinggi 10.6 cm, Diameter Mulut 4.3 cm (20 ml) & 4.8 cm (40 ml)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e460e7d3823.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e460eb4501f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT0UTP', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 17000, 'stock_qty' => 53]],
            ],
            [
                'name' => 'Jigger Acrylic 10/20 ml',
                'brand' => 'One Two Cups',
                'cat' => 'jigger',
                'description' => "Jigger Acrylic / PC Resin transparan kapasitas 10 ml & 20 ml untuk menakar sirup dan perasa minuman.\n\nSpesifikasi:\n- Material: PC Resin | Kapasitas: 10 cc & 20 cc\n- Dimensi: Tinggi 8.8 cm, Diameter Mulut 4.3 cm (10 ml) & 4 cm (20 ml)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4611f05b11.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4612295006.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHT0TTP', 'weight_grams' => 200, 'buy_price' => 6000, 'sell_price' => 15000, 'stock_qty' => 50]],
            ],
            [
                'name' => 'Ice Crusher Muddler',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Ice Crusher Muddler untuk menghancurkan es batu, buah, maupun daun mint saat meracik mojito dan mocktail.\n\nSpesifikasi:\n- Material: Stainless Steel & Plastik\n- Panjang: 22 cm | Diameter Kepala: 4 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e464ac02a5f.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e464af4378e.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX33SV', 'weight_grams' => 200, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Ice Breaker Batu Es',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Ice Pick Crusher Stainless dengan gagang kayu untuk menusuk, memecah, dan menghancurkan balok es batu (ujung belakang stainless steel juga dapat digunakan untuk memukul es).",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e464e823762.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e464ec3df6b.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BRKICE', 'weight_grams' => 200, 'buy_price' => 8000, 'sell_price' => 15000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Corkscrew Wine Opener Pembuka tutup botol Reguler',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Corkscrew Wine Opener Reguler berbahan Stainless Steel panjang 12 cm untuk membuka botol wine dan tutup botol dengan praktis.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e8fb1d508.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e901521c7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e9015edf1.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHZNQBK', 'weight_grams' => 200, 'buy_price' => 6000, 'sell_price' => 15000, 'stock_qty' => 22]],
            ],
            [
                'name' => 'Corkscrew Wine Opener Kayu Premium',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Corkscrew Wine Opener Kayu Premium berbahan Stainless Steel dan Kayu dengan pisau foil dan pembuka gabus.\n\nSpesifikasi:\n- Material: Stainless Steel & Kayu\n- Dimensi: Terlipat 12.3 x 1.5 cm, Terbuka 18.3 x 1.5 cm | Pisau ±3.5 cm | Cork ±6.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b64a188ec.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b64edeea6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHZN8BR', 'weight_grams' => 200, 'buy_price' => 31000, 'sell_price' => 40000, 'stock_qty' => 24]],
            ],
            [
                'name' => 'Capitan Es Batu',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Capitan / Jepitan Es Batu (Ice Tong) berbahan Stainless Steel tebal yang kuat untuk mengambil es batu maupun makanan.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Lebar Capitan: 1.5 cm | Panjang Gagang: 15 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fc202a566.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fc23c021d.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '325342436', 'weight_grams' => 200, 'buy_price' => 2400, 'sell_price' => 5000, 'stock_qty' => 41]],
            ],
            [
                'name' => 'Bottle Pump Syrup Polos',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Bottle Pump Syrup Polos Food Grade dengan takaran ±8 ml per pump, lengkap dengan selang pipa 21 cm (panjang total ±32 cm).",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e0aebee2b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e0b517f6a.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '4353456-0', 'weight_grams' => 200, 'buy_price' => 9000, 'sell_price' => 15000, 'stock_qty' => 86],
                    ['label' => 'Putih', 'sku' => '4353456-1', 'weight_grams' => 200, 'buy_price' => 9000, 'sell_price' => 15000, 'stock_qty' => 86],
                ],
            ],
            [
                'name' => 'Bottle Pump Syrup Drat/Ulir',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Bottle Pump Syrup model drat/ulir (Neck 28) dengan takaran ±10 ml per pump, lengkap dengan nozzle pump dan selang ±19 cm (total tinggi terpasang ±36.5 cm open / ±31.5 cm lock).",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e10ddc83b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e11398f58.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e113c8719.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'PUMPDR-0', 'weight_grams' => 200, 'buy_price' => 13000, 'sell_price' => 30000, 'stock_qty' => 78],
                    ['label' => 'Putih', 'sku' => 'PUMPDR-1', 'weight_grams' => 200, 'buy_price' => 13000, 'sell_price' => 30000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Alat Peras Lemon / Lemon Squeezer',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Alat Peras Lemon / Jeruk Nipis berbahan Stainless Steel anti karat yang kuat dan praktis digunakan untuk meracik minuman segar.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c1f6ed494.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c1fb5faa4.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '3242345234', 'weight_grams' => 200, 'buy_price' => 12500, 'sell_price' => 15000, 'stock_qty' => 20]],
            ],
            [
                'name' => 'AFFORANY Soda Maker 1 Lt',
                'brand' => 'No Brand',
                'cat' => 'cream_soda',
                'description' => "AFFORANY Soda Maker kapasitas 1 Liter berbahan Aluminium dan PP untuk membuat air soda segar secara instan di kafe maupun rumah.\n\nSpesifikasi:\n- Material: Aluminium & PP | Kapasitas: 1 Liter\n- Dimensi: Diameter Botol 9.5 cm, Tinggi Botol 24.5 cm, Tinggi Total 32.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c0eb44572.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c0f0b217f.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX4BSV', 'weight_grams' => 2000, 'buy_price' => 240000, 'sell_price' => 320000, 'stock_qty' => 5]],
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
                // Gunakan sku sebagai key agar jika SKU sudah pernah ada di produk lama (mis. Jigger),
                // ID varian tetap terjaga dan dipindahkan ke produk baru tanpa melanggar unique SKU.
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
