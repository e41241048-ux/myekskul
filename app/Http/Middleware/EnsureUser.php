<?php

namespace App\Http\Middleware;

use App\Models\Anggota;
use App\Models\Organisasi;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $role = $user->role ?? 'admin';

        if ($role !== 'user') {
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'superadmin') {
                return redirect()->route('superadmin.dashboard');
            }

            abort(403);
        }

        $organisasiId = (int) ($user->organisasi_id ?? 0);
        if ($organisasiId <= 0) {
            abort(403);
        }

        // Check user active
        if (property_exists($user, 'is_active') && ! $user->is_active) {
            abort(403);
        }

        // Check organisasi exists and not soft-deleted
        $orgExists = Organisasi::withoutGlobalScopes()->where('id', $organisasiId)->whereNull('deleted_at')->exists();
        if (! $orgExists) {
            abort(403);
        }

        $email = (string) ($user->email ?? '');
        if ($email === '') {
            abort(403);
        }

        $isRegisteredAnggota = Anggota::withoutGlobalScopes()
            ->where('organisasi_id', $organisasiId)
            ->where('email', $email)
            ->exists();

        if (! $isRegisteredAnggota) {
            abort(403);
        }

        return $next($request);
    }
}
