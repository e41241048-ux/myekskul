<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DaftarHadirItem;
use App\Models\Organisasi;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Models\User;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        $allowedSorts = ['id', 'nta', 'nama_lengkap', 'gender', 'kelas', 'jabatan', 'email', 'no_hp'];
        $sort = (string) $request->input('sort', 'id');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $organisasiList = Organisasi::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $selectedOrganisasiId = $request->filled('organisasi_id')
            ? (int) $request->input('organisasi_id')
            : (int) ($organisasiList->first()?->id ?? 0);

        $selectedOrganisasi = $organisasiList->firstWhere('id', $selectedOrganisasiId);

        $query = Anggota::withoutGlobalScopes()
            ->where('organisasi_id', $selectedOrganisasiId);

        if ($selectedOrganisasiId <= 0) {
            $anggota = collect();
            $anggotaPrint = collect();
        } else {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('nta', 'like', "%{$search}%")
                        ->orWhere('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('gender', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('tempat_lahir', 'like', "%{$search}%")
                        ->orWhere('agama', 'like', "%{$search}%");
                });
            }

            $query->orderBy($sort, $dir);

            if ($sort !== 'id') {
                $query->orderByDesc('id');
            }

            $anggotaPrint = (clone $query)->get();
            $anggota = $query->paginate($perPage)->withQueryString();
        }

        return view('superadmin.anggota.index', compact(
            'organisasiList',
            'selectedOrganisasiId',
            'selectedOrganisasi',
            'anggota',
            'anggotaPrint',
            'sort',
            'dir'
        ));
    }

    public function show($anggota)
    {
        $anggota = Anggota::withoutGlobalScopes()->findOrFail((int) $anggota);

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

        return view('superadmin.anggota.show', compact(
            'anggota',
            'profilOrganisasi',
            'riwayatKegiatan',
            'nilaiPerSemester',
            'anggotaAvatarUrl'
        ));
    }
}
