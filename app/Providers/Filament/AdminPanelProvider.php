<?php

namespace App\Providers\Filament;

use Crumbls\Layup\LayupPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Wallacemartinss\FilamentIconPicker\FilamentIconPickerPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->spa(hasPrefetching: true)
            ->profile(isSimple: false)
            ->brandName('Alat Kopi Malang Admin')
            ->brandLogo(fn () => asset('brand/logo-circle.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('favicon-32x32.png?v=20261126'))
            ->maxContentWidth('full')
            ->colors([
                'primary' => [
                    50 => '#eef4ff',
                    100 => '#dce8ff',
                    200 => '#c0d6ff',
                    300 => '#94bcff',
                    400 => '#6196ff',
                    500 => '#3f6ad8',
                    600 => '#2c53c5',
                    700 => '#2342a4',
                    800 => '#223886',
                    900 => '#20336e',
                    950 => '#162146',
                ],
                'gray' => Color::Slate,
            ])
            ->font('Plus Jakarta Sans', url: 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap')
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('filament.components.draggable-modal'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('filament.components.top-loading-bar'),
            )
            ->plugin(LayupPlugin::make())
            ->plugin(FilamentIconPickerPlugin::make())
            ->navigationGroups([
                'Katalog & Toko',
                'Pesanan',
                'Laporan',
                'Halaman Awal',
                'Konten & Media',
                'Navigasi',
                'Pengaturan',
            ])
            ->navigationItems([
                NavigationItem::make('Aplikasi POS (Kasir)')
                    ->key('pos.index')
                    ->url(fn (): string => route('pos.index'))
                    ->icon('heroicon-o-computer-desktop')
                    ->group('Pengaturan')
                    ->sort(20)
                    ->visible(fn (): bool => auth()->user()?->hasPosAccess() ?? false)
                    ->openUrlInNewTab(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\RestrictStaffPanelAccess::class,
            ]);
    }
}
