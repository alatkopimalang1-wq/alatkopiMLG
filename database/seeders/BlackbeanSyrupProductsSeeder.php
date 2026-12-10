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

class BlackbeanSyrupProductsSeeder extends Seeder
{
    public function run(): void
    {
        $consignor = Consignor::firstOrCreate(
            ['name' => 'Blackbean'],
            [
                'code' => 'BBN01',
                'default_commission_type' => 'fixed_cost',
                'default_commission_rate' => 15.00,
                'notes' => 'Mitra konsinyasi Blackbean Syrup.',
                'is_active' => true,
            ]
        );

        $bahanBaku = Category::where('slug', 'bahan-baku')->first()
            ?? Category::create(['name' => ['id' => 'Bahan Baku', 'en' => 'Bahan Baku'], 'slug' => 'bahan-baku', 'parent_id' => null]);

        $sirup = Category::where('slug', 'sirup')->first()
            ?? Category::create(['name' => ['id' => 'Sirup', 'en' => 'Sirup'], 'slug' => 'sirup', 'parent_id' => null]);

        $categoryIds = [$bahanBaku->id, $sirup->id];

        $description = <<<'TEXT'
BREWCHAIN - BLACKBEAN SYRUP PREMIUM (HALAL & P-IRT)

Sirup Blackbean premium asal Indonesia yang dirancang khusus untuk industri minuman modern dengan kualitas terbaik. Diformulasikan oleh barista dan pelaku industri kopi berpengalaman untuk menjaga konsistensi rasa, warna, dan aroma di setiap sajian.

Rekomendasi Penggunaan:
- Latte, Coffee, Cold Brew, & Espresso-based drinks
- Frappe, Milkshake, Chocolate, & Matcha
- Mocktail, Tea, & Soda
- Cocok untuk kebutuhan Hotel, Restaurant, dan Café (HoReCa)

Detail Produk:
- Merek: Blackbean
- Tersedia 25+ Variasi Rasa Premium
- Masa Simpan: 18 Bulan
- Sertifikasi: Halal & P-IRT
TEXT;

        $shortDescription = Str::limit(
            'Blackbean Syrup Premium (Halal & P-IRT) — sirup konsentrat berkualitas tinggi untuk kopi, latte, frappe, mocktail, dan kebutuhan HoReCa.',
            155
        );

        $items = [
            ['name' => 'Blackbean Syrup Peach 750 ML', 'weight_grams' => 1000, 'sku' => 'bbeanpeach', 'buy_price' => 68000, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a08438e349a5.jpg'],
            ['name' => 'Blackbean Syrup Watermelon 750 ML', 'weight_grams' => 1000, 'sku' => 'bbeanwtrmln', 'buy_price' => 68000, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a08438e349a5.jpg'],
            ['name' => 'Blackbean Syrup Honeydew (Melon) 750 ml', 'weight_grams' => 1000, 'sku' => 'bbeanmelon', 'buy_price' => 68000, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a08438e349a5.jpg'],
            ['name' => 'Sample Black Bean Syrup 50 ML', 'weight_grams' => 100, 'sku' => 'BBSAMPLE50', 'buy_price' => 6000, 'sell_price' => 7000, 'stock_qty' => 42, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a08438e349a5.jpg'],
            ['name' => 'Gula Aren by Black Bean', 'weight_grams' => 1000, 'sku' => 'BBGLAREN', 'buy_price' => 65000, 'sell_price' => 78000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0842d5e262c.webp'],
            ['name' => 'Syrup Black Bean Butterscotch 750 ML', 'weight_grams' => 1000, 'sku' => 'BBBTTRSCTH750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0841d4652dc.webp'],
            ['name' => 'Syrup Black Bean Lychee 750 ML', 'weight_grams' => 1000, 'sku' => 'BBLHYC750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0841870ffd9.webp'],
            ['name' => 'Syrup Black Bean Blue Ocean 750 ML', 'weight_grams' => 1000, 'sku' => 'BBBLUOC750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a084129835bd.webp'],
            ['name' => 'Black Bean Simple Syrup 750 ML', 'weight_grams' => 1000, 'sku' => 'BBSIMSRP750ML', 'buy_price' => 26375, 'sell_price' => 55000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0840af0cabf.webp'],
            ['name' => 'Syrup Black Bean Dark Cherry 750 ML', 'weight_grams' => 1000, 'sku' => 'BBDRKCHR750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083ff82fd44.webp'],
            ['name' => 'Syrup Black Bean Strawberry 750 ML', 'weight_grams' => 1000, 'sku' => 'BBSTRAW750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083fabb0d1d.webp'],
            ['name' => 'Syrup Black Bean Sea Salt Caramel 750 ML', 'weight_grams' => 1000, 'sku' => 'BBSEASLTCR750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083f5a9d789.webp'],
            ['name' => 'Syrup Black Bean Mango 750 ML', 'weight_grams' => 1000, 'sku' => 'BBMNGO750', 'buy_price' => 6000, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083f25ba9c8.webp'],
            ['name' => 'Syrup Black Bean Lemon 750 ML', 'weight_grams' => 1000, 'sku' => 'BBLMN750', 'buy_price' => 34025, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083ed9deed7.webp'],
            ['name' => 'Syrup Black Bean Orange 750 ML', 'weight_grams' => 1000, 'sku' => 'BBORNG750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083ea1d7ade.webp'],
            ['name' => 'Syrup Black Bean Caramel 750 ML', 'weight_grams' => 1000, 'sku' => 'BBCRML750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083e2f4f54a.webp'],
            ['name' => 'Syrup Black Bean Vanilla 750 ML', 'weight_grams' => 1000, 'sku' => 'BBVNLA750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 3, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083dfc4af85.webp'],
            ['name' => 'Syrup Black Bean Hazelnut 750 ML', 'weight_grams' => 1000, 'sku' => 'BBHZL750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 3, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083dbc7d4a8.webp'],
            ['name' => 'Syrup Black Bean Mint 750 ML', 'weight_grams' => 1000, 'sku' => 'BBMINT750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083d7b463da.webp'],
            ['name' => 'Syrup Black Bean Pistachio 750 ML', 'weight_grams' => 1000, 'sku' => 'BBPTCO750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083d12d2104.webp'],
            ['name' => 'Syrup Black Bean Pineapple 750 ML', 'weight_grams' => 1000, 'sku' => 'BBPNAPL750', 'buy_price' => 6000, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083c8731361.webp'],
            ['name' => 'Syrup Black Bean Sakura 750ml', 'weight_grams' => 1000, 'sku' => 'BBSKR750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083c32b9245.webp'],
            ['name' => 'Syrup Black Bean Botanical Mint Citrus 750ML', 'weight_grams' => 1000, 'sku' => 'BBBMC750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083b9bdb4b0.webp'],
            ['name' => 'Syrup Black Bean Cocopandan 750 ML', 'weight_grams' => 1000, 'sku' => 'BBCCPD750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083b4576d99.webp'],
            ['name' => 'Syrup Black Bean Tamarind 750 ML', 'weight_grams' => 1000, 'sku' => 'BBTMRN750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 0, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083b00579b0.webp'],
            ['name' => 'Syrup Black Bean Mocha 750 ML', 'weight_grams' => 1000, 'sku' => 'BBMOCH750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 2, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083a71d6b59.webp'],
            ['name' => 'Syrup Black Bean Elderberry 750 ML', 'weight_grams' => 1000, 'sku' => 'BBELDBRY750', 'buy_price' => 62050, 'sell_price' => 73000, 'stock_qty' => 1, 'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a083859ac8d0.webp'],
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
                    'origin' => 'Blackbean',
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

            $product->categories()->sync($categoryIds);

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
