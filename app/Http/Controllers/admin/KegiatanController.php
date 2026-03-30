<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\KegiatanRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $allowedSorts = ['id', 'tanggalmulai', 'tanggalselesai', 'nama', 'lokasi'];
        $sort = (string) $request->input('sort', 'tanggalmulai');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'tanggalmulai';
        }

        $query = Kegiatan::query()->orderBy($sort, $dir)->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggalmulai', 'like', "%{$search}%")
                    ->orWhere('tanggalselesai', 'like', "%{$search}%");
            });
        }

        $kegiatans = $query->paginate($perPage)->withQueryString();

        return view('admin.kegiatan.index', compact('kegiatans'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggalmulai' => ['required', 'date'],
            'tanggalselesai' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Kegiatan::create($validated);

        return redirect()
            ->route('adminkegiatan')
            ->with('success', 'Data kegiatan berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $kegiatan = Kegiatan::query()->findOrFail((int) $validated['id']);

        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $kegiatan = Kegiatan::query()->findOrFail((int) $validated['id']);

        if (!Schema::hasTable('kegiatan_registrations')) {
            return view('admin.kegiatan.show', [
                'kegiatan' => $kegiatan,
                'registrations' => collect(),
                'anggotaByEmail' => collect(),
            ])->with('error', 'Tabel pendaftaran kegiatan belum tersedia. Jalankan migrate terlebih dahulu.');
        }

        $registrations = KegiatanRegistration::query()
            ->where('kegiatan_id', $kegiatan->id)
            ->with('user')
            ->orderByDesc('id')
            ->get();

        $emails = $registrations
            ->pluck('user.email')
            ->filter(fn ($email) => is_string($email) && trim($email) !== '')
            ->map(fn ($email) => strtolower(trim($email)))
            ->unique()
            ->values();

        $anggotaByEmail = $emails->isEmpty()
            ? collect()
            : Anggota::query()
                ->whereIn('email', $emails)
                ->get()
                ->keyBy(fn ($a) => strtolower((string) $a->email));

        return view('admin.kegiatan.show', compact('kegiatan', 'registrations', 'anggotaByEmail'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggalmulai' => ['required', 'date'],
            'tanggalselesai' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kegiatan = Kegiatan::query()->findOrFail((int) $validated['id']);
        $kegiatan->update(collect($validated)->except('id')->all());

        return redirect()
            ->route('adminkegiatan')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $kegiatan = Kegiatan::query()->findOrFail((int) $validated['id']);
        $kegiatan->delete();

        return redirect()
            ->route('adminkegiatan')
            ->with('success', 'Data kegiatan berhasil dihapus.');
    }

    public function destroyRegistration(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'kegiatan_id' => ['required', 'integer', 'min:1'],
        ]);

        if (!Schema::hasTable('kegiatan_registrations')) {
            return redirect()
                ->route('adminkegiatan.show', ['id' => (int) $validated['kegiatan_id']])
                ->with('error', 'Tabel pendaftaran kegiatan belum tersedia.');
        }

        $registration = KegiatanRegistration::query()->findOrFail((int) $validated['id']);

        if ((int) $registration->kegiatan_id !== (int) $validated['kegiatan_id']) {
            abort(404);
        }

        $registration->delete();

        return redirect()
            ->route('adminkegiatan.show', ['id' => (int) $validated['kegiatan_id']])
            ->with('success', 'Pendaftaran berhasil dihapus.');
    }

    private function buildRekapKegiatan(?string $bulan): array
    {
        $query = Kegiatan::query();
        $range = null;

        if ($bulan && $bulan !== 'all' && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $start = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()->toDateString();
            $end = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->endOfMonth()->toDateString();
            $query->where(function ($q) use ($start, $end) {
                $q->whereBetween('tanggalmulai', [$start, $end])
                  ->orWhereBetween('tanggalselesai', [$start, $end]);
            });
            $range = ['start' => $start, 'end' => $end];
        }

        $kegiatans = $query->orderByDesc('tanggalmulai')->get();

        $rows = $kegiatans->map(function (Kegiatan $k) {
            $count = KegiatanRegistration::query()->where('kegiatan_id', $k->id)->count();
            return (object) [
                'id' => $k->id,
                'nama' => $k->nama,
                'lokasi' => $k->lokasi,
                'tanggalmulai' => $k->tanggalmulai,
                'tanggalselesai' => $k->tanggalselesai,
                'registrations_count' => $count,
            ];
        })->all();

        return ['rows' => $rows, 'range' => $range];
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = $validated['bulan'] ?? '';
        $showResult = $request->has('bulan');

        $bulanOptions = Kegiatan::query()
            ->selectRaw("DATE_FORMAT(tanggalmulai, '%Y-%m') as bulan")
            ->distinct()
            ->orderByDesc('bulan')
            ->limit(24)
            ->pluck('bulan')
            ->filter()
            ->values();

        $rows = collect();
        $range = null;

        if ($showResult) {
            $data = $this->buildRekapKegiatan($bulan);
            $rows = collect($data['rows']);
            $range = $data['range'];
        }

        return view('admin.rekapkegiatan.index', compact('bulanOptions', 'bulan', 'showResult', 'rows', 'range'));
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = $validated['bulan'] ?? '';
        $data = $this->buildRekapKegiatan($bulan);

        $pdf = Pdf::loadView('admin.rekapkegiatan.pdf', [
            'rows' => collect($data['rows']),
            'range' => $data['range'],
            'bulan' => $bulan,
        ]);

        $filename = 'rekap-kegiatan-' . ($bulan ?: date('Y-m-d')) . '.pdf';
        return $pdf->download($filename);
    }
}
