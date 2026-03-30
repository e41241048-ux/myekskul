<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use App\Models\DaftarHadirItem;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $allowedSorts = ['id', 'nta', 'full_name', 'gender', 'kelas', 'jabatan', 'email', 'tanggal_lahir'];
        $sort = (string) $request->input('sort', 'id');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        $query = Anggota::query()->orderBy($sort, $dir);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nta', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $anggota = $query->paginate($perPage)->withQueryString();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'agama' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $anggota = DB::transaction(function () use ($validated) {
            $nta = $this->generateNtaFromTanggalLahir($validated['tanggal_lahir']);

            $anggota = Anggota::create([
                'nta' => $nta,
                'full_name' => $validated['full_name'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'gender' => $validated['gender'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'kelas' => $validated['kelas'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'jabatan' => 'Anggota',
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            User::create([
                'name' => $anggota->full_name,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
                'organisasi_id' => $anggota->organisasi_id,
                'no_wa' => $validated['no_hp'] ?? null,
            ]);

            return $anggota;
        });

        ActivityLogger::log('created', 'Tambah anggota: ' . $anggota->full_name, $anggota);

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil ditambahkan: ' . $validated['full_name']);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);

        return view('admin.anggota.edit', compact('anggota'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);

        $anggotaUser = null;
        if ($anggota->email) {
            $anggotaUserQuery = User::query()->where('email', (string) $anggota->email);
            if ($anggota->organisasi_id) {
                $anggotaUserQuery->where('organisasi_id', (int) $anggota->organisasi_id);
            }
            $anggotaUser = $anggotaUserQuery->first();
        }

        $anggotaAvatarUrl = $anggotaUser?->foto_path
            ? asset('storage/' . $anggotaUser->foto_path)
            : null;

        $profilOrganisasi = ProfilOrganisasi::query()->first();

        $riwayatKegiatan = DaftarHadirItem::query()
            ->join('daftar_hadirs', 'daftar_hadir_items.daftar_hadir_id', '=', 'daftar_hadirs.id')
            ->where('daftar_hadir_items.member_no', (int) $anggota->id)
            ->whereNotNull('daftar_hadir_items.status')
            ->where('daftar_hadir_items.status', '!=', '')
            ->orderByDesc('daftar_hadirs.tanggal')
            ->get([
                'daftar_hadirs.tanggal as tanggal',
                'daftar_hadirs.kegiatan as kegiatan',
                'daftar_hadirs.keterangan as keterangan',
                'daftar_hadir_items.status as status',
            ]);

        $nilaiPerSemester = PenilaianNilai::query()
            ->join('semesters', 'penilaian_nilai.semester_id', '=', 'semesters.id')
            ->where('penilaian_nilai.student_no', (int) $anggota->id)
            ->orderByDesc('semesters.tahun')
            ->orderByDesc('semesters.id')
            ->get([
                'semesters.semester as semester',
                'semesters.tahun as tahun',
                'penilaian_nilai.nilai as nilai',
            ]);

        return view('admin.anggota.show', compact('anggota', 'profilOrganisasi', 'riwayatKegiatan', 'nilaiPerSemester', 'anggotaAvatarUrl'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'full_name' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'agama' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $anggota = DB::transaction(function () use ($validated) {
            $anggota = Anggota::query()->findOrFail((int) $validated['id']);

            $jabatanToKeep = $anggota->jabatan ?? 'Anggota';

            $tanggalLahir = Carbon::parse($validated['tanggal_lahir'])->toDateString();
            $prefix = Carbon::parse($tanggalLahir)->format('dmy');

            $existingTanggal = $anggota->tanggal_lahir ? Carbon::parse($anggota->tanggal_lahir)->toDateString() : null;
            $nta = ($existingTanggal === $tanggalLahir && str_starts_with((string) $anggota->nta, $prefix))
                ? (string) $anggota->nta
                : $this->generateNtaFromTanggalLahir($tanggalLahir, (int) $anggota->id);

            $anggota->update([
                'nta' => $nta,
                'full_name' => $validated['full_name'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'gender' => $validated['gender'],
                'tanggal_lahir' => $tanggalLahir,
                'kelas' => $validated['kelas'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'jabatan' => $jabatanToKeep,
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            return $anggota;
        });

        ActivityLogger::log('updated', 'Update anggota: ' . $anggota->full_name, $anggota);

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil diupdate: ' . $validated['full_name']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);
        $name = $anggota->full_name;
        ActivityLogger::log('deleted', 'Hapus anggota: ' . $name, $anggota);
        $anggota->delete();

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil dihapus: ' . $name);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Anggota::query()
            ->where(function ($query) use ($q) {
                $query->where('nta', 'like', "%{$q}%")
                    ->orWhere('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->orderBy('full_name')
            ->limit(10)
            ->get(['id', 'nta', 'full_name', 'tempat_lahir', 'gender', 'tanggal_lahir', 'kelas', 'agama', 'jabatan', 'email', 'no_hp']);

        return response()->json($results);
    }

    private function generateNtaFromTanggalLahir(string $tanggalLahir, ?int $excludeId = null): string
    {
        $prefix = Carbon::parse($tanggalLahir)->format('dmy');

        // NTA is globally unique (unique index on anggota.nta), so we must check across
        // all organizations (ignore OrganisasiScope).
        $query = Anggota::withoutGlobalScopes()->where('nta', 'like', $prefix . '%');
        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $lastNta = (string) ($query->orderByDesc('nta')->value('nta') ?? '');
        $next = 1;
        if ($lastNta !== '' && strlen($lastNta) >= 10) {
            $next = ((int) substr($lastNta, 6, 4)) + 1;
        }

        // Find next available in case of gaps/race conditions
        while (true) {
            $nta = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);

            $existsQuery = Anggota::withoutGlobalScopes()->where('nta', $nta);
            if ($excludeId !== null) {
                $existsQuery->where('id', '!=', $excludeId);
            }

            if (! $existsQuery->exists()) {
                return $nta;
            }

            $next++;
        }
    }
}

