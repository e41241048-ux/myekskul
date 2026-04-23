<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DaftarHadirItem;
use App\Models\Kegiatan;
use App\Models\KegiatanRegistration;
use App\Models\PenilaianNilai;
use App\Models\DaftarHadir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class RekapController extends Controller
{
    public function kegiatanIndex()
    {
        $authUser = Auth::user();
        $kegiatanItems = collect();
        $attendedItems = collect();

        if ($authUser && $authUser->organisasi_id) {
            $today = Carbon::today();

            $registeredIds = KegiatanRegistration::query()
                ->where('user_id', (int) $authUser->id)
                ->pluck('kegiatan_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $query = Kegiatan::query()
                ->where('organisasi_id', (int) $authUser->organisasi_id)
                ->whereDate('tanggalmulai', '<', $today);

            if (! empty($registeredIds)) {
                $query->whereIn('id', $registeredIds);
            }

            $kegiatanItems = $query->orderByDesc('tanggalmulai')->get();

            // Ambil kegiatan berdasarkan kehadiran pada daftar_hadirs
            $anggota = Anggota::query()
                ->where('organisasi_id', (int) $authUser->organisasi_id)
                ->where('email', (string) $authUser->email)
                ->first();

            $attendanceQuery = DaftarHadirItem::query()
                ->where('daftar_hadir_items.organisasi_id', (int) $authUser->organisasi_id);

            if (! empty($anggota?->nta)) {
                $attendanceQuery->where(function ($q) use ($anggota, $authUser) {
                    $q->where('daftar_hadir_items.nta', (string) $anggota->nta)
                        ->orWhere('daftar_hadir_items.email', (string) $authUser->email);
                });
            } else {
                $attendanceQuery->where('daftar_hadir_items.email', (string) $authUser->email);
            }

            $attendanceQuery->whereRaw("LOWER(TRIM(COALESCE(daftar_hadir_items.status, ''))) = ?", ['hadir']);

            $attendedItems = $attendanceQuery
                ->join('daftar_hadirs', 'daftar_hadirs.id', '=', 'daftar_hadir_items.daftar_hadir_id')
                ->select([
                    'daftar_hadirs.id as id',
                    'daftar_hadirs.tanggal as tanggal',
                    'daftar_hadirs.kegiatan as kegiatan',
                    'daftar_hadirs.keterangan as keterangan',
                ])
                ->distinct()
                ->orderByDesc('daftar_hadirs.tanggal')
                ->get();
        }

        return view('users.rekap.kegiatan', compact('kegiatanItems', 'attendedItems'));
    }

    public function nilaiIndex()
    {
        $authUser = Auth::user();
        $nilaiItems = collect();
        $semesterGroups = collect();

        if ($authUser && $authUser->organisasi_id) {
            $anggota = null;
            if ($authUser->email) {
                $anggota = Anggota::query()
                    ->where('organisasi_id', (int) $authUser->organisasi_id)
                    ->where('email', (string) $authUser->email)
                    ->first();
            }

            // get semesters for organisasi
            $semesters = \App\Models\Semester::query()
                ->where('organisasi_id', (int) $authUser->organisasi_id)
                ->orderByDesc('tahun')
                ->orderByDesc('semester')
                ->get();

            foreach ($semesters as $semester) {
                $query = PenilaianNilai::query()
                    ->where('organisasi_id', (int) $authUser->organisasi_id)
                    ->where('semester_id', (int) $semester->id);

                $searchName = ! empty($anggota?->nama_lengkap) ? $anggota->nama_lengkap : ($authUser->name ?? null);

                // match either student_no or full_name (case-insensitive) so admin-entered rows are found
                $query->where(function ($q) use ($anggota, $searchName) {
                    if (! empty($anggota?->nta)) {
                        $q->where('student_no', (string) $anggota->nta);
                    }
                    if (! empty($searchName)) {
                        $q->orWhereRaw('LOWER(full_name) LIKE ?', ['%' . mb_strtolower($searchName) . '%']);
                    }
                });

                $items = $query->orderByDesc('id')->get();
                // always push semester group (may be empty) so UI shows semesters even without nilai
                $semesterGroups->push([ 'semester' => $semester, 'items' => $items ]);
            }

            // fallback: if no semesterGroups, load recent nilai without semester grouping
            if ($semesterGroups->isEmpty()) {
                $query = PenilaianNilai::query()->where('organisasi_id', (int) $authUser->organisasi_id);
                if (! empty($anggota?->nta)) {
                    $query->where('student_no', (string) $anggota->nta);
                } elseif (! empty($authUser->name)) {
                    $query->where('full_name', 'like', '%' . $authUser->name . '%');
                } else {
                    $query->whereRaw('1 = 0');
                }
                $nilaiItems = $query->orderByDesc('id')->limit(100)->get();
            }
        }

        return view('users.rekap.nilai', compact('nilaiItems', 'semesterGroups'));
    }

    public function daftarHadirIndex(Request $request)
    {
        // Support special value 'all' for showing all records, and coerce empty string to null.
        $showAll = false;
        $rawBulan = $request->query('bulan', null);
        if ($request->has('bulan') && $rawBulan === '') {
            $request->merge(['bulan' => null]);
        }
        if ($rawBulan === 'all') {
            $showAll = true;
            // set to null so validation (nullable) passes
            $request->merge(['bulan' => null]);
        }

        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ]);

        $selectedBulan = $validated['bulan'] ?? null;

        $authUser = Auth::user();
        $attendedList = collect();
        $bulanOptions = collect();

        if ($authUser && $authUser->organisasi_id) {
            $anggota = Anggota::query()
                ->where('organisasi_id', (int) $authUser->organisasi_id)
                ->where('email', (string) $authUser->email)
                ->first();

            $baseAttendanceQuery = DaftarHadirItem::query()
                ->join('daftar_hadirs', 'daftar_hadirs.id', '=', 'daftar_hadir_items.daftar_hadir_id')
                ->where('daftar_hadir_items.organisasi_id', (int) $authUser->organisasi_id);

            if (! empty($anggota?->nta)) {
                $baseAttendanceQuery->where(function ($q) use ($anggota, $authUser) {
                    $q->where('daftar_hadir_items.nta', (string) $anggota->nta)
                        ->orWhere('daftar_hadir_items.email', (string) $authUser->email);
                });
            } else {
                $baseAttendanceQuery->where('daftar_hadir_items.email', (string) $authUser->email);
            }

            $bulanOptions = (clone $baseAttendanceQuery)
                ->selectRaw("DATE_FORMAT(daftar_hadirs.tanggal, '%Y-%m') as bulan")
                ->distinct()
                ->orderByDesc('bulan')
                ->limit(24)
                ->pluck('bulan')
                ->filter();

            if (empty($selectedBulan) && $bulanOptions->isNotEmpty() && ! $showAll) {
                $selectedBulan = $bulanOptions->first();
            }

            $attendanceQuery = (clone $baseAttendanceQuery);

            if ($showAll) {
                // do not apply date filter; show all records
            } elseif (! empty($selectedBulan)) {
                $start = Carbon::createFromFormat('Y-m', $selectedBulan)->startOfMonth()->toDateString();
                $end = Carbon::createFromFormat('Y-m', $selectedBulan)->endOfMonth()->toDateString();
                $attendanceQuery->whereBetween('daftar_hadirs.tanggal', [$start, $end]);
            } else {
                $attendanceQuery->whereRaw('1 = 0');
            }

            $attendedList = $attendanceQuery
                ->select([
                    'daftar_hadirs.id as id',
                    'daftar_hadirs.tanggal as tanggal',
                    'daftar_hadirs.kegiatan as kegiatan',
                    'daftar_hadirs.keterangan as keterangan',
                    'daftar_hadir_items.status as status',
                ])
                ->distinct()
                ->orderByDesc('daftar_hadirs.tanggal')
                ->get();
        }

        return view('users.rekap.daftarhadir', compact('attendedList', 'bulanOptions', 'selectedBulan', 'showAll'));
    }

    public function debugNilaiData()
    {
        if (! app()->environment('local')) {
            abort(404);
        }

        // Allow overriding organisasi id via query param for local debugging
        $orgId = null;
        $authUser = Auth::user();
        if ($authUser && $authUser->organisasi_id) {
            $orgId = (int) $authUser->organisasi_id;
        }
        $override = request()->query('org_id');
        if (! empty($override)) {
            $orgId = (int) $override;
        }

        if (! $orgId) {
            return response()->json(['error' => 'Organisasi id not found (auth or org_id param)'], 403);
        }

        $semesters = \App\Models\Semester::query()
            ->where('organisasi_id', $orgId)
            ->orderByDesc('tahun')
            ->orderByDesc('semester')
            ->get();

        $penilaian = PenilaianNilai::query()
            ->where('organisasi_id', $orgId)
            ->orderByDesc('id')
            ->limit(500)
            ->get();

        return response()->json([
            'semesters' => $semesters,
            'penilaian' => $penilaian,
        ]);
    }
}
