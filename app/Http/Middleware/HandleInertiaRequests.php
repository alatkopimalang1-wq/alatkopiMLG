<?php

namespace App\Http\Middleware;

use App\Filament\Pages\ManageDesktopMegaMenu;
use App\Filament\Pages\ManageFooterSettings;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $settings = Cache::remember('inertia_shared_settings', 3600, function (): array {
            return Setting::all()->pluck('value', 'key')->toArray();
        });

        $navCategories = Cache::remember('inertia_nav_categories', 3600, function () {
            return Category::whereNull('parent_id')
                ->with(['children' => fn ($q) => $q->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get();
        });

        $megaMenuCategories = $settings['desktop_mega_menu_categories'] ?? ManageDesktopMegaMenu::getDefaultCategories();
        $footerSettings = $settings['footer_settings'] ?? ManageFooterSettings::defaultFooterSettings();

        // Exclude large page-specific & already-shared blobs from global settings payload
        $lightSettings = array_filter(
            $settings,
            static fn ($key): bool => ! str_starts_with((string) $key, 'page_')
                && ! in_array($key, [
                    'desktop_mega_menu_categories',
                    'footer_settings',
                    'home_flash_sale_items',
                    'home_new_release_items',
                    'home_back_in_stock_items',
                    'home_rec_product_ids',
                ], true),
            ARRAY_FILTER_USE_KEY
        );

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => app()->getLocale(),
            'settings' => $lightSettings,
            'navCategories' => $navCategories,
            'desktopMegaMenuCategories' => $megaMenuCategories,
            'navbarCategories' => $megaMenuCategories,
            'footerSettings' => $footerSettings,
            'auth' => [
                'user' => $request->user(),
            ],
            'reservedStockByVariant' => fn (): array => $request->user()
                ? Order::getUserPendingReservedStock($request->user()->id)
                : [],
            'metaPixelId' => config('services.meta_pixel.id'),
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
