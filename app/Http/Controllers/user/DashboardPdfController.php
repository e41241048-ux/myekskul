<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardPdfController extends Controller
{
    public function export(Request $request)
    {
        $authUser = Auth::user();
        // Ambil data yang sama seperti DashboardController@index
        $dashboardController = new DashboardController();
        $data = $dashboardController->index();
        // $data adalah View, extract data dari compact
        $viewData = $data->getData();

        $pdf = Pdf::loadView('users.dashboard.pdf', $viewData);
        $filename = 'Profil-dan-Rekap-' . ($authUser->name ?? 'user') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportKta(Request $request)
    {
        $authUser = Auth::user();
        // Ambil data dasar profil dari DashboardController
        $dashboardController = new DashboardController();
        $data = $dashboardController->index();
        $viewData = $data->getData();

        // Jika diperlukan, bisa buat view khusus KTA. Untuk sekarang gunakan view users.dashboard.kta
        $pdf = Pdf::loadView('users.dashboard.kta', $viewData);
        $filename = 'KTA-' . ($authUser->name ?? 'user') . '.pdf';
        return $pdf->download($filename);
    }
}
