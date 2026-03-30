<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Organisasi;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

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
            ->where('organisasi_id', $selectedOrganisasiId)
            ->orderByDesc('id');

        if ($selectedOrganisasiId <= 0) {
            $anggota = collect();
        } else {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('nta', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('gender', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('tempat_lahir', 'like', "%{$search}%")
                        ->orWhere('agama', 'like', "%{$search}%");
                });
            }

            $anggota = $query->paginate($perPage)->withQueryString();
        }

        return view('superadmin.anggota.index', compact('organisasiList', 'selectedOrganisasiId', 'selectedOrganisasi', 'anggota'));
    }
}
