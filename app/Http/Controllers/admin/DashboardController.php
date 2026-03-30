<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Anggota;
use App\Models\BukuKas;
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

        $aktivitasTerbaru = $aktivitasQuery->take(10)->get();

        $historyModules = ActivityLog::query()
            ->select('subject_type')
            ->whereNotNull('subject_type')
            ->where('subject_type', '!=', '')
            ->distinct()
            ->orderBy('subject_type')
            ->limit(200)
            ->pluck('subject_type');

        $jumlahAnggota = (int) Anggota::query()->count();

        $tahunSekarang = (int) Carbon::now()->year;
        $anggotaPerBulanMap = Anggota::query()
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahunSekarang)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $anggotaPerBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $anggotaPerBulan[] = (int) ($anggotaPerBulanMap[$bulan] ?? 0);
        }

        $totalMasuk = (float) BukuKas::query()->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (float) BukuKas::query()->where('jenis', 'keluar')->sum('nominal');
        $saldoKas = $totalMasuk - $totalKeluar;

        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $kasMasukBulanIni = (float) BukuKas::query()
            ->where('jenis', 'masuk')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('nominal');

        $kasKeluarBulanIni = (float) BukuKas::query()
            ->where('jenis', 'keluar')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('nominal');

        $saldoKasBulanIni = $kasMasukBulanIni - $kasKeluarBulanIni;

        $startOfLastMonth = Carbon::now()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $endOfLastMonth = Carbon::now()->subMonthNoOverflow()->endOfMonth()->toDateString();

        $kasMasukBulanLalu = (float) BukuKas::query()
            ->where('jenis', 'masuk')
            ->whereBetween('tanggal', [$startOfLastMonth, $endOfLastMonth])
            ->sum('nominal');

        $kasKeluarBulanLalu = (float) BukuKas::query()
            ->where('jenis', 'keluar')
            ->whereBetween('tanggal', [$startOfLastMonth, $endOfLastMonth])
            ->sum('nominal');

        $saldoKasBulanLalu = $kasMasukBulanLalu - $kasKeluarBulanLalu;

        $persenSaldoBulanIni = $kasMasukBulanIni > 0
            ? ($saldoKasBulanIni / $kasMasukBulanIni) * 100
            : 0.0;
        $persenSaldoBulanLalu = $kasMasukBulanLalu > 0
            ? ($saldoKasBulanLalu / $kasMasukBulanLalu) * 100
            : 0.0;

        $persenSaldoBulanIni = max(0.0, min(100.0, $persenSaldoBulanIni));
        $persenSaldoBulanLalu = max(0.0, min(100.0, $persenSaldoBulanLalu));

        $deltaPersenSaldo = $persenSaldoBulanIni - $persenSaldoBulanLalu;

        return view('admin.dashboard.index', compact(
            'aktivitasTerbaru',
            'historyModules',
            'jumlahAnggota',
            'anggotaPerBulan',
            'tahunSekarang',
            'saldoKas',
            'kasMasukBulanIni',
            'kasKeluarBulanIni',
            'saldoKasBulanIni',
            'persenSaldoBulanIni',
            'deltaPersenSaldo',
        ));
    }
}
