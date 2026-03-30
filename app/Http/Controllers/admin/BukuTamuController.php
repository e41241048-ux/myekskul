<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = BukuTamu::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%");
            });
        }

        $bukutamu = $query->paginate($perPage)->withQueryString();

        return view('admin.bukutamu.index', compact('bukutamu'));
    }

    public function create()
    {
        return view('admin.bukutamu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'keperluan' => ['required', 'string'],
        ]);

        BukuTamu::create($validated);

        return redirect()
            ->route('adminbukutamu')
            ->with('success', 'Buku tamu berhasil ditambahkan: ' . $validated['nama']);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $bukutamu = BukuTamu::query()->findOrFail((int) $validated['id']);

        return view('admin.bukutamu.edit', compact('bukutamu'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'keperluan' => ['required', 'string'],
        ]);

        $bukutamu = BukuTamu::query()->findOrFail((int) $validated['id']);
        $bukutamu->update(collect($validated)->except('id')->all());

        return redirect()
            ->route('adminbukutamu')
            ->with('success', 'Buku tamu berhasil diupdate: ' . $validated['nama']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $bukutamu = BukuTamu::query()->findOrFail((int) $validated['id']);
        $name = $bukutamu->nama;
        $bukutamu->delete();

        return redirect()
            ->route('adminbukutamu')
            ->with('success', 'Buku tamu berhasil dihapus: ' . $name);
    }
}
