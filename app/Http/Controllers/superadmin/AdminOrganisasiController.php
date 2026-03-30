<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminOrganisasiController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'organisasi_id' => ['required', 'integer', 'exists:organisasi,id'],
        ]);


        $admin = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'admin',
            'organisasi_id' => (int) $validated['organisasi_id'],
            'is_active' => true,
        ]);

        ActivityLogger::log('created', 'Tambah admin organisasi: ' . $validated['email'], $admin);

        return redirect()
            ->route('superadmin.organisasi.index')
            ->with('success', 'Admin organisasi berhasil dibuat.');
    }
}
