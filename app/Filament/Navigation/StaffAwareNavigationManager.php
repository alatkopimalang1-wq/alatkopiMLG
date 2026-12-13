<?php

namespace App\Filament\Navigation;

use App\Support\StaffAccess;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationManager;

/**
 * Sidebar admin: akun staf hanya melihat menu yang diizinkan di StaffAccess.
 */
class StaffAwareNavigationManager extends NavigationManager
{
    /**
     * @return array<NavigationGroup>
     */
    public function get(): array
    {
        $groups = parent::get();

        if (! StaffAccess::isRestricted()) {
            return $groups;
        }

        return collect($groups)
            ->map(function (NavigationGroup $group): ?NavigationGroup {
                $items = collect($group->getItems())
                    ->filter(function (NavigationItem $item): bool {
                        if ($item->getKey() === 'pos.index' || $item->getLabel() === 'Aplikasi POS (Kasir)') {
                            return (bool) (auth()->user()?->hasPosAccess());
                        }

                        return StaffAccess::allows($item->getKey());
                    })
                    ->map(function (NavigationItem $item): NavigationItem {
                        if (auth()->user()?->isNofanStaff() && $item->getKey() === \App\Filament\Pages\LaporanKomisiNofan::class) {
                            $item->label('Komisi Saya');
                        }

                        return $item;
                    })
                    ->values();

                return $items->isEmpty() ? null : $group->items($items->all());
            })
            ->filter()
            ->values()
            ->all();
    }
}
