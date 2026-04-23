<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Organisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $historyAction = (string) $request->input('history_action', '');
        $allowedActions = ['created', 'updated', 'deleted'];
        if (! in_array($historyAction, $allowedActions, true)) {
            $historyAction = '';
        }

        $historyModule = trim((string) $request->input('history_module', ''));

        $aktivitasQuery = ActivityLog::query()
            ->with(['user:id,name,email'])
            ->orderByDesc('id');

        if ($historyAction !== '') {
            $aktivitasQuery->where('action', $historyAction);
        }

        if ($historyModule !== '') {
            $aktivitasQuery->where('subject_type', $historyModule);
        }

        $aktivitasTerbaru = $aktivitasQuery->take(5)->get();

        $historyModules = ActivityLog::query()
            ->select('subject_type')
            ->whereNotNull('subject_type')
            ->where('subject_type', '!=', '')
            ->distinct()
            ->orderBy('subject_type')
            ->limit(200)
            ->pluck('subject_type');

        $organisasiList = Organisasi::query()->orderBy('nama')->get();
        $activeOrganisasiId = (int) $request->session()->get('active_organisasi_id');

        // Dashboard superadmin menampilkan statistik global (semua organisasi).
        $jumlahAnggota = Anggota::query()->withoutGlobalScopes()->count();
        $jumlahKegiatan = Kegiatan::query()->withoutGlobalScopes()->count();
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

        $tahunSekarang = (int) Carbon::now()->year;
        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $anggotaPerBulanMap = Anggota::withoutGlobalScopes()
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $kegiatanPerBulanMap = Kegiatan::withoutGlobalScopes()
            ->selectRaw('MONTH(tanggalmulai) as bulan, COUNT(*) as total')
            ->whereYear('tanggalmulai', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $organisasiPerBulanMap = Organisasi::query()
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $anggotaPerBulan = [];
        $kegiatanPerBulan = [];
        $organisasiPerBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $anggotaPerBulan[] = (int) ($anggotaPerBulanMap[$bulan] ?? 0);
            $kegiatanPerBulan[] = (int) ($kegiatanPerBulanMap[$bulan] ?? 0);
            $organisasiPerBulan[] = (int) ($organisasiPerBulanMap[$bulan] ?? 0);
        }

        $statistikBulananSeries = [
            ['name' => 'Anggota', 'data' => $anggotaPerBulan],
            ['name' => 'Kegiatan', 'data' => $kegiatanPerBulan],
            ['name' => 'Organisasi', 'data' => $organisasiPerBulan],
        ];

        return view('superadmin.dashboard.index', compact(
            'aktivitasTerbaru',
            'historyModules',
            'organisasiList',
            'activeOrganisasiId',
            'jumlahAnggota',
            'jumlahKegiatan',
            'totalOrganisasi',
            'anggotaPerOrganisasi',
            'tahunSekarang',
            'bulanLabels',
            'statistikBulananSeries'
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
