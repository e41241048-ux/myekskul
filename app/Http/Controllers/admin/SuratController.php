<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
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

    private function buildRekapSurat(?string $bulan): array
    {
        $masukQuery = SuratMasuk::query();
        $keluarQuery = SuratKeluar::query();
        $range = null;

        if ($bulan && $bulan !== 'all' && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()->toDateString();
            $end   = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth()->toDateString();

            $masukQuery->whereBetween('tanggal', [$start, $end]);
            $keluarQuery->whereBetween('tanggal', [$start, $end]);
            $range = ['start' => $start, 'end' => $end];
        }

        $suratMasuk  = $masukQuery->orderByDesc('tanggal')->orderByDesc('id')->get();
        $suratKeluar = $keluarQuery->orderByDesc('tanggal')->orderByDesc('id')->get();

        return [
            'suratMasuk'  => $suratMasuk,
            'suratKeluar' => $suratKeluar,
            'range'       => $range,
        ];
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan      = $validated['bulan'] ?? '';
        $showResult = $request->has('bulan');

        // Collect distinct year-month options from both tables
        $bulanMasuk = SuratMasuk::query()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->distinct()
            ->orderByDesc('bulan')
            ->limit(24)
            ->pluck('bulan')
            ->filter()
            ->values();

        $bulanKeluar = SuratKeluar::query()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->distinct()
            ->orderByDesc('bulan')
            ->limit(24)
            ->pluck('bulan')
            ->filter()
            ->values();

        $bulanOptions = $bulanMasuk->merge($bulanKeluar)->unique()->sortDesc()->values();

        $suratMasuk  = collect();
        $suratKeluar = collect();
        $range       = null;

        if ($showResult) {
            $data        = $this->buildRekapSurat($bulan);
            $suratMasuk  = $data['suratMasuk'];
            $suratKeluar = $data['suratKeluar'];
            $range       = $data['range'];
        }

        return view('admin.rekapsurat.index', compact(
            'bulanOptions', 'bulan', 'showResult', 'suratMasuk', 'suratKeluar', 'range'
        ));
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = $validated['bulan'] ?? '';
        $data  = $this->buildRekapSurat($bulan);

        $pdf = Pdf::loadView('admin.rekapsurat.pdf', [
            'suratMasuk'  => $data['suratMasuk'],
            'suratKeluar' => $data['suratKeluar'],
            'range'       => $data['range'],
            'bulan'       => $bulan,
        ])->setPaper('a4', 'portrait');

        $filename = 'rekap-surat-' . ($bulan ?: date('Y-m-d')) . '.pdf';

        return $pdf->download($filename);
    }
}
