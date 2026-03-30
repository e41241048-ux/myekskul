<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Organisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $organisasiList = Organisasi::query()->orderBy('nama')->get();
        $activeOrganisasiId = (int) $request->session()->get('active_organisasi_id');

        // Dashboard superadmin menampilkan statistik global (semua organisasi).
        $jumlahAnggota = Anggota::query()->withoutGlobalScopes()->count();
        $totalOrganisasi = Organisasi::query()->count();

        $anggotaPerOrganisasi = Organisasi::query()
            ->select(['id', 'nama'])
            ->withCount([
                'anggota as anggota_count' => function ($query) {
                    $query->withoutGlobalScopes();
                },
            ])
            ->orderBy('nama')
            ->get();

        return view('superadmin.dashboard.index', compact(
            'organisasiList',
            'activeOrganisasiId',
            'jumlahAnggota',
            'totalOrganisasi',
            'anggotaPerOrganisasi'
        ));
    }

    public function switchOrganisasi(Request $request, Organisasi $organisasi): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', (int) $organisasi->id);

        return redirect()->back();
    }

    public function switchAll(Request $request): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        return redirect()->back();
    }
}
