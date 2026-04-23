<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink($validated);

        $statusMessages = [
            Password::RESET_LINK_SENT => 'Tautan reset password telah dikirim ke email Anda.',
            Password::INVALID_USER => 'Email tidak terdaftar.',
            Password::RESET_THROTTLED => 'Terlalu banyak permintaan. Coba lagi nanti.',
        ];

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', $statusMessages[$status]);
        }

        return back()->withErrors([
            'email' => $statusMessages[$status] ?? 'Gagal mengirim tautan reset password.',
        ]);
    }
}
