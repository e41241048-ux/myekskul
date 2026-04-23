<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class PanelRouteHelper
{
    public static function isUserKelolaContext(): bool
    {
        return request()->is('users/kelola*');
    }

    public static function name(string $adminRouteName): string
    {
        $adminRouteName = (string) $adminRouteName;

        if (! self::isUserKelolaContext()) {
            return $adminRouteName;
        }

        // Only rewrite classic admin route names like: adminbukukas, adminbukukas.create, adminkegiatan.store
        // Do NOT rewrite names like admin.dashboard or admin.profil.*
        if (! preg_match('/^admin[a-z0-9_\-]+(\..+)?$/i', $adminRouteName)) {
            return $adminRouteName;
        }

        $candidate = preg_replace('/^admin/i', 'users.kelola.', $adminRouteName);
        if (is_string($candidate) && Route::has($candidate)) {
            return $candidate;
        }

        return $adminRouteName;
    }

    public static function route(string $adminRouteName, array $parameters = [], bool $absolute = true): string
    {
        return route(self::name($adminRouteName), $parameters, $absolute);
    }
}
