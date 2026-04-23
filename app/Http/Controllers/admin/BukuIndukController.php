<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\BukuInduk;
use App\Models\DaftarHadirItem;
use App\Models\Pengurus;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BukuIndukController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = BukuInduk::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nta', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('angkatan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $members = $query->paginate($perPage)->withQueryString();

        return view('admin.bukuinduk.index', compact('members'));
    }

    public function create()
    {
        return view('admin.bukuinduk.create');
    }

    public function store(Request $request)
    {
        $maxYear = (int) now()->addYear()->year;

        $validated = $request->validate([
            'anggota_id' => ['required', 'integer', 'min:1', 'exists:anggota,id'],
            'angkatan' => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . $maxYear],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['anggota_id']);

        if (BukuInduk::query()->where('nta', $anggota->nta)->exists()) {
            throw ValidationException::withMessages([
                'anggota_id' => 'Anggota ini sudah ada di Buku Induk.',
            ]);
        }

        DB::transaction(function () use ($anggota, $validated) {
            BukuInduk::create([
                'organisasi_id' => $anggota->organisasi_id,
                'source_anggota_id' => $anggota->id,
                'nta' => $anggota->nta,
                'full_name' => $anggota->full_name,
                'gender' => $anggota->gender,
                'email' => $anggota->email,
                'angkatan' => $validated['angkatan'],
            ]);

            // Jika anggota ini adalah pengurus, pastikan tidak tampil lagi di data pengurus
            Pengurus::query()->where('anggota_id', $anggota->id)->delete();

            DaftarHadirItem::query()->where('member_no', $anggota->id)->delete();
            PenilaianNilai::query()->where('student_no', $anggota->id)->delete();

            $anggota->delete();
        });

        return redirect()
            ->route('adminbukuinduk')
            ->with('success', 'Buku Induk berhasil ditambahkan: ' . $anggota->full_name);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $member = BukuInduk::query()->findOrFail((int) $validated['id']);

        return view('admin.bukuinduk.edit', compact('member'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $member = BukuInduk::query()->findOrFail((int) $validated['id']);
        $anggotaId = $member->source_anggota_id ?: $member->id;

        $anggota = new Anggota([
            'nta' => $member->nta,
            'nama_lengkap' => $member->full_name,
            'gender' => $member->gender,
            'email' => $member->email,
            'jabatan' => 'Anggota',
        ]);
        $anggota->id = $anggotaId;
        $anggota->organisasi_id = $member->organisasi_id;

        $anggotaUser = null;
        if ($member->email) {
            $anggotaUserQuery = User::query()->where('email', (string) $member->email);
            if ($member->organisasi_id) {
                $anggotaUserQuery->where('organisasi_id', (int) $member->organisasi_id);
            }
            $anggotaUser = $anggotaUserQuery->first();
        }

        $anggotaAvatarUrl = $anggotaUser?->foto_path
            ? asset('storage/' . $anggotaUser->foto_path)
            : null;

        $profilOrganisasi = ProfilOrganisasi::query()->first();

        $riwayatKegiatan = DaftarHadirItem::query()
            ->join('daftar_hadirs', 'daftar_hadir_items.daftar_hadir_id', '=', 'daftar_hadirs.id')
            ->where('daftar_hadir_items.member_no', (int) $anggotaId)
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
            ->where('penilaian_nilai.student_no', (int) $anggotaId)
            ->orderByDesc('semesters.tahun')
            ->orderByDesc('semesters.id')
            ->get([
                'semesters.semester as semester',
                'semesters.tahun as tahun',
                'penilaian_nilai.nilai as nilai',
            ]);

        $memberId = $member->id;

        return view('admin.bukuinduk.show', compact('anggota', 'profilOrganisasi', 'riwayatKegiatan', 'nilaiPerSemester', 'anggotaAvatarUrl', 'memberId'));
    }

    public function update(Request $request)
    {
        $maxYear = (int) now()->addYear()->year;

        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'nta' => ['required', 'string', 'max:50', Rule::unique('buku_induk', 'nta')->ignore((int) $request->input('id'))],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['nullable', 'email', 'max:255'],
            'angkatan' => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . $maxYear],
        ]);

        $member = BukuInduk::query()->findOrFail((int) $validated['id']);
        $member->update($validated);

        return redirect()
            ->route('adminbukuinduk')
            ->with('success', 'Buku Induk berhasil diupdate: ' . $validated['full_name']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $member = BukuInduk::query()->findOrFail((int) $validated['id']);
        $name = $member->full_name;

        DB::transaction(function () use ($member) {
            $existing = Anggota::query()->where('nta', $member->nta)->first();

            if ($existing) {
                $existing->update([
                    'organisasi_id' => $member->organisasi_id,
                    'nama_lengkap' => $member->full_name,
                    'gender' => $member->gender,
                    'email' => $member->email,
                    'jabatan' => 'Anggota',
                ]);
            } else {
                Anggota::create([
                    'organisasi_id' => $member->organisasi_id,
                    'nta' => $member->nta,
                    'nama_lengkap' => $member->full_name,
                    'gender' => $member->gender,
                    'email' => $member->email,
                    'jabatan' => 'Anggota',
                ]);
            }

            $member->delete();
        });

        return redirect()
            ->route('adminbukuinduk')
            ->with('success', 'Buku Induk berhasil dihapus: ' . $name);
    }
}
