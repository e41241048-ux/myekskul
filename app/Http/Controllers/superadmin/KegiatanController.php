<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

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

        $query = Kegiatan::withoutGlobalScopes()
            ->with('organisasi')
            ->orderByDesc('tanggalmulai')
            ->orderByDesc('id');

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

        $kegiatans = $query->paginate($perPage)->withQueryString();

        return view('superadmin.kegiatan.index', compact('kegiatans'));
    }
}
