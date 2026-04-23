<?php

namespace App\Http\Controllers\Landingpage;

use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function index()
    {
        $jumlahOrganisasi = \App\Models\Organisasi::query()->count();
        $jumlahAnggota = \App\Models\Anggota::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->count();

        $filterNta = trim((string) request('nta'));
        $filterTanggalLahir = (string) request('tanggal_lahir');
        $pencarianAktif = $filterNta !== '' || $filterTanggalLahir !== '';
        $pencarianAnggota = collect();
        $pencarianPesan = null;

        $jumlahKegiatan = \App\Models\Kegiatan::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->count();
        $jumlahPengurus = \App\Models\Pengurus::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->count();

        $tahunSekarang = (int) now()->year;
        $anggotaPerBulanMap = \App\Models\Anggota::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $anggotaPerBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $anggotaPerBulan[] = (int) ($anggotaPerBulanMap[$bulan] ?? 0);
        }

        $kegiatanPerBulanMap = \App\Models\Kegiatan::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->selectRaw('MONTH(tanggalmulai) as bulan, COUNT(*) as total')
            ->whereNotNull('tanggalmulai')
            ->whereYear('tanggalmulai', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $kegiatanPerBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $kegiatanPerBulan[] = (int) ($kegiatanPerBulanMap[$bulan] ?? 0);
        }

        $jumlahLaki = (int) \App\Models\Anggota::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->whereNotNull('gender')
            ->whereRaw('LOWER(gender) LIKE ?', ['l%'])
            ->count();
        $persenLaki = $jumlahAnggota > 0 ? ($jumlahLaki / $jumlahAnggota) * 100 : 0.0;
        $persenLaki = max(0.0, min(100.0, $persenLaki));

        $agendaKegiatan = \App\Models\Kegiatan::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->with('organisasi')
            ->whereNotNull('tanggalmulai')
            ->whereDate('tanggalmulai', '>=', now()->toDateString())
            ->orderBy('tanggalmulai')
            ->limit(5)
            ->get(['id', 'organisasi_id', 'tanggalmulai', 'tanggalselesai', 'nama', 'lokasi']);

        $ekskulList = \App\Models\Organisasi::query()
            ->with([
                'profil' => function ($query) {
                    $query->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
                        ->select('id', 'organisasi_id', 'nama', 'email', 'no_wa', 'alamat', 'foto_path');
                },
            ])
            ->orderBy('nama')
            ->limit(6)
            ->get(['id', 'nama']);

        $anggotaPerOrganisasi = \App\Models\Organisasi::query()
            ->withCount([
                'anggota as total_anggota' => function ($query) {
                    $query->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class);
                },
            ])
            ->orderBy('nama')
            ->get(['id', 'nama']);

        if ($pencarianAktif) {
            if ($filterNta !== '' && $filterTanggalLahir !== '') {
                $pencarianAnggota = \App\Models\Anggota::query()
                    ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
                    ->with('organisasi')
                    ->where('nta', $filterNta)
                    ->whereDate('tanggal_lahir', $filterTanggalLahir)
                    ->get();

                if ($pencarianAnggota->isEmpty()) {
                    $pencarianPesan = 'Data tidak ditemukan.';
                }
            } else {
                $pencarianPesan = 'Lengkapi NTA dan tanggal lahir.';
            }
        }

        return view('landingpage.index', compact(
            'jumlahOrganisasi',
            'jumlahAnggota',
            'jumlahKegiatan',
            'jumlahPengurus',
            'tahunSekarang',
            'anggotaPerBulan',
            'kegiatanPerBulan',
            'persenLaki',
            'agendaKegiatan',
            'ekskulList',
            'anggotaPerOrganisasi',
            'filterNta',
            'filterTanggalLahir',
            'pencarianAktif',
            'pencarianAnggota',
            'pencarianPesan',
        ));
    }

    public function cariAnggota()
    {
        $filterNta = trim((string) request('nta'));
        $filterTanggalLahir = (string) request('tanggal_lahir');
        $pencarianAktif = $filterNta !== '' || $filterTanggalLahir !== '';
        $pencarianAnggota = collect();
        $pencarianPesan = null;

        if ($pencarianAktif) {
            if ($filterNta !== '' && $filterTanggalLahir !== '') {
                $pencarianAnggota = \App\Models\Anggota::query()
                    ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
                    ->with('organisasi')
                    ->where('nta', $filterNta)
                    ->whereDate('tanggal_lahir', $filterTanggalLahir)
                    ->get();

                if ($pencarianAnggota->isEmpty()) {
                    $pencarianPesan = 'Data tidak ditemukan.';
                }
            } else {
                $pencarianPesan = 'Lengkapi NTA dan tanggal lahir.';
            }
        }

        if ($pencarianAnggota->isNotEmpty()) {
            $emails = $pencarianAnggota
                ->pluck('email')
                ->filter()
                ->map(fn ($email) => is_string($email) ? strtolower(trim($email)) : null)
                ->filter()
                ->unique()
                ->values();

            $userMap = collect();
            if ($emails->isNotEmpty()) {
                $users = \App\Models\User::query()
                    ->whereIn('email', $emails)
                    ->get(['email', 'foto_path', 'organisasi_id']);

                $userMap = $users->keyBy(function ($user) {
                    $email = is_string($user->email) ? strtolower(trim($user->email)) : '';
                    return $email . '|' . (int) $user->organisasi_id;
                });
            }

            $defaultAvatar = asset('images/user/user.png');
            $pencarianAnggota->each(function ($anggota) use ($userMap, $defaultAvatar) {
                $email = is_string($anggota->email) ? strtolower(trim($anggota->email)) : '';
                $key = $email . '|' . (int) $anggota->organisasi_id;
                $user = $userMap->get($key);
                $anggota->avatar_url = $user?->foto_path
                    ? asset('storage/' . $user->foto_path)
                    : $defaultAvatar;
            });
        }

        return view('landingpage.carianggota', compact(
            'pencarianAktif',
            'pencarianAnggota',
            'pencarianPesan'
        ));
    }

    public function kegiatanIndex()
    {
        $kegiatanList = \App\Models\Kegiatan::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->with('organisasi')
            ->orderByDesc('tanggalmulai')
            ->get(['id', 'organisasi_id', 'tanggalmulai', 'tanggalselesai', 'nama', 'lokasi']);

        return view('landingpage.kegiatan.index', compact('kegiatanList'));
    }

    public function kegiatanDetail($kegiatan)
    {
        $kegiatan = \App\Models\Kegiatan::query()
            ->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
            ->with('organisasi')
            ->findOrFail($kegiatan);

        return view('landingpage.kegiatan.show', compact('kegiatan'));
    }

    public function ekskulIndex()
    {
        $ekskulList = \App\Models\Organisasi::query()
            ->with([
                'profil' => function ($query) {
                    $query->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
                        ->select('id', 'organisasi_id', 'nama', 'email', 'no_wa', 'alamat', 'foto_path');
                },
            ])
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('landingpage.ekskul.index', compact('ekskulList'));
    }

    public function ekskulDetail($organisasi)
    {
        $ekskul = \App\Models\Organisasi::query()
            ->with([
                'profil' => function ($query) {
                    $query->withoutGlobalScope(\App\Models\Scopes\OrganisasiScope::class)
                        ->select('id', 'organisasi_id', 'nama', 'email', 'no_wa', 'alamat', 'foto_path');
                },
            ])
            ->findOrFail($organisasi, ['id', 'nama']);

        return view('landingpage.ekskul.show', compact('ekskul'));
    }
}
