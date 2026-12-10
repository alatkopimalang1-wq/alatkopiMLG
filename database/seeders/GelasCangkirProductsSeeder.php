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

class GelasCangkirProductsSeeder extends Seeder
{
    public function run(): void
    {
        $gelasCangkir = Category::where('slug', 'gelas-cangkir')->first()
            ?? Category::create(['name' => ['id' => 'Gelas & Cangkir', 'en' => 'Gelas & Cangkir'], 'slug' => 'gelas-cangkir', 'parent_id' => null]);

        $gelasDirty = Category::where('slug', 'gelas-dirty')->first()
            ?? Category::create(['name' => ['id' => 'Gelas Dirty', 'en' => 'Gelas Dirty'], 'slug' => 'gelas-dirty', 'parent_id' => $gelasCangkir->id]);

        $gelasLainnya = Category::where('slug', 'gelas-lainnya')->first()
            ?? Category::create(['name' => ['id' => 'Gelas Lainnya', 'en' => 'Gelas Lainnya'], 'slug' => 'gelas-lainnya', 'parent_id' => $gelasCangkir->id]);

        $gelasMocktail = Category::where('slug', 'gelas-mocktail')->first()
            ?? Category::create(['name' => ['id' => 'Gelas Mocktail', 'en' => 'Gelas Mocktail'], 'slug' => 'gelas-mocktail', 'parent_id' => $gelasCangkir->id]);

        $pitcher = Category::where('slug', 'pitcher')->first()
            ?? Category::create(['name' => ['id' => 'Pitcher', 'en' => 'Pitcher'], 'slug' => 'pitcher', 'parent_id' => $gelasCangkir->id]);

        $cangkirCappucino = Category::where('slug', 'cangkir-cappucino')->first()
            ?? Category::create(['name' => ['id' => 'Cangkir Cappucino', 'en' => 'Cangkir Cappucino'], 'slug' => 'cangkir-cappucino', 'parent_id' => $gelasCangkir->id]);

        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $aksesorisManualBrew = Category::where('slug', 'aksesoris-manual-brew')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Manual Brew', 'en' => 'Aksesoris Manual Brew'], 'slug' => 'aksesoris-manual-brew', 'parent_id' => $coffeeTools->id]);

        $catMap = [
            'dirty' => [$gelasCangkir->id, $gelasDirty->id],
            'lainnya' => [$gelasCangkir->id, $gelasLainnya->id],
            'mocktail' => [$gelasCangkir->id, $gelasMocktail->id],
            'pitcher' => [$gelasCangkir->id, $pitcher->id],
            'cappucino' => [$gelasCangkir->id, $cangkirCappucino->id],
            'manual_brew' => [$coffeeTools->id, $aksesorisManualBrew->id],
        ];

        $products = [
            [
                'name' => 'Dirty Latte Glass 200ml Multicolor',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 200ml Multicolor berbahan kaca tebal 3 mm yang ideal untuk penyajian dirty latte dan iced coffee.\n\nSpesifikasi:\n- Material: Kaca\n- Kapasitas: 200 ml\n- Dimensi: Diameter Atas ±8.8 cm, Diameter Bawah ±5.4 cm, Tinggi ±8.5 cm, Ketebalan ±3 mm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f153bf3773.png'],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5SMC', 'weight_grams' => 600, 'buy_price' => 23000, 'sell_price' => 33000, 'stock_qty' => 36]],
            ],
            [
                'name' => 'Zlate Gelas Stainless Steel Korea Single Wall Glass 300ml - Z-03',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Zlate Gelas Stainless Steel Korea Single Wall 300ml (Z-03) berbahan Stainless Steel 304 yang kokoh dan tahan lama.\n\nSpesifikasi:\n- Isi: 300 ml\n- Material: Stainless Steel 304\n- Dimensi: Diameter Mulut 8.3 cm, Diameter Alas 5.6 cm, Tinggi 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4d6cdc889.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4d70a2468.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6adc4d70d2b77.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKUUSV', 'weight_grams' => 600, 'buy_price' => 13000, 'sell_price' => 20000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'Muranee Gelas Kaca Clear polos 240 ml Dan 300ml',
                'brand' => 'Muranee',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Clear Polos Muranee dengan desain minimalis dan jernih, cocok untuk penyajian kopi susu, es kopi, maupun minuman kafe lainnya. Tersedia dalam varian 240 ml dan 300 ml.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad790d8be5b0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad790d8cca30.jpeg',
                ],
                'variants' => [
                    ['label' => '240 ML', 'sku' => 'GLS240', 'weight_grams' => 600, 'buy_price' => 11500, 'sell_price' => 20000, 'stock_qty' => 23],
                    ['label' => '300 ML', 'sku' => 'GLS300', 'weight_grams' => 600, 'buy_price' => 13500, 'sell_price' => 25000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Dirty Latte Glass 200ml Grey',
                'brand' => 'Muranee',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 200ml warna Grey dari Muranee dengan kaca tebal ±3 mm untuk tampilan penyajian dirty latte yang elegan.\n\nSpesifikasi:\n- Material: Kaca\n- Kapasitas: 200 ml\n- Dimensi: Diameter Atas ±8.8 cm, Diameter Bawah ±5.4 cm, Tinggi ±8.5 cm, Ketebalan ±3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a904c8391640.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a904c85c3a58.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'drtgy200', 'weight_grams' => 600, 'buy_price' => 17500, 'sell_price' => 28000, 'stock_qty' => 24]],
            ],
            [
                'name' => 'Dirty Latte Glass 160ml Grey',
                'brand' => 'Muranee',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 160ml warna Grey dari Muranee dengan kaca tebal ±3 mm untuk sajian dirty latte dan piccolo.\n\nSpesifikasi:\n- Material: Kaca\n- Kapasitas: 160 ml\n- Dimensi: Diameter Atas ±8.3 cm, Diameter Bawah ±5 cm, Tinggi ±7.9 cm, Ketebalan ±3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a904beb311d3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a904bee3f706.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'DRTGRY160', 'weight_grams' => 600, 'buy_price' => 16500, 'sell_price' => 25000, 'stock_qty' => 25]],
            ],
            [
                'name' => 'Dirty Latte Glass 160ml Multicolor',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 160ml Multicolor berbahan kaca tebal ±3 mm untuk penyajian dirty latte yang estetik.\n\nSpesifikasi:\n- Material: Kaca\n- Kapasitas: 160 ml\n- Dimensi: Diameter Atas ±8.3 cm, Diameter Bawah ±5 cm, Tinggi ±7.9 cm, Ketebalan ±3 mm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a8f153bf3773.png'],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5YMC', 'weight_grams' => 600, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 30]],
            ],
            [
                'name' => 'Gelas Whisky Cocktail Japanese Style Rock Glass 400ml - CV4 - Transparent',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Whisky Cocktail Japanese Style Rock Glass 400ml (CV4) berbahan kaca kristal jernih untuk mocktail, cocktail, dan kopi dingin.\n\nSpesifikasi:\n- Isi: 400 ml / 13.5 fl. oz\n- Material: Kaca Kristal\n- Dimensi: Diameter Mulut 8 cm, Diameter Alas 8 cm, Tinggi 9 cm, Tebal Dinding 1 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a72c13a48ae4.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a72c13ed5967.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a72c13f25278.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK6RTP', 'weight_grams' => 600, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'One Two Cups Gelas Kaca Aesthetic Kopi Teh Chinese Style Glass 300 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "One Two Cups Gelas Kaca Aesthetic Chinese Style 300ml dengan kombinasi kaca borosilikat dan aksen kayu walnut.\n\nSpesifikasi:\n- Isi: 300 ml\n- Material: Kaca Borosilikat dan Kayu Walnut\n- Dimensi: Diameter Atas 7.5 cm, Diameter Alas 6 cm, Tinggi 9.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a86af92fc2.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a86bea7a6f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a86bebae37.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTX9TP', 'weight_grams' => 600, 'buy_price' => 24500, 'sell_price' => 30000, 'stock_qty' => 14]],
            ],
            [
                'name' => 'CITINOVA GLASS ALE KALENG 470 ML',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Citinova Glass Ale Kaleng 470 ml dengan desain unik menyerupai kaleng minuman, kaca tebal berkilau, aman untuk air panas/dingin serta mesin cuci piring.\n\nSpesifikasi:\n- Kapasitas: 470 ml (16.5 oz)\n- Tinggi: 13.4 cm | Lebar: 7.6 cm\n- Standar Kualitas: ISO 7086-2:2000 & ISO 9001:2015",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055b8dbd011.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055b9525da2.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055b9518cb9.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055b952e901.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CTNVALE470', 'weight_grams' => 600, 'buy_price' => 7500, 'sell_price' => 13000, 'stock_qty' => 11]],
            ],
            [
                'name' => 'CITINOVA GLASS LOV 360 ML',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Citinova Glass Lov 360 ml berbahan kaca jernih berkualitas tinggi, cocok untuk sajian kopi dingin, teh, maupun jamuan tamu.\n\nSpesifikasi:\n- Volume: 360 ml\n- Tinggi: 13.2 cm | Lebar: 7.2 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c53e2692.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c572ae9b.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CTNVLV360', 'weight_grams' => 600, 'buy_price' => 8200, 'sell_price' => 13000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'CITINOVA Gelas Tuscany 17OZ / 360 ml',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Citinova Tuscany dengan desain praktis dan kaca berkilau.\n\nSpesifikasi:\n- Kapasitas: 475 ml (17 oz)\n- Tinggi: 10.2 cm | Lebar: 9.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c9449679.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c9966635.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c997e812.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a055c99691ff.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CTNVTSCNY500', 'weight_grams' => 600, 'buy_price' => 8200, 'sell_price' => 13000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'SHANG SI XIANG Gelas Anggur Bordeaux Wine Glass 650ml - XR103',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Anggur Bordeaux Wine Glass 650ml (XR103) berbahan kaca bening elegan untuk wine, mocktail, maupun cold brew.\n\nSpesifikasi:\n- Isi: 650 ml / 21.9 oz\n- Material: Kaca\n- Dimensi: Diameter Mulut 7.5 cm, Diameter Dasar 10.5 cm, Diameter Alas 8.9 cm, Tinggi 26 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016d3e581b8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016d4229d0b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a016d422f82e.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA0VTP', 'weight_grams' => 600, 'buy_price' => 63000, 'sell_price' => 95000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Gelas Keramik Kopi Teh Vintage Japanese Ceramic Cup 200ml - FB014',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Keramik Kopi & Teh Vintage Japanese Style (FB014) kapasitas 200 ml untuk sajian minuman panas maupun dingin.\n\nSpesifikasi:\n- Isi: 200 ml / 6.7 oz\n- Material: Keramik\n- Dimensi: Diameter Mulut ±7 cm, Diameter Badan ±8 cm, Tinggi ±6.5 cm\n- Desain: Vintage Japanese / Minimalis",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed3aa88635.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed3af9ca2e.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed3b014de3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed3b019ce6.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69fed3b01f35c.jpg',
                ],
                'variants' => [
                    ['label' => 'Black-White', 'sku' => '7CHKVSBV', 'weight_grams' => 600, 'buy_price' => 27000, 'sell_price' => 35000, 'stock_qty' => 11],
                    ['label' => 'Brown-White', 'sku' => '7CHKVSBR', 'weight_grams' => 600, 'buy_price' => 25500, 'sell_price' => 35000, 'stock_qty' => 0],
                    ['label' => 'Green-White', 'sku' => '7CHKVSWG', 'weight_grams' => 600, 'buy_price' => 25666, 'sell_price' => 35000, 'stock_qty' => 15],
                    ['label' => 'Pink-White', 'sku' => '7CHKVSWK', 'weight_grams' => 600, 'buy_price' => 26250, 'sell_price' => 35000, 'stock_qty' => 15],
                    ['label' => 'Blue-White', 'sku' => '7CHKVSET', 'weight_grams' => 600, 'buy_price' => 25500, 'sell_price' => 35000, 'stock_qty' => 11],
                ],
            ],
            [
                'name' => 'One Two Cups Gelas Whisky Cocktail Old Fashion Rock Glass 300ml - CG03 - Transparent',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "One Two Cups Gelas Whisky Cocktail Old Fashion Rock Glass 300ml (CG03) berbahan kaca transparan tebal untuk sajian mocktail, cocktail, maupun es kopi.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f73fdd7c9c1.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK5ETP', 'weight_grams' => 600, 'buy_price' => 11000, 'sell_price' => 25000, 'stock_qty' => 11]],
            ],
            [
                'name' => 'One Two Cups Teko Teh Kaca Saringan Portable with 2 Glass 350ml - TP-762 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "One Two Cups Teko Teh Kaca Saringan Portable (TP-762) lengkap dengan 2 gelas dan tas penyimpanan untuk menyeduh teh saat traveling.\n\nSpesifikasi:\n- Isi: 350 ml | Material: Kaca Borosilikat 3.3 (Gravity Tea Infuser)\n- Dimensi Gelas: 6.5 x 6.5 x 4.5 cm | Pembuat Teh: 7 x 7 x 8.5 cm\n- Dimensi Keseluruhan: 7 x 7 x 13.5 cm | Tas: 8.5 x 7.5 x 16.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f57f57b82fc.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f57f5c5c22e.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f57f5c60c94.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f57f5c68173.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXUPBK', 'weight_grams' => 600, 'buy_price' => 60000, 'sell_price' => 110000, 'stock_qty' => 8]],
            ],
            [
                'name' => 'K-Locke Gelas Keramik Kopi Teh Japanese Style Ceramic Cup 200ml Jade - KL2 - Black/Brown',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "K-Locke Gelas Keramik Kopi Teh Japanese Style 200ml Jade (KL2) berwarna Black/Brown yang estetik dan tahan panas.\n\nSpesifikasi:\n- Isi: 200 ml / 6.7 oz\n- Material: Keramik\n- Dimensi: Diameter Mulut 7.5 cm, Diameter Alas 4.5 cm, Tinggi 7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef5cc2e9579.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef5cc8b9df5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef5cc8c6af6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK3JKN', 'weight_grams' => 600, 'buy_price' => 18000, 'sell_price' => 25000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'K-Locke Gelas Keramik Kopi Teh Japanese Style Ceramic Cup 200ml Ancient - KL2 - Black',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "K-Locke Gelas Keramik Kopi Teh Japanese Style 200ml Ancient (KL2) dengan desain minimalis khas Jepang, terbuat dari keramik berkualitas yang tahan suhu panas maupun dingin.\n\nSpesifikasi:\n- Kapasitas: 200 ml\n- Material: Keramik Berkualitas\n- Cocok untuk teh panas, kopi hitam, maupun minuman dingin di rumah dan kafe",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef2386d2d4b.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef238724a7c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69ef238725240.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK3IBK', 'weight_grams' => 600, 'buy_price' => 18142, 'sell_price' => 25000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'Gelas Whisky Cocktail Old Fashioned Rock Glass 300ml - CG3',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Whisky Cocktail Old Fashioned Rock Glass 300ml (CG3) dengan ukiran diamond dan bunga artistik pada bodi kaca berkualitas tinggi.\n\nSpesifikasi:\n- Isi: 300 ml | Material: Kaca\n- Dimensi: Diameter Alas 7.5 cm, Diameter Mulut 8.3 cm, Tinggi 9.8 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69dfafa837b3d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69dfafac65404.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69dfafac67ed5.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK5ATP', 'weight_grams' => 600, 'buy_price' => 15000, 'sell_price' => 25000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'YUJING Gelas Whisky Crystal Old-Fashioned Rock Glass 280 ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "YUJING Gelas Whisky Crystal Old-Fashioned Rock Glass kapasitas 280 ml dengan desain kristal klasik untuk penyajian mocktail, cocktail, dan es kopi.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1ddde0d90d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1dde88b20a.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK58TP', 'weight_grams' => 600, 'buy_price' => 14208, 'sell_price' => 30000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'SENGEN Gelas Whisky Cocktail Japanese Mt. Asama Rock Glass 200ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "SENGEN Gelas Whisky Cocktail Japanese Mt. Asama Rock Glass 200ml berbahan kaca kristal dengan dasar gelas berpola gunung.\n\nSpesifikasi:\n- Isi: 200 ml | Material: Kaca Kristal\n- Dimensi: Diameter 8 cm, Tinggi 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2623a21c8c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e262400ccf9.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2624019cc6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA43TP', 'weight_grams' => 600, 'buy_price' => 13461, 'sell_price' => 25000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'QIXAN Gelas Kaca Aesthetic Kopi Teh Chinese Style Glass 260 ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "QIXAN Gelas Pitcher Teh / Kopi Borosilikat 260ml (XZ-260) dengan pegangan kayu walnut yang estetik.\n\nSpesifikasi:\n- Isi: 260 ml | Material: Kaca Borosilikat & Kayu Walnut\n- Dimensi: Diameter Atas 8.3 cm, Diameter Alas 4 cm, Tinggi 10 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e265b689fd3.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a848b20202.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a848b277e7.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHTXATP', 'weight_grams' => 600, 'buy_price' => 22222, 'sell_price' => 30000, 'stock_qty' => 17]],
            ],
            [
                'name' => 'Pitcher Kaca vacum 650 ml',
                'brand' => 'One Two Cups',
                'cat' => 'pitcher',
                'description' => "Pitcher Kaca Borosilikat kapasitas 650 ml dengan tutup spout kayu dan silikon.\n\nSpesifikasi:\n- Material: Kaca Borosilikat, Tutup Spout Kayu & Silikon\n- Dimensi: Diameter Mulut 5.8 cm, Diameter Alas 9.5 cm, Corong 2 cm, Tinggi 20 cm, Tebal Kaca ±2 mm\n- Kapasitas: 650 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fcbeba49c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fcc33a1d0.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAJNTP', 'weight_grams' => 600, 'buy_price' => 55000, 'sell_price' => 90000, 'stock_qty' => 6]],
            ],
            [
                'name' => 'Pitcher Kaca Tahan Panas Api Water Jug 2.2L',
                'brand' => 'One Two Cups',
                'cat' => 'pitcher',
                'description' => "Pitcher / Water Jug Kaca Borosilikat tahan panas kapasitas besar 2.2 Liter dengan tutup Stainless Steel 304.\n\nSpesifikasi:\n- Material: Teko Kaca Borosilikat, Tutup Stainless Steel 304 & Silikon\n- Dimensi: Diameter Bodi Bawah 12.7 cm, Mulut 8 cm, Tutup 9.3 cm, Tinggi Total 23.5 cm, Tebal 2 mm\n- Kapasitas: 2.2 Liter",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fd15e60fe.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fd1d6119f.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHX09TP', 'weight_grams' => 600, 'buy_price' => 60000, 'sell_price' => 160000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'PAYGI Gelas Japanese Style Glass Wood Sleeve 350 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "PAYGI Gelas Kaca Borosilikat Japanese Style 350 ml dilengkapi sleeve kayu agar nyaman digenggam saat menyajikan minuman panas.\n\nSpesifikasi:\n- Isi: 350 ml | Material: Kaca Borosilikat & Sleeve Kayu\n- Dimensi: Diameter Mulut 7 cm, Diameter Alas 7 cm, Tinggi 10.3 cm, Ketebalan 0.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e309c01d2a0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e309c942577.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a8f4d58e35.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKPHTP', 'weight_grams' => 600, 'buy_price' => 24000, 'sell_price' => 30000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'K-Locke Gelas Keramik Japanese Cup 200 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "K-Locke Gelas Keramik Japanese Cup 200 ml tersedia dalam varian White Brown dan Black White.\n\nSpesifikasi:\n- Isi: 200 ml / 6.7 oz | Material: Keramik\n- Dimensi: Diameter Mulut 7.5 cm, Diameter Alas 4.5 cm, Tinggi 7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45dc6dc016.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45dcf12761.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45dcfc355b.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45dcfee49d.jpg',
                ],
                'variants' => [
                    ['label' => 'White Brown', 'sku' => '7RHK3HOH', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 17],
                    ['label' => 'Black White', 'sku' => '7RHK3HBV', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 17],
                ],
            ],
            [
                'name' => 'HMLOVE Teko Teh Kaca Tahan Panas dengan Saringan Glass Teapot 480ml',
                'brand' => 'One Two Cups',
                'cat' => 'pitcher',
                'description' => "HMLOVE Teko Teh Kaca Borosilikat tahan panas (-20 °C hingga 130 °C) kapasitas 480 ml lengkap dengan saringan kaca.\n\nSpesifikasi:\n- Material: Kaca Borosilikat & Kayu | Isi: 480 ml\n- Dimensi Teko: Mulut 8 cm, Alas 9.7 cm, Panjang dengan Gagang ±15.5 cm, Tinggi 10.5 cm, Tebal 2 mm\n- Dimensi Filter: Mulut 8 cm, Diameter 5.8 cm, Tinggi 8.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46dc9502e8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46dcd74d61.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK4TTP', 'weight_grams' => 600, 'buy_price' => 90000, 'sell_price' => 150000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Gulsoo Gelas Japanese Vintage 300 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gulsoo Gelas Keramik Japanese Vintage kapasitas 300 ml (10 oz) dengan pilihan warna natural.\n\nSpesifikasi:\n- Isi: 300 ml / 10 oz | Material: Keramik\n- Dimensi: Diameter Mulut ±7.5 cm, Diameter Alas ±7.4 cm, Tinggi ±10.6 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46e2e80c72.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46e3543d85.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46e3586ad6.jpg',
                ],
                'variants' => [
                    ['label' => 'White', 'sku' => '7CHKT3WH', 'weight_grams' => 600, 'buy_price' => 29000, 'sell_price' => 35000, 'stock_qty' => 14],
                    ['label' => 'Brown', 'sku' => '7CHKT3BR', 'weight_grams' => 600, 'buy_price' => 29000, 'sell_price' => 35000, 'stock_qty' => 9],
                    ['label' => 'Olive Green', 'sku' => '7CHKT3GR', 'weight_grams' => 600, 'buy_price' => 25877, 'sell_price' => 35000, 'stock_qty' => 9],
                    ['label' => 'Ash Grey', 'sku' => '7CHKT3GY', 'weight_grams' => 600, 'buy_price' => 22000, 'sell_price' => 35000, 'stock_qty' => 11],
                ],
            ],
            [
                'name' => 'Gulsoo Gelas Japanese Vintage 180 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gulsoo Gelas Keramik Japanese Vintage kapasitas 180 ml (6 oz) cocok untuk sajian latte, flat white, atau teh hangat.\n\nSpesifikasi:\n- Isi: 180 ml / 6 oz | Material: Keramik\n- Dimensi: Diameter Mulut ±7.2 cm, Diameter Alas ±7.1 cm, Tinggi ±7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46eb04d321.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46eb76d26d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46ebc0782f.png',
                ],
                'variants' => [
                    ['label' => 'White', 'sku' => '7CHKT4WH', 'weight_grams' => 600, 'buy_price' => 20857, 'sell_price' => 25000, 'stock_qty' => 19],
                    ['label' => 'Brown', 'sku' => '7CHKT4BR', 'weight_grams' => 600, 'buy_price' => 21269, 'sell_price' => 25000, 'stock_qty' => 18],
                    ['label' => 'Olive Green', 'sku' => '7CHKT4BZ', 'weight_grams' => 600, 'buy_price' => 18000, 'sell_price' => 25000, 'stock_qty' => 0],
                    ['label' => 'Ash Grey', 'sku' => '7CHKT4GY', 'weight_grams' => 600, 'buy_price' => 20773, 'sell_price' => 25000, 'stock_qty' => 10],
                ],
            ],
            [
                'name' => 'Gelas Whisky Cocktail Old Fashion Rock Glass 280ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Whisky Cocktail Old Fashion Rock Glass kapasitas 280 ml berbahan kaca tebal dan elegan.\n\nSpesifikasi:\n- Isi: 280 ml / 9.4 oz | Material: Kaca\n- Dimensi: Diameter Alas 8 cm, Diameter Mulut 8.4 cm, Tinggi 9.2 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4acd27912a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4acd5ea3fb.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAMYTP', 'weight_grams' => 600, 'buy_price' => 16194, 'sell_price' => 25000, 'stock_qty' => 17]],
            ],
            [
                'name' => 'Gelas Whisky Cocktail Old Fashion Highball Glass 370 ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Whisky Cocktail Highball Glass kapasitas 370 ml berbahan kaca kristal untuk sajian mocktail, soda, maupun es kopi.\n\nSpesifikasi:\n- Isi: 370 ml / 12.5 oz | Material: Kaca Kristal\n- Dimensi: Diameter Alas 7 cm, Diameter Mulut 7.7 cm, Tinggi 15 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ad004d351.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4ad03749d3.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK0YTP', 'weight_grams' => 600, 'buy_price' => 18000, 'sell_price' => 30000, 'stock_qty' => 20]],
            ],
            [
                'name' => 'Gelas Sunflower 360 ML',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Sunflower kapasitas 360 ml dengan desain kelopak bunga yang estetik untuk kopi susu dan minuman dingin.\n\nSpesifikasi:\n- Isi: 360 ml / 12.17 oz | Material: Kaca\n- Dimensi: Diameter Mulut ±7.7 cm, Diameter Alas ±6.2 cm, Tinggi ±12.5 cm, Ketebalan 0.35 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b35b6c323.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b35f3a520.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAMUTP', 'weight_grams' => 600, 'buy_price' => 13000, 'sell_price' => 25000, 'stock_qty' => 17]],
            ],
            [
                'name' => 'Gelas Rhytem Japanese Wood Handle 130 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Rhytem Japanese Wood Sleeve 130 ml berbahan kaca borosilikat dengan pegangan kayu, ideal untuk espresso atau piccolo.\n\nSpesifikasi:\n- Isi: 130 ml | Material: Kaca Borosilikat & Sleeve Kayu\n- Dimensi: Diameter Mulut 7.5 cm, Diameter Alas 7 cm, Tinggi 6.2 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b38bc098a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b38f14f63.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKNRTP', 'weight_grams' => 600, 'buy_price' => 17647, 'sell_price' => 20000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Gelas OTC model kaleng 500 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Borosilikat OTC Model Kaleng kapasitas 500-550 ml untuk iced coffee, mocktail, dan minuman kekinian.\n\nSpesifikasi:\n- Isi: 550 ml | Material: Kaca Borosilikat 3.3\n- Dimensi: Diameter Alas 7.5 cm, Diameter Mulut 6.6 cm, Tinggi 15 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b3c23dae2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b3c6534a7.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAPATP', 'weight_grams' => 600, 'buy_price' => 18000, 'sell_price' => 35000, 'stock_qty' => 16]],
            ],
            [
                'name' => 'Gelas OTC model kaleng 400 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Borosilikat OTC Model Kaleng kapasitas 400 ml tahan suhu -20 °C hingga 150 °C.\n\nSpesifikasi:\n- Isi: 400 ml | Material: Kaca Borosilikat\n- Dimensi: Diameter Mulut 6 cm (luar), Diameter Bodi 7 cm, Tinggi 12 cm, Ketebalan 0.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b3f7934f7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b3fb2cb75.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHAEUTP', 'weight_grams' => 600, 'buy_price' => 15000, 'sell_price' => 30000, 'stock_qty' => 12]],
            ],
            [
                'name' => 'Gelas Maxim 200 ML',
                'brand' => 'Maxim',
                'cat' => 'lainnya',
                'description' => "Gelas Maxim 200 ml berbahan Tempered Glass yang tebal, kuat, dan tahan panas.\n\nSpesifikasi:\n- Material: Tempered Glass\n- Tinggi: 85 mm | Diameter: 78 mm | Volume: ±210 ml | Berat: 141 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b43833dbf.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b43d4ca9d.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'MXM20', 'weight_grams' => 600, 'buy_price' => 4000, 'sell_price' => 8000, 'stock_qty' => 168]],
            ],
            [
                'name' => 'Gelas Maxim 160 ML',
                'brand' => 'Maxim',
                'cat' => 'lainnya',
                'description' => "Gelas Maxim 160 ml berbahan Tempered Glass yang kokoh untuk sajian espresso doppio, cortado, maupun teh.\n\nSpesifikasi:\n- Kapasitas: 160 ml\n- Diameter Atas: 7 cm | Diameter Bawah: 4.5 cm | Tinggi: 7.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b45573c6f.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b45871e80.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'MXM16', 'weight_grams' => 600, 'buy_price' => 3700, 'sell_price' => 7000, 'stock_qty' => 31]],
            ],
            [
                'name' => 'Gelas Lipat Stainless Steel Foldable Cup Carabiner 140 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Lipat Stainless Steel Foldable Cup 140 ml dengan pengait carabiner yang ringkas untuk dibawa camping atau traveling.\n\nSpesifikasi:\n- Material: Stainless Steel | Isi: 140 ml\n- Dimensi: Terlipat 6.5 x 6.5 x 3.5 cm, Terbentang 6.5 x 6.5 x 7.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b5045fce0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b508c662d.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMTP5NSV', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Gelas Keramik Sensory Cup 300ml- WHITE',
                'brand' => 'No Brand',
                'cat' => 'manual_brew',
                'description' => "Gelas Keramik Sensory Cup warna Putih untuk mengeksplorasi aroma dan cita rasa kopi specialty.\n\nSpesifikasi:\n- Bahan: Keramik | Kapasitas: ±300 - 360 ml | Berat: ±325 gr",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1db7719d17.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'CERAMICSENSORYCUP', 'weight_grams' => 600, 'buy_price' => 128333, 'sell_price' => 160000, 'stock_qty' => 5]],
            ],
            [
                'name' => 'Gelas Kaca Aesthetic Mountain Shape Glass 300ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Aesthetic Mountain Shape 300 ml berbahan Kaca Borosilikat 3.3 dengan kontur gunung di bagian dasar gelas.\n\nSpesifikasi:\n- Isi: 300 ml | Material: Kaca Borosilikat 3.3 (tahan -20 °C s/d 120 °C)\n- Dimensi: Diameter Alas 9 cm, Atas 6.2 cm, Tinggi 8 cm, Tebal 2 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b537ceb48.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b53baefa1.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA0ETP', 'weight_grams' => 600, 'buy_price' => 18000, 'sell_price' => 30000, 'stock_qty' => 19]],
            ],
            [
                'name' => 'Gelas Kaca Aesthetic Kopi Teh Vertical Pattern 320ml - 2011ZJ',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Gelas Kaca Aesthetic Vertical Pattern 320 ml (2011ZJ) berbahan Kaca Borosilikat tahan suhu -10 °C hingga 150 °C.\n\nSpesifikasi:\n- Isi: 320 ml / 10 oz | Material: Kaca Borosilikat\n- Dimensi: Diameter Mulut 8.2 cm, Alas 6 cm, Tebal 0.4 cm, Tinggi 11.1 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b5883c1ca.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b58bf1b80.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA09TP', 'weight_grams' => 600, 'buy_price' => 13000, 'sell_price' => 20000, 'stock_qty' => 9]],
            ],
            [
                'name' => 'Gelas Cangkir Whiskey Diamond Crystal 310 ml',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Gelas Cangkir Whiskey Diamond Crystal 310 ml berbahan Kaca Borosilikat dengan motif diamond yang elegan.\n\nSpesifikasi:\n- Material: Kaca Borosilikat | Kapasitas: 310 ml / 10.48 oz\n- Dimensi: Diameter Mulut 6.5 cm, Alas 5.5 cm, Tinggi 9.5 cm, Tebal 0.15 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b607054c3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b60de9312.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b60e05423.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b60de13c5.jpg',
                ],
                'variants' => [
                    ['label' => 'Clear', 'sku' => '7RHAKFCL', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 0],
                    ['label' => 'Black Smoke', 'sku' => '7RHAKFBK', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 0],
                    ['label' => 'Rainbow', 'sku' => '7RHAKFMC', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 0],
                    ['label' => 'Kuning', 'sku' => '7RHAKFGD', 'weight_grams' => 600, 'buy_price' => 17000, 'sell_price' => 25000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Gelas Bar Pica 330 ml',
                'brand' => 'No Brand',
                'cat' => 'mocktail',
                'description' => "Gelas Bar Pica 330 ml berbahan kaca bening yang kokoh untuk kebutuhan bar, mocktail, maupun kopi.\n\nSpesifikasi:\n- Material: Kaca Bening\n- Diameter: 8.3 cm | Tinggi: 9 cm | Berat: 300 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b6d82e4c5.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b6dc47ac8.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'PICA33', 'weight_grams' => 600, 'buy_price' => 8500, 'sell_price' => 13000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'GIANXI Gelas Kaca Aesthetic Kopi Teh Japanese Wood Sleeve Glass 300 ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "GIANXI Gelas Kaca Borosilikat Japanese Wood Sleeve 300 ml.\n\nSpesifikasi:\n- Isi: 300 ml | Material: Kaca Borosilikat & Kayu\n- Dimensi: Diameter Alas 6 cm, Mulut 8 cm, Tinggi 11 cm, Tebal 2 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4b8bbbdce8.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a8c326bf70.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a1a8c3caab1c.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHA7DTP', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 21]],
            ],
            [
                'name' => 'Duralex Glass Picarde 25 CL Ungu',
                'brand' => 'Duralex',
                'cat' => 'lainnya',
                'description' => "Gelas Duralex Picardie 25 CL (250 ml) warna Ungu berbahan Tempered Glass tahan benturan dan suhu panas/dingin.\n\nSpesifikasi:\n- Bahan: Tempered Glass | Kapasitas: 250 ml\n- Diameter: 8.5 cm | Tinggi: 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e59fc9a11b5.webp',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e59fd2b3ba3.webp',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'DRLXP25', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Duralex Glass Picarde 25 CL Grey',
                'brand' => 'Duralex',
                'cat' => 'lainnya',
                'description' => "Gelas Duralex Picardie 25 CL (250 ml) warna Grey berbahan Tempered Glass tahan benturan dan suhu panas/dingin.\n\nSpesifikasi:\n- Bahan: Tempered Glass | Kapasitas: 250 ml\n- Diameter: 8.5 cm | Tinggi: 9 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a004b5790.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'DRLXG25', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Duralex Glass Picarde 22 cl Clear',
                'brand' => 'Duralex',
                'cat' => 'lainnya',
                'description' => "Gelas Duralex Picardie 22 CL (220 ml) warna Clear berbahan Tempered Glass klasik buatan Perancis, cocok untuk piccolo, cortado, dan flat white.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a0469d647.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a04a0c49f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'DRLX22', 'weight_grams' => 600, 'buy_price' => 17400, 'sell_price' => 24000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Duralex Glass Picarde 16 cl Clear',
                'brand' => 'Duralex',
                'cat' => 'lainnya',
                'description' => "Gelas Duralex Picardie 16 CL (160 ml) warna Clear berbahan Tempered Glass klasik buatan Perancis, cocok untuk cortado, gibraltar, dan espresso.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a0771d884.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a07a30399.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'DRLX16', 'weight_grams' => 600, 'buy_price' => 13900, 'sell_price' => 20000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Dirty Latte Glass 90 ml',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 90 ml berbahan kaca tebal 3 mm yang pas untuk espresso, ristretto, atau mini dirty latte.\n\nSpesifikasi:\n- Material: Kaca | Kapasitas: 90 ml\n- Dimensi: Diameter Atas 7 cm, Bawah 4.2 cm, Tinggi 6.7 cm, Tebal 3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa0955e09.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa0f4e01a.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa0f7004a.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5WTP', 'weight_grams' => 600, 'buy_price' => 9480, 'sell_price' => 18000, 'stock_qty' => 59]],
            ],
            [
                'name' => 'Dirty Latte Glass 200ml',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 200 ml berbahan kaca tebal 3 mm untuk penyajian dirty latte dan iced coffee.\n\nSpesifikasi:\n- Material: Kaca | Kapasitas: 200 ml\n- Dimensi: Diameter Atas 8.8 cm, Bawah 5.4 cm, Tinggi 8.5 cm, Tebal 3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa3c8ced3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa418989a.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa418f5f6.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5STP', 'weight_grams' => 600, 'buy_price' => 13500, 'sell_price' => 23000, 'stock_qty' => 71]],
            ],
            [
                'name' => 'Dirty Latte Glass 160ml',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 160 ml berbahan kaca tebal 3 mm untuk penyajian dirty latte.\n\nSpesifikasi:\n- Material: Kaca | Kapasitas: 160 ml\n- Dimensi: Diameter Atas 8.3 cm, Bawah 5 cm, Tinggi 7.9 cm, Tebal 3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa85038b5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa8b0cd82.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5aa8b45838.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5YTP', 'weight_grams' => 600, 'buy_price' => 13000, 'sell_price' => 20000, 'stock_qty' => 48]],
            ],
            [
                'name' => 'Dirty Latte Glass 130 ml',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass 128-130 ml berbahan kaca tebal 3 mm untuk sajian dirty latte dan piccolo.\n\nSpesifikasi:\n- Material: Kaca | Kapasitas: ±128 - 130 ml\n- Dimensi: Diameter Atas 7.6 cm, Bawah 4.5 cm, Tinggi 7.2 cm, Tebal 3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ab11eb88f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ab1835156.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHW5XTP', 'weight_grams' => 600, 'buy_price' => 10890, 'sell_price' => 18000, 'stock_qty' => 22]],
            ],
            [
                'name' => 'Dirty Late Glass Espresso OTC 133 ml',
                'brand' => 'One Two Cups',
                'cat' => 'dirty',
                'description' => "Dirty Latte Glass Espresso OTC 133 ml berbahan Kaca Borosilikat tebal 0.3 cm.\n\nSpesifikasi:\n- Material: Kaca Borosilikat | Kapasitas: 133 ml\n- Dimensi: Diameter Mulut 7.2 cm, Alas 5 cm, Tinggi 8 cm, Tebal 0.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ab5d83a6d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ab6317e92.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5ab634b679.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHK6NTP', 'weight_grams' => 600, 'buy_price' => 9500, 'sell_price' => 15000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'DIAMONDS Gelas Whisky Crystal Old Fashion Rock Glass 300ml - DM303',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "DIAMONDS Gelas Whisky Crystal Old Fashion Rock Glass (DM303) berbahan kaca dengan desain potongan berlian untuk whisky, cocktail, jus, maupun kopi.\n\nSpesifikasi:\n- Isi: ±250 - 300 ml | Material: Kaca\n- Dimensi: Diameter Mulut 8 cm, Alas 7.2 cm, Tinggi 9 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b2b07b8e2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b2b543b81.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5b2b551daf.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK59TP', 'weight_grams' => 600, 'buy_price' => 12000, 'sell_price' => 20000, 'stock_qty' => 13]],
            ],
            [
                'name' => 'Cocktail Mixing Glass 700 ML',
                'brand' => 'One Two Cups',
                'cat' => 'mocktail',
                'description' => "Cocktail Mixing Glass 700 ml berbahan kaca tebal dengan corong tuang untuk meracik mocktail dan cocktail di bar.\n\nSpesifikasi:\n- Material: Kaca | Kapasitas: 700 ml\n- Dimensi: Diameter Atas 9.5 cm, Bawah 9.3 cm, Tinggi 14.7 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e9d3c0a11.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e9d941aa2.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'MXG700', 'weight_grams' => 600, 'buy_price' => 49666, 'sell_price' => 100000, 'stock_qty' => 11]],
            ],
            [
                'name' => 'Citinova Glass Kaleng 500 ml',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Citinova Glass Kaleng 500-550 ml dengan bentuk kaleng unik, cocok untuk es kopi, bir, maupun mocktail.\n\nSpesifikasi:\n- Kapasitas: 550 ml | Tinggi: 15.7 cm | Diameter: 7.6 cm",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fc8e2a5f7.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'CNTK500', 'weight_grams' => 600, 'buy_price' => 8500, 'sell_price' => 17000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Citinova Glass Dilly 410 ml',
                'brand' => 'No Brand',
                'cat' => 'lainnya',
                'description' => "Citinova Glass Dilly 410 ml dengan desain garis vertikal yang berkilau, bahan kaca tebal dan halus, aman untuk air panas/dingin serta mesin cuci piring.\n\nSpesifikasi:\n- Tinggi: 14.5 cm | Lebar: 7.6 cm | Kapasitas: 410 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fbe9d8dbd.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fbedf0599.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'CNTDL400', 'weight_grams' => 600, 'buy_price' => 8500, 'sell_price' => 15000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Cangkir Keramik Espresso 90 ml',
                'brand' => 'No Brand',
                'cat' => 'cappucino',
                'description' => "Cangkir Keramik Espresso kapasitas 90-100 ml berbahan porcelain lengkap dengan tatakan (saucer).\n\nSpesifikasi:\n- Material: Porcelain\n- Cangkir: Diameter 6 cm, Tinggi 6 cm, Volume 90 - 100 ml\n- Tatakan: Diameter 12 cm, Tinggi 1.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fd71aa411.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fdaf5fdb7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fdafa031a.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'KOPIN80-0', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => 'KOPIN80-1', 'weight_grams' => 600, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Kuning', 'sku' => 'KOPIN80-2', 'weight_grams' => 600, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Biru Navy', 'sku' => 'KOPIN80-3', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Tosca', 'sku' => 'KOPIN80-4', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Abu Gelap', 'sku' => 'KOPIN80-5', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Abu Terang', 'sku' => 'KOPIN80-6', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Coklat', 'sku' => 'KOPIN80-7', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Ayam', 'sku' => 'KOPINAYK', 'weight_grams' => 600, 'buy_price' => 19000, 'sell_price' => 30000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => 'KOPIN80-8', 'weight_grams' => 600, 'buy_price' => 21000, 'sell_price' => 30000, 'stock_qty' => 10],
                ],
            ],
            [
                'name' => 'Cangkir Double Wall 250 ml',
                'brand' => 'One Two Cups',
                'cat' => 'cappucino',
                'description' => "Cangkir Double Wall 250 ml berbahan Kaca Borosilikat 3.3 yang menjaga suhu minuman lebih lama serta nyaman digenggam tanpa terasa panas.\n\nSpesifikasi:\n- Material: Kaca Borosilikat 3.3 | Kapasitas: 250 ml\n- Dimensi: Diameter Mulut 85 mm, Bodi 93 mm, Alas 60 mm, Tinggi 86 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe2294aa7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe2752c02.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHZ0GTP', 'weight_grams' => 600, 'buy_price' => 25000, 'sell_price' => 35000, 'stock_qty' => 10]],
            ],
            [
                'name' => 'Cangkir Cappucino Keramik 250 ml',
                'brand' => 'No Brand',
                'cat' => 'cappucino',
                'description' => "Cangkir Cappuccino Keramik kapasitas 250 ml motif polos dengan beragam pilihan warna menarik.\n\nSpesifikasi:\n- Bahan: Keramik | Motif: Polos\n- Diameter: 9.5 cm | Tinggi: 5.5 cm | Berat: 453 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe6d8a6fa.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe7362c58.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe73564e7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fe735e1a9.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'KOPIN250-0', 'weight_grams' => 600, 'buy_price' => 31870, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => 'KOPIN250-1', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 2],
                    ['label' => 'Kuning', 'sku' => 'KOPIN250-2', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Tosca', 'sku' => 'KOPIN250-3', 'weight_grams' => 600, 'buy_price' => 32000, 'sell_price' => 40000, 'stock_qty' => 4],
                    ['label' => 'Biru Navy', 'sku' => 'KOPIN250-4', 'weight_grams' => 600, 'buy_price' => 31870, 'sell_price' => 40000, 'stock_qty' => 12],
                    ['label' => 'Abu Gelap', 'sku' => 'KOPIN250-5', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Abu Terang', 'sku' => 'KOPIN250-6', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Kuning (2)', 'sku' => 'KOPIN250-7', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Orange', 'sku' => 'KOPIN250-8', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Coklat', 'sku' => 'KOPIN250-9', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => 'KOPIN250-10', 'weight_grams' => 600, 'buy_price' => 28000, 'sell_price' => 40000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Cangkir Cappucino Keramik 180 ml',
                'brand' => 'No Brand',
                'cat' => 'cappucino',
                'description' => "Cangkir Cappuccino Keramik kapasitas 180 ml lengkap dengan tatakan (saucer).\n\nSpesifikasi:\n- Cangkir: Diameter 8 cm, Tinggi 7.4 cm, Volume 180 ml\n- Tatakan: Diameter 15 cm, Tinggi 1.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e650d4d2461.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e650d9ba80c.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e650e0700f7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e650e095c74.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'KOPIN180-0', 'weight_grams' => 600, 'buy_price' => 34000, 'sell_price' => 45000, 'stock_qty' => 10],
                    ['label' => 'Merah', 'sku' => 'KOPIN180-1', 'weight_grams' => 600, 'buy_price' => 33571, 'sell_price' => 45000, 'stock_qty' => 5],
                    ['label' => 'Biru Navy', 'sku' => 'KOPIN180-2', 'weight_grams' => 600, 'buy_price' => 34000, 'sell_price' => 45000, 'stock_qty' => 4],
                    ['label' => 'Tosca', 'sku' => 'KOPIN180-3', 'weight_grams' => 600, 'buy_price' => 31000, 'sell_price' => 45000, 'stock_qty' => 6],
                    ['label' => 'Kuning', 'sku' => 'KOPIN180-4', 'weight_grams' => 600, 'buy_price' => 32333, 'sell_price' => 45000, 'stock_qty' => 22],
                    ['label' => 'Abu Gelap', 'sku' => 'KOPIN180-5', 'weight_grams' => 600, 'buy_price' => 31000, 'sell_price' => 45000, 'stock_qty' => 0],
                    ['label' => 'Abu Terang', 'sku' => 'KOPIN180-6', 'weight_grams' => 600, 'buy_price' => 34000, 'sell_price' => 45000, 'stock_qty' => 0],
                    ['label' => 'Orange', 'sku' => 'KOPIN180-7', 'weight_grams' => 600, 'buy_price' => 31000, 'sell_price' => 45000, 'stock_qty' => 0],
                    ['label' => 'Coklat', 'sku' => 'KOPIN180-8', 'weight_grams' => 600, 'buy_price' => 31000, 'sell_price' => 45000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Cangkir Ayam Kukuruyuk 200 ml',
                'brand' => 'No Brand',
                'cat' => 'cappucino',
                'description' => "Cangkir Keramik motif Ayam Jago Kukuruyuk kapasitas 200 ml untuk penyajian kopi klasik maupun teh.\n\nSpesifikasi:\n- Material: Keramik\n- Diameter: 9.5 cm | Tinggi: 5.5 cm | Kapasitas: 200 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6514f5cd6c.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6515567ba7.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6515573528.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'KOPI200A', 'weight_grams' => 600, 'buy_price' => 15000, 'sell_price' => 35000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Aesthetic Coffee Glass OTC Old Fashioned Glass 140ml',
                'brand' => 'One Two Cups',
                'cat' => 'lainnya',
                'description' => "Aesthetic Coffee Glass OTC Old Fashioned Glass 140 ml berbahan Kaca Borosilikat tebal 3 mm untuk sajian espresso, cortado, dan piccolo.\n\nSpesifikasi:\n- Material: Kaca Borosilikat | Kapasitas: 140 ml\n- Dimensi: Diameter Alas 4.5 cm, Mulut 7.2 cm, Tinggi 7.5 cm, Ketebalan 3 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c17f7a0b4.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4c183d4c3f.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHK2FTP', 'weight_grams' => 600, 'buy_price' => 9764, 'sell_price' => 15000, 'stock_qty' => 15]],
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
                    'name' => trim(preg_replace('/\s+/', ' ', $item['name'])),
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
