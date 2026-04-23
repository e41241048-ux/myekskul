<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }

        $user = User::query()->findOrFail($userId);

        return view('superadmin.profil.index', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }

        $user = User::query()->findOrFail($userId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_wa' => ['nullable', 'string', 'max:30'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto_path && Storage::disk('public')->exists($user->foto_path)) {
                Storage::disk('public')->delete($user->foto_path);
            }

            $validated['foto_path'] = $request->file('foto')->store('profil-user', 'public');
        }

        unset($validated['foto']);

        $user->update($validated);

        return back()->with('success', 'Profil superadmin berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }

        $user = User::query()->findOrFail($userId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $wantsPasswordChange = ! empty($validated['current_password'])
            || ! empty($validated['password'])
            || ! empty($request->input('password_confirmation'));

        if ($wantsPasswordChange) {
            if (empty($validated['current_password'])) {
                return back()->withErrors([
                    'current_password' => 'Password lama wajib diisi.',
                ]);
            }

            if (empty($validated['password'])) {
                return back()->withErrors([
                    'password' => 'Password baru wajib diisi.',
                ]);
            }

            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Password lama tidak sesuai.',
                ]);
            }

            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->save();

        return back()->with('success_account', 'Data superadmin berhasil diperbarui.');
    }
}
