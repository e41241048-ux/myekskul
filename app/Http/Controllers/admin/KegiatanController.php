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
                'registeredMembers' => collect(),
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
                ->orderBy('id')
                ->get()
                ->groupBy(fn ($a) => strtolower((string) $a->email))
                ->map(fn ($group) => $group->first());

        $registeredMembers = $registrations->map(function ($reg) use ($anggotaByEmail) {
            $email = strtolower(trim((string) optional($reg->user)->email));
            $anggota = $email !== '' ? ($anggotaByEmail[$email] ?? null) : null;

            return [
                'registration_id' => (int) $reg->id,
                'user_id' => (int) $reg->user_id,
                'email' => optional($reg->user)->email ?: '-',
                'nta' => $anggota?->nta ?: '',
                'full_name' => $anggota?->nama_lengkap ?: (optional($reg->user)->name ?: '-'),
                'registered_at' => $reg->created_at ? $reg->created_at->format('d-m-Y H:i') : '-',
                'status' => $reg->status ?? '',
                'attended_at' => $reg->attended_at ? $reg->attended_at->format('d-m-Y H:i') : null,
            ];
        })->values();

        return view('admin.kegiatan.show', compact('kegiatan', 'registrations', 'anggotaByEmail', 'registeredMembers'));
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

    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'kegiatan_id' => ['required', 'integer', 'min:1'],
            'registration_id' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'in:Hadir'],
        ]);

        if (!Schema::hasTable('kegiatan_registrations')) {
            return response()->json([
                'message' => 'Tabel pendaftaran kegiatan belum tersedia.',
            ], 422);
        }

        $registration = KegiatanRegistration::query()->findOrFail((int) $validated['registration_id']);

        if ((int) $registration->kegiatan_id !== (int) $validated['kegiatan_id']) {
            abort(404);
        }

        $status = $validated['status'] ?? null;
        if ($status === 'Hadir') {
            $registration->status = 'Hadir';
            $registration->attended_at = now();
        } else {
            $registration->status = null;
            $registration->attended_at = null;
        }
        $registration->save();

        return response()->json([
            'ok' => true,
        ]);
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
            // Load registrations for this activity (include user data)
            $regs = KegiatanRegistration::query()
                ->where('kegiatan_id', $k->id)
                ->with('user')
                ->orderBy('id')
                ->get();

            // Collect emails from registrations and resolve to existing anggota
            $emails = $regs->pluck('user.email')
                ->filter(fn ($e) => is_string($e) && trim($e) !== '')
                ->map(fn ($e) => strtolower(trim($e)))
                ->unique()
                ->values();

            $anggotaList = $emails->isEmpty()
                ? collect()
                : Anggota::query()->whereIn('email', $emails->toArray())->get();

            $anggotaByEmail = $anggotaList->groupBy(fn ($a) => strtolower(trim($a->email)))->map(fn ($g) => $g->first());

            $registrations = $regs->map(function ($r) use ($anggotaByEmail) {
                $email = strtolower(trim((string) optional($r->user)->email));
                if ($email === '' || ! isset($anggotaByEmail[$email])) {
                    // Skip registrations where corresponding anggota no longer exists
                    return null;
                }

                $anggota = $anggotaByEmail[$email];

                return (object) [
                    'registration_id' => (int) $r->id,
                    'user_id' => (int) $r->user_id,
                    'email' => optional($r->user)->email ?: '',
                    'name' => $anggota->nama_lengkap ?: (optional($r->user)->name ?: '-'),
                    'nta' => $anggota->nta ?? '',
                    'status' => $r->status ?? '',
                    'attended_at' => $r->attended_at,
                ];
            })->filter()->values()->all();

            return (object) [
                'id' => $k->id,
                'nama' => $k->nama,
                'lokasi' => $k->lokasi,
                'tanggalmulai' => $k->tanggalmulai,
                'tanggalselesai' => $k->tanggalselesai,
                'registrations_count' => count($registrations),
                'registrations' => $registrations,
            ];
        })->all();

        return ['rows' => $rows, 'range' => $range];
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'kegiatan' => ['nullable', 'integer', 'min:1'],
        ]);

        $kegiatan = isset($validated['kegiatan']) ? (int) $validated['kegiatan'] : null;
        $showResult = $request->has('kegiatan');

        // Provide a select list of recent activities for quick lookup
        $kegiatanOptions = Kegiatan::query()
            ->orderByDesc('tanggalmulai')
            ->limit(200)
            ->get(['id', 'nama', 'tanggalmulai']);

        $rows = collect();
        $range = null;

        if ($showResult) {
            if ($kegiatan !== null) {
                $k = Kegiatan::query()->findOrFail($kegiatan);

                $regs = KegiatanRegistration::query()
                    ->where('kegiatan_id', $k->id)
                    ->with('user')
                    ->orderBy('id')
                    ->get();

                $emails = $regs->pluck('user.email')
                    ->filter(fn ($e) => is_string($e) && trim($e) !== '')
                    ->map(fn ($e) => strtolower(trim($e)))
                    ->unique()
                    ->values();

                $anggotaList = $emails->isEmpty()
                    ? collect()
                    : Anggota::query()->whereIn('email', $emails->toArray())->get();

                $anggotaByEmail = $anggotaList->groupBy(fn ($a) => strtolower(trim($a->email)))->map(fn ($g) => $g->first());

                $registrations = $regs->map(function ($r) use ($anggotaByEmail) {
                    $email = strtolower(trim((string) optional($r->user)->email));
                    if ($email === '' || ! isset($anggotaByEmail[$email])) {
                        return null;
                    }

                    $anggota = $anggotaByEmail[$email];

                    return (object) [
                        'registration_id' => (int) $r->id,
                        'user_id' => (int) $r->user_id,
                        'email' => optional($r->user)->email ?: '',
                        'name' => $anggota->nama_lengkap ?: (optional($r->user)->name ?: '-'),
                        'nta' => $anggota->nta ?? '',
                        'status' => $r->status ?? '',
                        'attended_at' => $r->attended_at,
                    ];
                })->filter()->values()->all();

                $rows = collect([(object) [
                    'id' => $k->id,
                    'nama' => $k->nama,
                    'lokasi' => $k->lokasi,
                    'tanggalmulai' => $k->tanggalmulai,
                    'tanggalselesai' => $k->tanggalselesai,
                    'registrations_count' => count($registrations),
                    'registrations' => $registrations,
                ]]);
            } else {
                // No specific kegiatan selected - show all activities (fallback)
                $data = $this->buildRekapKegiatan(null);
                $rows = collect($data['rows']);
                $range = $data['range'];
            }
        }

        return view('admin.rekapkegiatan.index', compact('kegiatanOptions', 'kegiatan', 'showResult', 'rows', 'range'));
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'kegiatan' => ['nullable', 'integer', 'min:1'],
        ]);

        $kegiatan = isset($validated['kegiatan']) ? (int) $validated['kegiatan'] : null;

        if ($kegiatan !== null) {
            $k = Kegiatan::query()->findOrFail($kegiatan);

            $regs = KegiatanRegistration::query()
                ->where('kegiatan_id', $k->id)
                ->with('user')
                ->orderBy('id')
                ->get();

            $emails = $regs->pluck('user.email')
                ->filter(fn ($e) => is_string($e) && trim($e) !== '')
                ->map(fn ($e) => strtolower(trim($e)))
                ->unique()
                ->values();

            $anggotaList = $emails->isEmpty()
                ? collect()
                : Anggota::query()->whereIn('email', $emails->toArray())->get();

            $anggotaByEmail = $anggotaList->groupBy(fn ($a) => strtolower(trim($a->email)))->map(fn ($g) => $g->first());

            $registrations = $regs->map(function ($r) use ($anggotaByEmail) {
                $email = strtolower(trim((string) optional($r->user)->email));
                if ($email === '' || ! isset($anggotaByEmail[$email])) {
                    return null;
                }

                $anggota = $anggotaByEmail[$email];

                return (object) [
                    'registration_id' => (int) $r->id,
                    'user_id' => (int) $r->user_id,
                    'email' => optional($r->user)->email ?: '',
                    'name' => $anggota->nama_lengkap ?: (optional($r->user)->name ?: '-'),
                    'nta' => $anggota->nta ?? '',
                    'status' => $r->status ?? '',
                    'attended_at' => $r->attended_at,
                ];
            })->filter()->values()->all();

            $rows = collect([(object) [
                'id' => $k->id,
                'nama' => $k->nama,
                'lokasi' => $k->lokasi,
                'tanggalmulai' => $k->tanggalmulai,
                'tanggalselesai' => $k->tanggalselesai,
                'registrations_count' => count($registrations),
                'registrations' => $registrations,
            ]]);

            $pdf = Pdf::loadView('admin.rekapkegiatan.pdf', [
                'rows' => $rows,
                'range' => null,
                'kegiatan' => $k,
            ]);

            $filename = 'rekap-kegiatan-' . $k->id . '.pdf';
            return $pdf->download($filename);
        }

        // Fallback: generate full rekap
        $data = $this->buildRekapKegiatan(null);
        $pdf = Pdf::loadView('admin.rekapkegiatan.pdf', [
            'rows' => collect($data['rows']),
            'range' => $data['range'],
            'kegiatan' => null,
        ]);

        $filename = 'rekap-kegiatan-all.pdf';
        return $pdf->download($filename);
    }
}
