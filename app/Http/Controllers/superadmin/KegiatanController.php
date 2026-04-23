<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\KegiatanRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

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

        $allowedSorts = ['id', 'organisasi', 'tanggalmulai', 'tanggalselesai', 'nama', 'lokasi'];
        $sort = (string) $request->input('sort', 'tanggalmulai');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'tanggalmulai';
        }

        $query = Kegiatan::withoutGlobalScopes()
            ->with('organisasi')
            ->select('kegiatans.*')
            ->selectSub(function ($q) {
                $q->from('organisasi')
                    ->select('nama')
                    ->whereColumn('organisasi.id', 'kegiatans.organisasi_id')
                    ->limit(1);
            }, 'organisasi_nama');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggalmulai', 'like', "%{$search}%")
                    ->orWhere('tanggalselesai', 'like', "%{$search}%")
                    ->orWhereHas('organisasi', function ($orgQuery) use ($search) {
                        $orgQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Apply sorting
        if ($sort === 'organisasi') {
            $query->orderBy('organisasi_nama', $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        if ($sort !== 'id') {
            $query->orderByDesc('id');
        }

        $kegiatans = $query->paginate($perPage)->withQueryString();

        return view('superadmin.kegiatan.index', compact('kegiatans', 'sort', 'dir'));
    }

    public function show($kegiatan)
    {
        $kegiatan = Kegiatan::withoutGlobalScopes()
            ->with('organisasi')
            ->findOrFail((int) $kegiatan);

        if (! Schema::hasTable('kegiatan_registrations')) {
            return view('superadmin.kegiatan.show', [
                'kegiatan' => $kegiatan,
                'registrations' => collect(),
                'anggotaByEmail' => collect(),
            ])->with('error', 'Tabel pendaftaran kegiatan belum tersedia. Jalankan migrate terlebih dahulu.');
        }

        $registrations = KegiatanRegistration::withoutGlobalScopes()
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
            : Anggota::withoutGlobalScopes()
                ->whereIn('email', $emails)
                ->when($kegiatan->organisasi_id, function ($query) use ($kegiatan) {
                    $query->where('organisasi_id', (int) $kegiatan->organisasi_id);
                })
                ->get()
                ->keyBy(fn ($a) => strtolower((string) $a->email));

        return view('superadmin.kegiatan.show', compact('kegiatan', 'registrations', 'anggotaByEmail'));
    }
}
