<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrganisasiContext
{
    public static function activeOrganisasiId(): ?int
    {
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        if (($user->role ?? 'admin') === 'superadmin') {
            $active = (int) Session::get('active_organisasi_id', 0);

            return $active === 0 ? null : $active;
        }

        return (int) ($user->organisasi_id ?? 0) ?: null;
    }
}
