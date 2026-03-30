<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Organisasi;
use App\Models\ProfilOrganisasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (($user->role ?? 'admin') === 'superadmin') {
            return redirect()->route('superadmin.organisasi.index');
        }

        $organisasiId = (int) ($user->organisasi_id ?? 0);
        if (! $organisasiId) {
            abort(403);
        }

        $organisasi = Organisasi::query()->findOrFail($organisasiId);

        $profil = ProfilOrganisasi::query()->firstOrCreate([
            'organisasi_id' => $organisasiId,
        ], []);

        $needsSave = false;
        if (empty($profil->nama)) {
            $profil->nama = $organisasi->nama;
            $needsSave = true;
        }

        // Email di halaman admin bersifat read-only, jadi selalu sinkronkan dengan email akun admin.
        if (!empty($user->email) && $profil->email !== $user->email) {
            $profil->email = $user->email;
            $needsSave = true;
        }

        if ($needsSave) {
            $profil->save();
        }

        return view('admin.profil.index', compact('profil'));
    }

    public function updateOrganisasi(Request $request)
    {
        $user = Auth::user();

        if (($user->role ?? 'admin') === 'superadmin') {
            return redirect()->route('superadmin.organisasi.index');
        }

        $organisasiId = (int) ($user->organisasi_id ?? 0);
        if (! $organisasiId) {
            abort(403);
        }

        $organisasi = Organisasi::query()->findOrFail($organisasiId);

        $profil = ProfilOrganisasi::query()->firstOrCreate([
            'organisasi_id' => $organisasiId,
        ], []);

        // Pastikan data dasar tidak kosong agar konsisten dengan data di superadmin.
        if (empty($profil->nama)) {
            $profil->nama = $organisasi->nama;
        }
        if (!empty($user->email) && $profil->email !== $user->email) {
            $profil->email = $user->email;
        }

        $validated = $request->validate([
            'no_wa' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($profil->foto_path && Storage::disk('public')->exists($profil->foto_path)) {
                Storage::disk('public')->delete($profil->foto_path);
            }

            $validated['foto_path'] = $request->file('foto')->store('profil-organisasi', 'public');
        }

        unset($validated['foto']);

        $profil->fill($validated);
        $profil->save();

        return back()->with('success', 'Profil organisasi berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $userId = Auth::id();

        if (! $userId) {
            abort(403);
        }

        $user = User::query()->findOrFail($userId);

        if (($user->role ?? 'admin') === 'superadmin') {
            return redirect()->route('superadmin.organisasi.index');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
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

        return back()->with('success_account', 'Data admin berhasil diperbarui.');
    }
}
