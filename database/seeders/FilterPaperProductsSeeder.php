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

class FilterPaperProductsSeeder extends Seeder
{
    public function run(): void
    {
        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $filter = Category::where('slug', 'filter')->first()
            ?? Category::create(['name' => ['id' => 'Filter', 'en' => 'Filter'], 'slug' => 'filter', 'parent_id' => $coffeeTools->id]);

        $categoryIds = [$coffeeTools->id, $filter->id];

        $products = [
            [
                'name' => 'Kopi Wave Filter Paper V60 1-2 Cups 50 PCS - W15',
                'brand' => 'One Two Cups',
                'description' => "Kopi Wave Filter Paper V60 1-2 Cups (W15) isi 50 pcs berbahan Wood Pulp untuk penyeduhan pour-over yang bersih dan bebas ampas.\n\nSpesifikasi:\n- Material: Wood Pulp\n- Dimensi: Diameter 15 cm, Tinggi 5.5 cm\n- Ukuran: 1-2 Cups (50 pcs)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad78f2354f8e.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad78f276a960.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad78f278a578.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHL20WH', 'weight_grams' => 200, 'buy_price' => 17000, 'sell_price' => 30000, 'stock_qty' => 14]],
            ],
            [
                'name' => 'Timemore Paper Filter Wave 1-2 cup / 50 Sheets',
                'brand' => 'Timemore',
                'description' => "Timemore Basket Paper Filter Wave Original (50 lembar) untuk dripper B75 ukuran 1-2 cups.\n\nSpesifikasi:\n- Material: Natural Wooden Fiber\n- Isi: 50 lembar | Warna: White | Ukuran: 1-2 Cups",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aa0d86dda1fe.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6aa0d870276d7.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'TMRWVFLTR', 'weight_grams' => 200, 'buy_price' => 50000, 'sell_price' => 70000, 'stock_qty' => 8]],
            ],
            [
                'name' => 'Wave Filter Paper 1-4 Cup 50 PCS - W04 - White',
                'brand' => 'One Two Cups',
                'description' => "Wave Filter Paper 1-4 Cup isi 50 pcs (W04) warna putih untuk dripper flat-bottom ukuran 02.\n\nSpesifikasi:\n- Material: Kertas | Ukuran: 02 (1 - 4 Cups)\n- Dimensi: Diameter Atas ±13 cm, Diameter Dasar 5 cm, Tinggi ±6.5 cm\n- Berat Per Lembar: ±1.3 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a2a7e6916.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a2ac568e2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a76a2aca02aa.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHX3IWH', 'weight_grams' => 200, 'buy_price' => 20000, 'sell_price' => 35000, 'stock_qty' => 31]],
            ],
            [
                'name' => 'Paper Filter v60 Wave 8-12 Cups 100 Pcs',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter V60 Wave kapasitas besar 8-12 Cups isi 100 pcs untuk batch brewer maupun dripper besar.\n\nSpesifikasi:\n- Material: Kertas | Kapasitas: 8 - 12 Cups\n- Dimensi: Lebar Total 245 mm (datar), Panjang Sisi 70 mm, Diameter Alas 110 mm\n- Berat Per Lembar: ±1.0 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6299a932cb.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fd85b62d4.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fd8947fd6.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKBTWH', 'weight_grams' => 200, 'buy_price' => 36000, 'sell_price' => 65000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Paper Filter V60 OTC 01 /100L',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter V60 One Two Cups ukuran 01 (1-2 Cups) isi 100 lembar berbahan Kertas Food Grade.\n\nSpesifikasi:\n- Material: Kertas Food Grade | Ukuran: 01 (1-2 Cups)\n- Dimensi: 10 x 10.5 cm | Diameter: 14.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e62ec8b7f34.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fdfd2f0a8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fe017a2f2.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHX7NWH', 'weight_grams' => 200, 'buy_price' => 21277, 'sell_price' => 30000, 'stock_qty' => 3]],
            ],
            [
                'name' => 'Paper Filter V60 OTC 01 / 20L',
                'brand' => 'One Two Cups',
                'description' => "Kertas Saring V60 ukuran 01 warna putih isi 20 lembar untuk seduhan manual brew 1-2 cups.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a608964c6328.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => 'SH818666', 'weight_grams' => 200, 'buy_price' => 4700, 'sell_price' => 10000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Paper Filter V60 Murane 01 /100L',
                'brand' => 'Muranee',
                'description' => "Paper Filter V60 01 Muranee isi 100 lembar warna putih untuk kapasitas seduh 1-2 cups.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6348c8e0e7.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fe66b28dc.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SH818678', 'weight_grams' => 200, 'buy_price' => 25600, 'sell_price' => 35000, 'stock_qty' => 25]],
            ],
            [
                'name' => 'Paper Filter OTC Flat Bottom 02',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter OTC Flat Bottom ukuran 02 (2-4 Cups) berbahan Kertas Food Grade.\n\nSpesifikasi:\n- Material: Kertas Food Grade | Ukuran: 02 (2-4 Cups)\n- Dimensi: 16.3 x 10 cm | Berat Per Lembar: ±1.0 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e636ac13067.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2febf7b2ee.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fec3540d3.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHX6CWH', 'weight_grams' => 200, 'buy_price' => 18000, 'sell_price' => 30000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Paper Filter OTC Flat Bottom 01',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter OTC Flat Bottom ukuran 01 (1-2 Cups) berbahan kertas alami tanpa pemutih.\n\nSpesifikasi:\n- Material: Kertas Alami Tanpa Pemutih | Ukuran: 01 (1-2 Cups)\n- Dimensi: 12.5 x 8 cm | Berat Per Lembar: ±0.7 g",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6334340922.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fefa40d71.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fefd273b5.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXILWH', 'weight_grams' => 200, 'buy_price' => 18000, 'sell_price' => 30000, 'stock_qty' => 7]],
            ],
            [
                'name' => 'Paper Filter  V60 OTC 02 /100L',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter V60 OTC ukuran 02 (2-4 Cups) isi 100 lembar berbahan Wooden Pulp.\n\nSpesifikasi:\n- Material: Wooden Pulp | Ukuran: 02 (2-4 Cups)\n- Dimensi: 11.5 x 12 cm | Diameter: 16 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e62f9b5f7e3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2ff66d71cc.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2ff7533462.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXP2WH', 'weight_grams' => 200, 'buy_price' => 24000, 'sell_price' => 35000, 'stock_qty' => 42]],
            ],
            [
                'name' => 'Paper Filter Moka Pot',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter Moka Pot berbahan kertas khusus untuk menyaring ampas halus kopi pada moka pot maupun portafilter agar hasil seduhan lebih jernih.\n\nTersedia Pilihan Ukuran:\n- 1 Cup, 2 Cup, 3 Cup, 6 Cup, 9 Cup, dan 12 Cup",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6385a30589.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2ffbfd843f.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2ffc96852c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2ffcd8a7b9.jpg',
                ],
                'variants' => [
                    ['label' => '3 Cup', 'sku' => 'BDSD323-0', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 54],
                    ['label' => '6 Cup', 'sku' => 'BDSD323-1', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 54],
                    ['label' => '9 Cup', 'sku' => 'BDSD323-2', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 29],
                    ['label' => '12 Cup', 'sku' => 'BDSD323-3', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 79],
                    ['label' => '2 Cup', 'sku' => '7RHK3RWH', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 81],
                    ['label' => '1 Cup', 'sku' => '7RHK9NWH', 'weight_grams' => 200, 'buy_price' => 7000, 'sell_price' => 15000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Paper Filter Kalita Wave 185 Murane 40L',
                'brand' => 'Muranee',
                'description' => "Muranee Coffee Filter Bleach Wave Kalita 185 (02) isi 40 pcs untuk seduhan 2-4 cup.\n\nSpesifikasi:\n- Merek: Muranee | Jenis: Paper Bleach Wave (Kalita 185)\n- Ukuran: 2-4 Cup (40 pcs) | Dimensi Dus: 10.5 x 10 x 9.5 cm | Berat: 93.1 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e629ee361a5.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3003b40832.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SH818795', 'weight_grams' => 200, 'buy_price' => 35000, 'sell_price' => 50000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Paper Filter Kalita Wave 155 MURANE 40L',
                'brand' => 'Muranee',
                'description' => "Muranee Coffee Filter Bleach Wave Kalita 155 isi 40 pcs untuk seduhan 1-2 cup.\n\nSpesifikasi:\n- Merek: Muranee | Jenis: Paper Bleach Wave (Kalita 155)\n- Ukuran: 1-2 Cup (40 pcs) | Dimensi Dus: 9 x 9.5 x 7.5 cm | Berat: 61.6 gr",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e629ccc27e1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30069d6e6d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3006d12193.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'SH818790', 'weight_grams' => 200, 'buy_price' => 27000, 'sell_price' => 45000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'Paper Filter Kalita Wave 155 100L',
                'brand' => 'Kalita',
                'description' => "Kalita Wave Filter 155 (KWF-155) Original isi 100 lembar dengan struktur 20 gelombang dan flat bottom untuk ekstraksi yang stabil dan seimbang.\n\nSpesifikasi:\n- Ukuran: 1-2 cangkir (dripper 155) | Isi: 100 lembar\n- Material: Bleached Pulp (FSC Certified)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e62dd7cec40.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30401e2c21.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e304050f8e0.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'VERGE4343', 'weight_grams' => 200, 'buy_price' => 125000, 'sell_price' => 145000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Paper Filter HARIO 02 /40L',
                'brand' => 'Hario',
                'description' => "HARIO Original V60 02 Paper Filter (VCF-02-40W) warna putih isi 40 lembar, Made in Japan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6305c454aa.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3055b3e8fc.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'Bfrgerg46', 'weight_grams' => 200, 'buy_price' => 40000, 'sell_price' => 50000, 'stock_qty' => 28]],
            ],
            [
                'name' => 'Paper Filter HARIO 02 /100L',
                'brand' => 'Hario',
                'description' => "HARIO Original V60 02 Paper Filter warna putih isi 100 lembar untuk kapasitas 3-4 cups, Made in Japan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e630fd93ad0.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e305ab98f6b.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'Bfrgerg45', 'weight_grams' => 200, 'buy_price' => 76000, 'sell_price' => 95000, 'stock_qty' => 37]],
            ],
            [
                'name' => 'Paper Filter HARIO 01 /40L',
                'brand' => 'Hario',
                'description' => "HARIO Original V60 01 Paper Filter warna putih isi 40 lembar untuk kapasitas 1-2 cups, Made in Japan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e631b58f071.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e305db59e91.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'Bfrgerg44', 'weight_grams' => 200, 'buy_price' => 34000, 'sell_price' => 40000, 'stock_qty' => 42]],
            ],
            [
                'name' => 'Paper Filter HARIO 01 /100L',
                'brand' => 'Hario',
                'description' => "HARIO Original V60 01 Paper Filter warna putih isi 100 lembar untuk kapasitas 1-2 cups, Made in Japan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e63272c2a91.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3061bccfcc.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'Bfrgerg43', 'weight_grams' => 200, 'buy_price' => 68000, 'sell_price' => 85000, 'stock_qty' => 26]],
            ],
            [
                'name' => 'Paper Filter Coffee Drip Bag 50L',
                'brand' => 'One Two Cups',
                'description' => "Paper Filter Coffee Drip Bag isi 50 lembar berbahan Kertas PE untuk menyeduh kopi tubruk/drip langsung di atas gelas.\n\nSpesifikasi:\n- Material: Kertas PE | Dimensi: 7.4 x 9 cm\n- Kecocokan Diameter Gelas: 4.5 - 8 cm (Round)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e63bc356dbf.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3064bd0558.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3064f4845d.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'OMHZKLWH', 'weight_grams' => 200, 'buy_price' => 24789, 'sell_price' => 40000, 'stock_qty' => 34]],
            ],
            [
                'name' => 'Paper Filter Chemex 01 40 L',
                'brand' => 'One Two Cups',
                'description' => "Diguo Chemex Coffee Paper Filter Square (DG-1-40W) isi 40 lembar untuk 1-4 cups, Made in Japan.\n\nSpesifikasi:\n- Isi: 40 lembar | Warna: Putih | Diameter: 16 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e6393c071f8.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3090762370.webp',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'BDGERE4343', 'weight_grams' => 200, 'buy_price' => 85000, 'sell_price' => 95000, 'stock_qty' => 2]],
            ],
            [
                'name' => 'Paper Filter AeroPress 350 L',
                'brand' => 'No Brand',
                'description' => "Paper Filter AeroPress Original (Aerobie) isi 350 lembar ukuran 2.5 Inch untuk AeroPress maupun Cold Brew.\n\nSpesifikasi:\n- Brand: Aerobie Filter | Ukuran: 2.5 Inch | Isi: 350 lembar",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e63a4ca6fbd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e3094095a97.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '85276000817', 'weight_grams' => 200, 'buy_price' => 63000, 'sell_price' => 75000, 'stock_qty' => 19]],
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
