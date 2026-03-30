<?php

namespace App\Http\Middleware;

use App\Models\Organisasi;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class EnsureSuperadmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $role = $user->role ?? 'admin';
        if ($role !== 'superadmin') {
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            abort(403);
        }

        if (! Session::has('active_organisasi_id')) {
            // 0 means: all organizations (no tenant filter)
            Session::put('active_organisasi_id', 0);
        }

        // Provide common superadmin view data for shared layouts/components.
        // Per-view data passed from controllers will override these defaults.
        $organisasiList = Organisasi::query()->orderBy('nama')->get();
        $activeOrganisasiId = (int) Session::get('active_organisasi_id', 0);
        view()->share(compact('organisasiList', 'activeOrganisasiId'));

        return $next($request);
    }
}
