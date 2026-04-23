<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $role = $user->role ?? 'admin';
        $intendedUrl = (string) $request->session()->get('url.intended', '');
        $intendedPath = (string) parse_url($intendedUrl, PHP_URL_PATH);

        if ($role === 'superadmin') {
            if ($intendedPath !== '' && str_starts_with($intendedPath, '/superadmin')) {
                return redirect()->intended(route('superadmin.dashboard'));
            }

            $request->session()->forget('url.intended');

            return redirect()->route('superadmin.dashboard');
        }

        if ($role === 'user') {
            $request->session()->put('profile_completion_prompt', true);
            if ($intendedPath !== '' && str_starts_with($intendedPath, '/users')) {
                return redirect()->intended(route('users.dashboard.index'));
            }

            $request->session()->forget('url.intended');

            return redirect()->route('users.dashboard.index');
        }

        if ($intendedPath !== '' && str_starts_with($intendedPath, '/admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $request->session()->forget('url.intended');

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
