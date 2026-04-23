<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\BukuKas;
use App\Models\PeminjamanKas;
use Illuminate\Http\Request;

class PeminjamanKasController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = PeminjamanKas::query()
            ->with(['bukuKas', 'bukuKasBayar', 'anggota'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhere('nominal', 'like', "%{$search}%")
                    ->orWhere('jatuh_tempo', 'like', "%{$search}%")
                    ->orWhere('tanggal_kembali', 'like', "%{$search}%")
                    ->orWhereHas('anggota', function ($qa) use ($search) {
                        $qa->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nta', 'like', "%{$search}%");
                    });
            });
        }

        $peminjamanKas = $query->paginate($perPage)->withQueryString();

        return view('admin.peminjaman-kas.index', compact('peminjamanKas'));
    }

    public function create()
    {
        $anggota = Anggota::query()->orderBy('nama_lengkap')->get();

        return view('admin.peminjaman-kas.create', compact('anggota'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => ['required', 'integer', 'min:1', 'exists:anggota,id'],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'jatuh_tempo' => ['nullable', 'date'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['anggota_id']);
        $nominal = (float) $validated['nominal'];

        $totalMasuk = (float) BukuKas::query()->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (float) BukuKas::query()->where('jenis', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        if ($nominal > $saldo) {
            return back()
                ->withErrors(['nominal' => 'Saldo kas tidak mencukupi untuk nominal pinjam ini.'])
                ->withInput();
        }

        $bukuKasKeluar = BukuKas::create([
            'tanggal' => $validated['tanggal'],
            'jenis' => 'keluar',
            'nominal' => $nominal,
            'keterangan' => 'Pengeluaran untuk peminjaman kas: ' . $anggota->nama_lengkap,
        ]);

        PeminjamanKas::create([
            'bukukas_id' => $bukuKasKeluar->id,
            'anggota_id' => $anggota->id,
            'tanggal' => $validated['tanggal'],
            'nominal' => $nominal,
            'keterangan' => $validated['keterangan'] ?? null,
            'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
            'tanggal_kembali' => null,
        ]);

        return redirect()
            ->route('adminpeminjamankas')
            ->with('success', 'Data peminjaman kas berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $peminjamanKas = PeminjamanKas::query()
            ->with(['anggota', 'bukuKas', 'bukuKasBayar'])
            ->findOrFail((int) $validated['id']);

        return view('admin.peminjaman-kas.edit', compact('peminjamanKas'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'jatuh_tempo' => ['nullable', 'date'],
            'tanggal_kembali' => ['nullable', 'date'],
        ]);

        $peminjamanKas = PeminjamanKas::query()
            ->with(['anggota', 'bukuKasBayar'])
            ->findOrFail((int) $validated['id']);

        $peminjamanKas->jatuh_tempo = $validated['jatuh_tempo'] ?? null;
        $peminjamanKas->tanggal_kembali = $validated['tanggal_kembali'] ?? null;

        if ($peminjamanKas->tanggal_kembali) {
            $keteranganBayar = 'Bayar hutang peminjaman kas: ' . ($peminjamanKas->anggota?->nama_lengkap ?? '-');

            if ($peminjamanKas->bukukas_bayar_id) {
                $peminjamanKas->bukuKasBayar?->update([
                    'tanggal' => $peminjamanKas->tanggal_kembali,
                    'jenis' => 'masuk',
                    'nominal' => (float) $peminjamanKas->nominal,
                    'keterangan' => $keteranganBayar,
                ]);
            } else {
                $bukuKasMasuk = BukuKas::create([
                    'tanggal' => $peminjamanKas->tanggal_kembali,
                    'jenis' => 'masuk',
                    'nominal' => (float) $peminjamanKas->nominal,
                    'keterangan' => $keteranganBayar,
                ]);

                $peminjamanKas->bukukas_bayar_id = $bukuKasMasuk->id;
            }
        } else {
            if ($peminjamanKas->bukukas_bayar_id) {
                $peminjamanKas->bukuKasBayar?->delete();
                $peminjamanKas->bukukas_bayar_id = null;
            }
        }

        $peminjamanKas->save();

        return redirect()
            ->route('adminpeminjamankas')
            ->with('success', 'Data peminjaman kas berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $peminjamanKas = PeminjamanKas::query()
            ->with(['bukuKas', 'bukuKasBayar'])
            ->findOrFail((int) $validated['id']);

        $peminjamanKas->bukuKasBayar?->delete();
        $peminjamanKas->bukuKas?->delete();

        return redirect()
            ->route('adminpeminjamankas')
            ->with('success', 'Data peminjaman kas berhasil dihapus.');
    }
}
