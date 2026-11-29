<?php

namespace App\Http\Middleware;

use App\Support\StaffAccess;
use Closure;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cegah akun staf membuka menu admin di luar daftar StaffAccess lewat URL langsung.
 */
class RestrictStaffPanelAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! StaffAccess::isRestricted()) {
            return $next($request);
        }

        $class = StaffAccess::classForRoute($request->route()?->getName());

        if ($class !== null && ! StaffAccess::allows($class)) {
            Notification::make()
                ->title('Menu khusus Owner')
                ->body('Akun staf tidak memiliki akses ke halaman tersebut.')
                ->warning()
                ->send();

            return redirect()->to(Filament::getCurrentOrDefaultPanel()->getUrl());
        }

        return $next($request);
    }
}
