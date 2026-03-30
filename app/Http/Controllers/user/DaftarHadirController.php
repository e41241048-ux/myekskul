<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\admin\DaftarHadirController as AdminDaftarHadirController;
use App\Models\DaftarHadir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarHadirController extends AdminDaftarHadirController
{
    // Override index agar hanya tampil data organisasi user
    public function index(Request $request)
    {
        $user = Auth::user();
        $organisasiId = $user->organisasi_id;
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }
        $query = DaftarHadir::query()->orderByDesc('id')->where('organisasi_id', $organisasiId);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kegiatan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%");
            });
        }
        $daftarHadirs = $query->paginate($perPage)->withQueryString();
        return view('user.daftarhadir.index', compact('daftarHadirs'));
    }
}
