<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->string('tab')->lower()->value();
        if (! in_array($tab, ['masuk', 'keluar'], true)) {
            $tab = 'masuk';
        }

        $perPageMasuk = (int) $request->input('perPage_masuk', 10);
        $perPageKeluar = (int) $request->input('perPage_keluar', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPageMasuk, $allowedPerPage, true)) {
            $perPageMasuk = 10;
        }
        if (! in_array($perPageKeluar, $allowedPerPage, true)) {
            $perPageKeluar = 10;
        }

        $searchMasuk = trim((string) $request->input('search_masuk', ''));
        $searchKeluar = trim((string) $request->input('search_keluar', ''));

        $masukQuery = SuratMasuk::query()->orderByDesc('tanggal')->orderByDesc('id');
        if ($searchMasuk !== '') {
            $masukQuery->where(function ($q) use ($searchMasuk) {
                $q->where('tanggal', 'like', "%{$searchMasuk}%")
                    ->orWhere('no_surat', 'like', "%{$searchMasuk}%")
                    ->orWhere('pengirim', 'like', "%{$searchMasuk}%")
                    ->orWhere('perihal', 'like', "%{$searchMasuk}%");
            });
        }

        $keluarQuery = SuratKeluar::query()->orderByDesc('tanggal')->orderByDesc('id');
        if ($searchKeluar !== '') {
            $keluarQuery->where(function ($q) use ($searchKeluar) {
                $q->where('tanggal', 'like', "%{$searchKeluar}%")
                    ->orWhere('no_surat', 'like', "%{$searchKeluar}%")
                    ->orWhere('tujuan', 'like', "%{$searchKeluar}%")
                    ->orWhere('perihal', 'like', "%{$searchKeluar}%");
            });
        }

        $suratMasuk = $masukQuery
            ->paginate($perPageMasuk, ['*'], 'masuk_page')
            ->withQueryString();

        $suratKeluar = $keluarQuery
            ->paginate($perPageKeluar, ['*'], 'keluar_page')
            ->withQueryString();

        return view('admin.surat.index', compact('tab', 'suratMasuk', 'suratKeluar'));
    }

    public function create(Request $request)
    {
        $type = $request->string('type')->lower()->value();
        if (! in_array($type, ['masuk', 'keluar'], true)) {
            $type = 'masuk';
        }

        return view('admin.surat.create', compact('type'));
    }

    public function store(Request $request)
    {
        $type = $request->string('type')->lower()->value();
        if (! in_array($type, ['masuk', 'keluar'], true)) {
            $type = 'masuk';
        }

        if ($type === 'masuk') {
            $validated = $request->validate([
                'type' => ['required', Rule::in(['masuk'])],
                'tanggal' => ['required', 'date'],
                'no_surat' => ['required', 'string', 'max:150'],
                'pengirim' => ['required', 'string', 'max:150'],
                'perihal' => ['required', 'string', 'max:255'],
            ]);

            SuratMasuk::create(collect($validated)->except('type')->all());

            return redirect()
                ->route('adminsurat', ['tab' => 'masuk'])
                ->with('success', 'Surat Masuk berhasil ditambahkan.');
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(['keluar'])],
            'tanggal' => ['required', 'date'],
            'no_surat' => ['required', 'string', 'max:150'],
            'tujuan' => ['required', 'string', 'max:150'],
            'perihal' => ['required', 'string', 'max:255'],
        ]);

        SuratKeluar::create(collect($validated)->except('type')->all());

        return redirect()
            ->route('adminsurat', ['tab' => 'keluar'])
            ->with('success', 'Surat Keluar berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $type = $validated['type'];

        $surat = $type === 'masuk'
            ? SuratMasuk::query()->findOrFail((int) $validated['id'])
            : SuratKeluar::query()->findOrFail((int) $validated['id']);

        return view('admin.surat.edit', compact('type', 'surat'));
    }

    public function update(Request $request)
    {
        $type = $request->string('type')->lower()->value();
        if (! in_array($type, ['masuk', 'keluar'], true)) {
            $type = 'masuk';
        }

        if ($type === 'masuk') {
            $validated = $request->validate([
                'type' => ['required', Rule::in(['masuk'])],
                'id' => ['required', 'integer', 'min:1'],
                'tanggal' => ['required', 'date'],
                'no_surat' => ['required', 'string', 'max:150'],
                'pengirim' => ['required', 'string', 'max:150'],
                'perihal' => ['required', 'string', 'max:255'],
            ]);

            $surat = SuratMasuk::query()->findOrFail((int) $validated['id']);
            $surat->update(collect($validated)->except(['type', 'id'])->all());

            return redirect()
                ->route('adminsurat', ['tab' => 'masuk'])
                ->with('success', 'Surat Masuk berhasil diupdate.');
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(['keluar'])],
            'id' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'no_surat' => ['required', 'string', 'max:150'],
            'tujuan' => ['required', 'string', 'max:150'],
            'perihal' => ['required', 'string', 'max:255'],
        ]);

        $surat = SuratKeluar::query()->findOrFail((int) $validated['id']);
        $surat->update(collect($validated)->except(['type', 'id'])->all());

        return redirect()
            ->route('adminsurat', ['tab' => 'keluar'])
            ->with('success', 'Surat Keluar berhasil diupdate.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['type'] === 'masuk') {
            SuratMasuk::query()->whereKey((int) $validated['id'])->delete();

            return redirect()
                ->route('adminsurat', ['tab' => 'masuk'])
                ->with('success', 'Surat Masuk berhasil dihapus.');
        }

        SuratKeluar::query()->whereKey((int) $validated['id'])->delete();

        return redirect()
            ->route('adminsurat', ['tab' => 'keluar'])
            ->with('success', 'Surat Keluar berhasil dihapus.');
    }
}
