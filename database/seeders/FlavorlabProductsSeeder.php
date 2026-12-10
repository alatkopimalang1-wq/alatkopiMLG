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

class FlavorlabProductsSeeder extends Seeder
{
    public function run(): void
    {
        $consignor = Consignor::firstOrCreate(
            ['name' => 'Flavourlab'],
            [
                'code' => 'FLV01',
                'default_commission_type' => 'fixed_cost',
                'default_commission_rate' => 15.00,
                'notes' => 'Mitra konsinyasi Flavourlab (Powder & Syrup).',
                'is_active' => true,
            ]
        );

        $bahanBaku = Category::where('slug', 'bahan-baku')->first()
            ?? Category::create(['name' => ['id' => 'Bahan Baku', 'en' => 'Bahan Baku'], 'slug' => 'bahan-baku', 'parent_id' => null]);

        $powder = Category::where('slug', 'powder')->first()
            ?? Category::create(['name' => ['id' => 'Powder', 'en' => 'Powder'], 'slug' => 'powder', 'parent_id' => null]);

        $sirup = Category::where('slug', 'sirup')->first()
            ?? Category::create(['name' => ['id' => 'Sirup', 'en' => 'Sirup'], 'slug' => 'sirup', 'parent_id' => null]);

        $catMap = [
            'powder' => [$bahanBaku->id, $powder->id],
            'sirup' => [$bahanBaku->id, $sirup->id],
        ];

        $items = [
            [
                'name' => 'Flavorlab Powder Sea Salt 1KG',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'powder',
                'sku' => 'SEASLATLAB',
                'buy_price' => 96352,
                'sell_price' => 120000,
                'stock_qty' => 0,
                'description' => "Flavorlab Sea Salt Bubuk Premium (1 kg) — pilihan tepat untuk melengkapi aneka minuman dan dessert dengan rasa creamy, milky, dan rich yang seimbang.\n\nKegunaan:\n- Kopi & Espresso-based drink (latte, cappuccino, kopi susu)\n- Es Teler & minuman segar\n- Milk Tea, Frappe, Smoothies, Bubble Drink\n- Baking & Dessert (cake, pudding, ice cream)\n\nKeunggulan:\n- Tekstur creamy & milky, mudah larut untuk minuman panas maupun dingin.\n- Kemasan food grade ekonomis 1 kg untuk kebutuhan Home Café maupun HoReCa.\n- Halal Certified (MUI) & izin edar PIRT.\n\nSaran Penyajian:\n- Kopi Susu: 10 - 15 gr bubuk + 1 shot espresso + 120 ml susu + es batu.\n- Es Teler / Minuman Segar: 20 gr bubuk + sirup / buah + es serut.\n- Milk Tea: 15 - 20 gr bubuk + teh hitam + gula + es.",
                'photo' => null,
            ],
            [
                'name' => 'Flavorlab Powder Premium Dark Chocolate',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'powder',
                'sku' => 'DarkChocoLab',
                'buy_price' => 150900,
                'sell_price' => 175000,
                'stock_qty' => 0,
                'description' => "Flavorlab Premium Dark Chocolate (Halal) — bubuk dark chocolate premium dengan karakter rasa cokelat yang rich, bold, dan slightly bitter serta body yang smooth untuk minuman panas maupun dingin.\n\nKarakter Rasa (Dark Chocolate Flavor Profile):\n- Rich Cocoa\n- Bold Chocolate Taste\n- Slight Bitter Finish",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a71937637e51.webp',
            ],
            [
                'name' => 'Flavorlab Syrup Hazelnut',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'sirup',
                'sku' => 'HazelnutLab',
                'buy_price' => 92500,
                'sell_price' => 111000,
                'stock_qty' => 0,
                'description' => "Flavorlab Hazelnut Syrup (Halal, 760 ml) — sirup hazelnut premium dengan karakter rasa kacang hazelnut yang nutty, roasted, dan creamy untuk kreasi minuman kopi, susu, maupun dessert.\n\nKarakter Rasa (Hazelnut Flavor Profile):\n- Roasted Hazelnut\n- Nutty Sweetness\n- Smooth Creamy Finish",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7192bfc9141.webp',
            ],
            [
                'name' => 'Flavorlab Syrup Caramel',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'sirup',
                'sku' => 'CaramelLab',
                'buy_price' => 92163,
                'sell_price' => 111000,
                'stock_qty' => 0,
                'description' => "Flavorlab Caramel Syrup (Halal, 760 ml) — sirup caramel premium dengan karakter rasa caramel manis yang lembut dan aroma gula karamel hangat, mudah dipadukan dengan espresso, susu, maupun dessert beverage.\n\nKarakter Rasa (Caramel Flavor Profile):\n- Caramelized Sugar\n- Warm Sweetness\n- Smooth Finish",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7191dba7fd0.webp',
            ],
            [
                'name' => 'Flavorlab Syrup Butterscotch',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'sirup',
                'sku' => 'ButterScotchLab',
                'buy_price' => 146381,
                'sell_price' => 111000,
                'stock_qty' => 0,
                'description' => "Flavorlab Butterscotch Syrup (Halal, 760 ml) — sirup premium dengan karakter buttery, creamy, dan milky yang seimbang, cocok untuk minuman kopi maupun minuman berbasis susu.\n\nKarakter Rasa (Butterscotch Flavor Profile):\n- Buttery\n- Condensed Cream\n- Cooked Milk",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a7190b94bc1e.webp',
            ],
            [
                'name' => 'Flavorlab Syrup Appleberry',
                'brand' => 'Flavourlab',
                'weight_grams' => 1000,
                'cat' => 'sirup',
                'sku' => 'AppleBerryLab',
                'buy_price' => 92163,
                'sell_price' => 111000,
                'stock_qty' => 0,
                'description' => "Flavorlab Appleberry Syrup (Halal, 760 ml) — sirup perpaduan rasa apel segar dan buah berry yang manis-asam menyegarkan dengan aftertaste ringan.\n\nKarakter Rasa (Appleberry Flavor Profile):\n- Fresh Apple Notes\n- Sweet & Tangy Berry\n- Bright Fruity Finish",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a718f2eaeeb8.webp',
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $stockStatus = $item['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock';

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
                    'min_price' => $item['sell_price'],
                    'max_price' => $item['sell_price'],
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                    'channel' => 'all',
                    'is_consignment' => true,
                    'consignor_id' => $consignor->id,
                    'consignment_commission_type' => 'fixed_cost',
                    'consignment_commission_rate' => null,
                    'consignment_payout_price' => $item['buy_price'],
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($catMap[$item['cat']]);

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
                    'consignment_payout_price' => $item['buy_price'],
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                ]
            );

            if (! empty($item['photo'])) {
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
            }

            $product->syncPricesFromVariants();
        }
    }
}
