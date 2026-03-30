<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BukuKas;
use App\Support\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BukuKasController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = BukuKas::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhere('nominal', 'like', "%{$search}%");
            });
        }

        $totalMasuk = (float) BukuKas::query()->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (float) BukuKas::query()->where('jenis', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        $bukukas = $query->paginate($perPage)->withQueryString();

        return view('admin.bukukas.index', compact('bukukas', 'totalMasuk', 'totalKeluar', 'saldo'));
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = BukuKas::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhere('nominal', 'like', "%{$search}%");
            });
        }

        $totalMasuk = (float) BukuKas::query()->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (float) BukuKas::query()->where('jenis', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        // For PDF, we get all results, not paginated
        $bukukas = $query->get();

        $pdf = Pdf::loadView('admin.bukukas.pdf', compact('bukukas', 'totalMasuk', 'totalKeluar', 'saldo', 'search'));

        $filename = 'rekap-buku-kas-' . date('Y-m-d') . '.pdf';
        if ($search !== '') {
            $safeSearch = Str::slug($search, '-');
            $filename = 'rekap-buku-kas-search-' . $safeSearch . '-' . date('Y-m-d') . '.pdf';
        }

        return $pdf->download($filename);
    }

    private function buildRekapRows(?string $bulan): array
    {
        $range = null;

        $query = BukuKas::query();
        if ($bulan && $bulan !== 'all' && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $start = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()->toDateString();
            $end = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->endOfMonth()->toDateString();
            $query->whereBetween('tanggal', [$start, $end]);
            $range = ['start' => $start, 'end' => $end];
        }

        $rows = $query
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get()
            ->map(function (BukuKas $r) {
                $debet = $r->jenis === 'masuk' ? (float) $r->nominal : 0.0;
                $kredit = $r->jenis === 'keluar' ? (float) $r->nominal : 0.0;
                return (object) [
                    'tanggal' => $r->tanggal,
                    'tanggal_formatted' => $r->tanggal ? $r->tanggal->format('Y-m-d') : null,
                    'keterangan' => $r->keterangan,
                    'jenis' => $r->jenis,
                    'nominal' => (float) $r->nominal,
                    'debet' => $debet,
                    'kredit' => $kredit,
                    'debet_formatted' => number_format($debet, 0, ',', '.'),
                    'kredit_formatted' => number_format($kredit, 0, ',', '.'),
                ];
            })
            ->all();

        $saldo = 0.0;
        $withSaldo = [];
        foreach ($rows as $r) {
            $saldo += $r->debet;
            $saldo -= $r->kredit;
            $r->saldo = $saldo;
            $r->saldo_formatted = number_format($r->saldo, 0, ',', '.');
            $withSaldo[] = $r;
        }

        $totalMasuk = array_reduce($withSaldo, function ($carry, $it) { return $carry + $it->debet; }, 0.0);
        $totalKeluar = array_reduce($withSaldo, function ($carry, $it) { return $carry + $it->kredit; }, 0.0);

        return ['rows' => $withSaldo, 'totalMasuk' => $totalMasuk, 'totalKeluar' => $totalKeluar, 'saldo' => $saldo, 'range' => $range];
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = isset($validated['bulan']) ? (string) $validated['bulan'] : '';
        // showResult true when the form was submitted (even if bulan is empty meaning 'all')
        $showResult = $request->has('bulan');

        $bulanOptions = BukuKas::query()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->distinct()
            ->orderByDesc('bulan')
            ->limit(24)
            ->pluck('bulan')
            ->filter()
            ->values();

        $rows = collect();
        $totalMasuk = 0.0;
        $totalKeluar = 0.0;
        $saldo = 0.0;
        $range = null;

        if ($showResult) {
            $data = $this->buildRekapRows($bulan);
            $rows = collect($data['rows']);
            $totalMasuk = $data['totalMasuk'];
            $totalKeluar = $data['totalKeluar'];
            $saldo = $data['saldo'];
            $range = $data['range'];
        }

        return view('admin.rekapbukukas.index', [
            'bulanOptions' => $bulanOptions,
            'bulan' => $bulan,
            'showResult' => $showResult,
            'rows' => $rows,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'saldo' => $saldo,
            'range' => $range,
        ]);
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = $validated['bulan'] ?? '';
        $data = $this->buildRekapRows($bulan);

        // reuse existing bukukas PDF view for layout
        $pdf = Pdf::loadView('admin.bukukas.pdf', [
            'bukukas' => collect($data['rows']),
            'totalMasuk' => $data['totalMasuk'],
            'totalKeluar' => $data['totalKeluar'],
            'saldo' => $data['saldo'],
            'search' => 'bulan:' . $bulan,
        ]);

        $filename = 'rekap-buku-kas-' . $bulan . '.pdf';
        return $pdf->download($filename);
    }

    public function create()
    {
        return view('admin.bukukas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'string', 'in:masuk,keluar'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $bukukas = BukuKas::create($validated);

        $labelJenis = $bukukas->jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran';
        ActivityLogger::log('created', $labelJenis . ' kas: ' . $bukukas->keterangan, $bukukas);

        return redirect()
            ->route('adminbukukas')
            ->with('success', 'Data buku kas berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $bukukas = BukuKas::query()->findOrFail((int) $validated['id']);

        return view('admin.bukukas.edit', compact('bukukas'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'string', 'in:masuk,keluar'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $bukukas = BukuKas::query()->findOrFail((int) $validated['id']);
        $bukukas->update(collect($validated)->except('id')->all());

        $labelJenis = $bukukas->jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran';
        ActivityLogger::log('updated', 'Update ' . strtolower($labelJenis) . ' kas: ' . $bukukas->keterangan, $bukukas);

        return redirect()
            ->route('adminbukukas')
            ->with('success', 'Data buku kas berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $bukukas = BukuKas::query()->findOrFail((int) $validated['id']);
        $labelJenis = $bukukas->jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran';
        ActivityLogger::log('deleted', 'Hapus ' . strtolower($labelJenis) . ' kas: ' . $bukukas->keterangan, $bukukas);
        $bukukas->delete();

        return redirect()
            ->route('adminbukukas')
            ->with('success', 'Data buku kas berhasil dihapus.');
    }
}
