<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Consignor;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JinggaSyrupProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan mitra konsinyasi "Jingga" terdaftar
        $consignor = Consignor::firstOrCreate(
            ['name' => 'Jingga'],
            [
                'code' => 'JNG01',
                'default_commission_type' => 'percentage',
                'default_commission_rate' => 15.00,
                'notes' => 'Mitra konsinyasi Jingga Syrup (komisi toko 15%, hak vendor 85%).',
                'is_active' => true,
            ]
        );

        // 2. Ambil kategori yang sudah ada (tanpa menduplikasi)
        $bahanBaku = Category::where('slug', 'bahan-baku')->first();
        if (! $bahanBaku) {
            $bahanBaku = Category::create([
                'name' => ['id' => 'Bahan Baku', 'en' => 'Bahan Baku'],
                'slug' => 'bahan-baku',
                'is_active' => true,
            ]);
        }

        $sirup = Category::where('slug', 'sirup')->first();
        if (! $sirup) {
            $sirup = Category::create([
                'name' => ['id' => 'Sirup', 'en' => 'Sirup'],
                'slug' => 'sirup',
                'is_active' => true,
            ]);
        }

        $categoryIds = [$bahanBaku->id, $sirup->id];

        // 3. Deskripsi rapi sesuai isi data
        $description = <<<'TEXT'
Nikmati berbagai macam rasa dari Jingga Syrup (750 ml) untuk menemani hari-harimu yang berwarna. Jingga Syrup memiliki kurang lebih 40 varian sirup yang kaya rasa, cocok untuk meracik kopi susu, teh, mocktail, maupun minuman kekinian favorit Anda. Yuk selalu dukung UMKM dengan menggunakan merek lokal, termasuk Jingga Syrup.

Macam-macam Varian Jingga Syrup:

Coffee Based:
- Espresso
- Hazelnut
- Tiramisu
- Caramel
- Rhum
- Gula Aren
- Simple Sirup (Gula Cair)
- Butterscotch
- Banana
- Irish Cream
- Salted Caramel

Fruity Flavour:
- Blueberry
- Cherry
- Grape
- Green Apple
- Grenadine
- Guava
- Lychee
- Peach
- Passion Fruit
- Raspberry
- Sweet Mango
- Watermelon
TEXT;

        $shortDescription = Str::limit(
            'Jingga Syrup 750 ml — sirup konsentrat UMKM lokal dengan beragam varian rasa Coffee Based & Fruity Flavour untuk kopi, teh, dan mocktail.',
            155
        );

        $items = [
            [
                'name' => 'JINGGA SYRUP PALM SUGAR / GULA AREN 750 ML',
                'sku' => 'JNGAPLMSGR',
                'buy_price' => 51000,
                'sell_price' => 60000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69f95cda5c853.jpeg',
            ],
            [
                'name' => 'JINGGA SYRUP VANILLA 750 ML',
                'sku' => '2343242DF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 2,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e461c1672e7.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP STRAWBERRY 750 ML',
                'sku' => 'QWE223',
                'buy_price' => 51000,
                'sell_price' => 60000,
                'stock_qty' => 2,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e461d5ce259.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP SALTED CARAMEL 750 ML',
                'sku' => '23423FDF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 0,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e461eb3658c.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP RUM 750 ML',
                'sku' => 'JG2342',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 3,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e461ff48fd2.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP PINEAPLE 750 ML',
                'sku' => '214123F3',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462122216d.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP PASSION FRUIT 750 ML',
                'sku' => '23DF2',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462263aac8.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP MINT 750 ML',
                'sku' => '32423CDFCGH',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4623a5af8f.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP LYCHEE 750 ML',
                'sku' => '232213C',
                'buy_price' => 55250,
                'sell_price' => 65000,
                'stock_qty' => 0,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4624c6e7e2.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP LEMON 750 ML',
                'sku' => '3232CWSD',
                'buy_price' => 51000,
                'sell_price' => 60000,
                'stock_qty' => 3,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4626176f8e.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP JASMINE 750 ML',
                'sku' => '32423FA',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e46276b67b2.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP IRESH CREAM 750 ML',
                'sku' => '235232VBHH',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4628daba50.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP HAZELNUT 750 ML',
                'sku' => '34FGEF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462a14438f.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP GRENADINE 750 ML',
                'sku' => '342CWE',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462b3a7642.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP GREEN APPLE 750 ML',
                'sku' => '322323X',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462c85478b.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP CARAMEL 750 ML',
                'sku' => '234F3EF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 3,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462dc87e59.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP BUTTERSCOTH 750 ML',
                'sku' => '324523VFF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 2,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e462ee448a6.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP BLUE HAWAI 750 ML',
                'sku' => '34GDF',
                'buy_price' => 63750,
                'sell_price' => 75000,
                'stock_qty' => 4,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4630197876.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP BLUEBERRY 750 ML',
                'sku' => '221312CXS',
                'buy_price' => 55250,
                'sell_price' => 65000,
                'stock_qty' => 3,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e463168871f.jpg',
            ],
            [
                'name' => 'JINGGA SYRUP BANANA 750 ML',
                'sku' => 'JG32322',
                'buy_price' => 51000,
                'sell_price' => 60000,
                'stock_qty' => 3,
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e463cba2a1c.jpg',
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);

            $stockQty = (int) ($item['stock_qty'] ?? 0);
            $stockStatus = $stockQty > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'series' => 'alat-kopi',
                    'origin' => 'Jingga',
                    'warranty' => 'Tidak Ada',
                    'description' => ['id' => $description, 'en' => $description],
                    'short_description' => $shortDescription,
                    'freshness_days' => 365,
                    'min_price' => $item['sell_price'],
                    'max_price' => $item['sell_price'],
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $stockQty,
                    'stock_status' => $stockStatus,
                    'channel' => 'all',
                    'is_consignment' => true,
                    'consignor_id' => $consignor->id,
                    'consignment_commission_type' => 'percentage',
                    'consignment_commission_rate' => 15.00,
                    'consignment_payout_price' => null,
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($categoryIds);

            $variant = ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'sku' => $item['sku'],
                ],
                [
                    'label' => 'Standard',
                    'weight_grams' => 1000,
                    'price' => $item['sell_price'],
                    'cost_price' => $item['buy_price'],
                    'stock' => $stockQty,
                    'stock_status' => $stockStatus,
                ]
            );

            // Download foto dari URL jika belum ada di disk public
            $ext = pathinfo(parse_url($item['photo'], PHP_URL_PATH) ?: '', PATHINFO_EXTENSION) ?: 'jpg';
            $imagePath = "products/{$slug}-1.{$ext}";

            if (! $disk->exists($imagePath)) {
                $response = Http::timeout(20)->get($item['photo']);
                if ($response->successful()) {
                    $disk->put($imagePath, $response->body());
                }
            }

            if ($disk->exists($imagePath)) {
                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'sort_order' => 0,
                    ],
                    [
                        'path' => $imagePath,
                        'alt' => $item['name'],
                        'is_primary' => true,
                    ]
                );
            }

            $product->syncPricesFromVariants();
        }
    }
}
