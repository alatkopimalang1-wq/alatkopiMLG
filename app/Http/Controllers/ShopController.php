<?php

namespace App\Http\Controllers;

use App\Filament\Pages\ManageDesktopMegaMenu;
use App\Filament\Pages\ManageEquipmentBrands;
use App\Models\Category;
use App\Models\EquipmentBundle;
use App\Models\FixedBundle;
use App\Models\MarketplaceAccount;
use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function categories(): Response
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $navCategories = $settings['desktop_mega_menu_categories']
            ?? ManageDesktopMegaMenu::getDefaultCategories();

        return Inertia::render('categories/index', [
            'navCategories' => $navCategories,
        ]);
    }

    public function index(Request $request): Response
    {
        $catSlug = (string) $request->input('category', '');
        $search = trim((string) $request->input('q', ''));
        $series = (string) $request->input('series', '');
        $brand = trim((string) $request->input('brand', ''));
        $preorder = trim((string) $request->input('preorder', ''));
        $sort = (string) $request->input('sort', 'featured');

        $selectedCategory = $catSlug !== '' ? Category::where('slug', $catSlug)->first() : null;
        $isFixedBundleFilter = $catSlug === 'paket-bundling' || $series === 'paket-bundling';
        $isCustomBundleCategory = $selectedCategory !== null
            && $catSlug !== 'paket-bundling'
            && $catSlug !== 'paket-custom-bundling'
            && EquipmentBundle::active()->where('category_id', $selectedCategory->id)->exists();
        $isCustomBundleFilter = $catSlug === 'paket-custom-bundling' || $isCustomBundleCategory;

        $isBundleFilter = $isFixedBundleFilter || $isCustomBundleFilter;
        $includeAllBundles = empty($catSlug) && empty($series) && (empty($brand) || $brand === 'all') && $preorder !== 'preorder';

        $bundleCards = collect();
        if ($isBundleFilter || $includeAllBundles) {
            $customCards = collect();
            if ($isCustomBundleFilter || $includeAllBundles) {
                $bundleQuery = EquipmentBundle::active()
                    ->with(['category', 'slots.category', 'slots.items.variant'])
                    ->orderBy('sort_order')
                    ->orderByDesc('id');

                if ($isCustomBundleCategory && $selectedCategory) {
                    $bundleQuery->where('category_id', $selectedCategory->id);
                }

                if ($search !== '') {
                    $bundleQuery->where(function ($bq) use ($search) {
                        $bq->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }

                $customCards = $bundleQuery->get()->map(fn (EquipmentBundle $b) => $b->toProductCardArray());
            }

            $fixedCards = collect();
            if ($isFixedBundleFilter || $includeAllBundles) {
                $fixedQuery = FixedBundle::active()
                    ->with(['items.product.primaryImage', 'items.variant'])
                    ->orderBy('sort_order')
                    ->orderByDesc('id');

                if ($search !== '') {
                    $fixedQuery->where(function ($fq) use ($search) {
                        $fq->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }

                $fixedCards = $fixedQuery->get()->map(fn (FixedBundle $b) => $b->toProductCardArray());
            }
            $bundleCards = $fixedCards->concat($customCards)->values();
        }

        if ($isBundleFilter) {
            $products = new \Illuminate\Pagination\LengthAwarePaginator(
                $bundleCards->values(),
                $bundleCards->count(),
                24,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $query = Product::active()->forWebsite()->with(['primaryImage', 'variants', 'images', 'categories']);

            // Search
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('tasting_notes', 'like', "%{$search}%")
                        ->orWhere('origin', 'like', "%{$search}%");
                });
            }

            // Filter by category slug (support hierarchy: parent includes children)
            if ($catSlug !== '') {
                $category = Category::where('slug', $catSlug)->first();
                if ($category) {
                    $categoryIds = Category::where('id', $category->id)
                        ->orWhere('parent_id', $category->id)
                        ->pluck('id');

                    $query->whereHas('categories', function ($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    });
                } else {
                    $query->whereHas('categories', function ($q) use ($catSlug) {
                        $q->where('slug', $catSlug);
                    });
                }
            }

            // Filter by series
            if ($series !== '') {
                $query->where(function ($q) use ($series) {
                    $q->where('series', $series)
                        ->orWhereHas('categories', function ($cq) use ($series) {
                            $cq->where('slug', $series);
                        });
                });
            }

            // Filter by process
            if ($process = $request->input('process')) {
                $query->where('process', 'like', "%{$process}%");
            }

            // Filter by brand (origin)
            if ($brand !== '' && $brand !== 'all') {
                $query->where(function ($q) use ($brand) {
                    $q->where('origin', $brand)
                        ->orWhere('name', 'like', "%{$brand}%");
                });
            }

            // Filter by Pre-Order / Non Pre-Order
            if ($preorder === 'preorder') {
                $query->where('is_preorder', true);
            } elseif ($preorder === 'non_preorder') {
                $query->where('is_preorder', false);
            }

            // Sort
            match ($sort) {
                'price_asc' => $query->orderBy('min_price', 'asc'),
                'price_desc' => $query->orderBy('min_price', 'desc'),
                'newest' => $query->orderBy('released_at', 'desc'),
                'name' => $query->orderBy('name', 'asc'),
                default => $query->orderBy('is_featured', 'desc')->orderBy('id', 'desc'),
            };

            $products = $query->paginate(25)->withQueryString();

            if ($products->currentPage() === 1 && $bundleCards->isNotEmpty()) {
                $merged = $bundleCards->concat($products->getCollection())->values();
                $products->setCollection($merged);
                $products = new \Illuminate\Pagination\LengthAwarePaginator(
                    $merged,
                    $products->total() + $bundleCards->count(),
                    $products->perPage(),
                    $products->currentPage(),
                    ['path' => $request->url(), 'query' => $request->query()]
                );
            }
        }

        $categories = Category::withCount('products')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function ($cat) {
                return [
                    'id' => $cat->id,
                    'name' => $cat->getTranslation('name') ?: (is_array($cat->name) ? ($cat->name['id'] ?? reset($cat->name)) : $cat->name),
                    'slug' => $cat->slug,
                    'parent_id' => $cat->parent_id,
                    'type' => $cat->type,
                    'icon' => $cat->icon,
                    'sort_order' => $cat->sort_order,
                    'products_count' => $cat->products_count,
                ];
            });

        return Inertia::render('shop/index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => array_values(ManageEquipmentBrands::getBrandOptions()),
            'filters' => [
                'q' => $request->input('q', ''),
                'category' => $request->input('category', ''),
                'series' => $request->input('series', ''),
                'brand' => $request->input('brand', ''),
                'preorder' => $preorder,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(string $slug): Response
    {
        $product = Product::active()
            ->forWebsite()
            ->where('slug', $slug)
            ->with(['primaryImage', 'variants', 'images', 'categories'])
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->forWebsite()
            ->where('id', '!=', $product->id)
            ->where('series', $product->series)
            ->with(['primaryImage', 'variants', 'images'])
            ->take(4)
            ->get();

        if (blank($product->shopee_url)) {
            $shopeeMapping = MarketplaceProductMapping::query()
                ->where('product_id', $product->id)
                ->where('platform', 'shopee')
                ->where('sync_status', 'synced')
                ->whereNotNull('marketplace_product_id')
                ->orderByRaw("CASE WHEN marketplace_status = 'ACTIVATE' THEN 0 ELSE 1 END")
                ->first(['marketplace_product_id']);

            $shopeeShopId = $shopeeMapping
                ? MarketplaceAccount::where('platform', 'shopee')->value('shop_id')
                : null;

            if ($shopeeMapping && $shopeeShopId) {
                $product->shopee_url = "https://shopee.co.id/product/{$shopeeShopId}/{$shopeeMapping->marketplace_product_id}";
            }
        }

        if (blank($product->tokopedia_url)) {
            $tiktokMapping = MarketplaceProductMapping::query()
                ->where('product_id', $product->id)
                ->where('platform', 'tiktok')
                ->where('sync_status', 'synced')
                ->whereNotNull('marketplace_product_id')
                ->orderByRaw("CASE WHEN marketplace_status = 'ACTIVATE' THEN 0 ELSE 1 END")
                ->first(['marketplace_product_id', 'marketplace_product_name']);

            if ($tiktokMapping) {
                $productSlug = Str::slug($tiktokMapping->marketplace_product_name ?: $product->name ?: 'produk');
                $product->tokopedia_url = "https://www.tokopedia.com/archive-alatkopimalang-1636511522/{$productSlug}-{$tiktokMapping->marketplace_product_id}";
            }
        }

        return Inertia::render('shop/show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'marketplaceDefaults' => [
                'tokopedia' => Setting::get('tokopedia') ?: 'https://tk.tokopedia.com/ZStJWH2Wg/',
                'shopee' => Setting::get('shopee') ?: 'https://shopee.co.id/alatkopimalang',
            ],
        ]);
    }

    public function liveSearch(Request $request): JsonResponse
    {
        $q = trim($request->input('q', ''));

        if (empty($q)) {
            $recommended = Product::active()
                ->forWebsite()
                ->where('is_featured', true)
                ->with(['variants', 'images'])
                ->take(4)
                ->get();

            return response()->json([
                'trending' => [
                    'Gunung Kawi Anaerobic',
                    'Espresso Houseblend',
                    'Gayo Wine Natural',
                    'Flores Bajawa',
                    'C.Y.B.R Custom Blend',
                    'V60 Pour Over',
                    'Drip Bag Kawi',
                ],
                'recommended' => $recommended,
                'products' => [],
                'guides' => [],
            ]);
        }

        $products = Product::active()
            ->forWebsite()
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('tasting_notes', 'like', "%{$q}%")
                    ->orWhere('origin', 'like', "%{$q}%")
                    ->orWhere('process', 'like', "%{$q}%")
                    ->orWhere('series', 'like', "%{$q}%");
            })
            ->with(['variants', 'images'])
            ->take(8)
            ->get();

        $fixedBundles = FixedBundle::active()
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->with(['items.product.primaryImage', 'items.variant'])
            ->take(4)
            ->get()
            ->map(fn (FixedBundle $b) => $b->toProductCardArray());

        $bundles = EquipmentBundle::active()
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->with(['slots.category', 'slots.items.variant'])
            ->take(4)
            ->get()
            ->map(fn (EquipmentBundle $b) => $b->toProductCardArray());

        return response()->json([
            'query' => $q,
            'products' => $fixedBundles->concat($bundles)->concat($products)->take(10)->values(),
            'guides' => [],
        ]);
    }
}
