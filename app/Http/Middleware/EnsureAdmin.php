<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        // Ensure user account is active
        if (property_exists($user, 'is_active') && ! $user->is_active) {
            abort(403);
        }

        $role = $user->role ?? 'admin';
        if ($role !== 'admin') {
            if ($role === 'superadmin') {
                return redirect()->route('superadmin.dashboard');
            }

            abort(403);
        }

        return $next($request);
    }
}
