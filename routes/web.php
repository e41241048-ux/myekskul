<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\AnggotaController;
use App\Http\Controllers\admin\PengurusController;
use App\Http\Controllers\admin\PenilaianController;
use App\Http\Controllers\admin\BukuIndukController;
use App\Http\Controllers\admin\DaftarHadirController;
use App\Http\Controllers\admin\SuratController;
use App\Http\Controllers\admin\InventarisController;
use App\Http\Controllers\admin\BukuTamuController;
use App\Http\Controllers\admin\BukuPeminjamanController;
use App\Http\Controllers\admin\BukuKasController;
use App\Http\Controllers\admin\PeminjamanKasController;
use App\Http\Controllers\admin\KegiatanController;
use App\Http\Controllers\admin\ProfilController;
use App\Http\Controllers\admin\ActivityLogController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\superadmin\OrganisasiController as SuperadminOrganisasiController;
use App\Http\Controllers\superadmin\AdminOrganisasiController;
use App\Http\Controllers\superadmin\ProfilController as SuperadminProfilController;
use App\Http\Controllers\superadmin\KegiatanController as SuperadminKegiatanController;
use App\Http\Controllers\superadmin\AnggotaController as SuperadminAnggotaController;

use App\Http\Controllers\user\DashboardController as UserDashboardController;
use App\Http\Controllers\user\RekapController as UserRekapController;

// Root landing page
Route::get('/', function () {
    return view('landingpage.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login.index');
    })->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Superadmin
Route::middleware(['auth', 'superadmin'])
    ->prefix('superadmin')
    ->group(function () {
        Route::get('/', [SuperadminDashboardController::class, 'index'])->name('superadmin.dashboard');

        Route::get('/kegiatan', [SuperadminKegiatanController::class, 'index'])->name('superadmin.kegiatan.index');

        Route::get('/anggota', [SuperadminAnggotaController::class, 'index'])->name('superadmin.anggota.index');

        Route::get('/profil', [SuperadminProfilController::class, 'index'])->name('superadmin.profil.index');
        Route::post('/profil', [SuperadminProfilController::class, 'update'])->name('superadmin.profil.update');
        Route::post('/profil/password', [SuperadminProfilController::class, 'updatePassword'])->name('superadmin.profil.password');

        Route::get('/organisasi/{organisasi}/switch', [SuperadminDashboardController::class, 'switchOrganisasi'])->name('superadmin.organisasi.switch');
        Route::get('/organisasi/switch/all', [SuperadminDashboardController::class, 'switchAll'])->name('superadmin.organisasi.switchAll');

        Route::get('/organisasi', [SuperadminOrganisasiController::class, 'index'])->name('superadmin.organisasi.index');
        Route::get('/organisasi/create', [SuperadminOrganisasiController::class, 'create'])->name('superadmin.organisasi.create');
        Route::post('/organisasi', [SuperadminOrganisasiController::class, 'store'])->name('superadmin.organisasi.store');
        Route::get('/organisasi/{organisasi}/edit', [SuperadminOrganisasiController::class, 'edit'])->name('superadmin.organisasi.edit');
        Route::put('/organisasi/{organisasi}', [SuperadminOrganisasiController::class, 'update'])->name('superadmin.organisasi.update');
        Route::post('/organisasi/{organisasi}/profil', [SuperadminOrganisasiController::class, 'updateProfil'])->name('superadmin.organisasi.profil.update');
        Route::post('/organisasi/destroy', [SuperadminOrganisasiController::class, 'destroyById'])->name('superadmin.organisasi.destroyById');
        Route::delete('/organisasi/{organisasi}', [SuperadminOrganisasiController::class, 'destroy'])->name('superadmin.organisasi.destroy');

        Route::post('/admin-organisasi', [AdminOrganisasiController::class, 'store'])->name('superadmin.admin-org.store');


    });

// Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // history aktivitas
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('adminactivitylogs');

        // anggota pages
        Route::get('/anggota', [AnggotaController::class, 'index'])->name('adminanggota');
        Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('adminanggota.create');
        Route::post('/anggota/store', [AnggotaController::class, 'store'])->name('adminanggota.store');
        Route::get('/anggota/search', [AnggotaController::class, 'search'])->name('adminanggota.search');
        Route::get('/anggota/show', [AnggotaController::class, 'show'])->name('adminanggota.show');
        Route::get('/anggota/edit', [AnggotaController::class, 'edit'])->name('adminanggota.edit');
        Route::post('/anggota/update', [AnggotaController::class, 'update'])->name('adminanggota.update');
        Route::post('/anggota/destroy', [AnggotaController::class, 'destroy'])->name('adminanggota.destroy');

        // pengurus pages
        Route::get('/pengurus', [PengurusController::class, 'index'])->name('adminpengurus');
        Route::get('/pengurus/create', [PengurusController::class, 'create'])->name('adminpengurus.create');
        Route::post('/pengurus/store', [PengurusController::class, 'store'])->name('adminpengurus.store');
        Route::get('/pengurus/edit', [PengurusController::class, 'edit'])->name('adminpengurus.edit');
        Route::post('/pengurus/update', [PengurusController::class, 'update'])->name('adminpengurus.update');
        Route::post('/pengurus/destroy', [PengurusController::class, 'destroy'])->name('adminpengurus.destroy');

        // penilaian pages
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('adminpenilaian');
        Route::get('/penilaian/create', [PenilaianController::class, 'create'])->name('adminpenilaian.create');
        Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('adminpenilaian.store');
        Route::get('/penilaian/edit', [PenilaianController::class, 'edit'])->name('adminpenilaian.edit');
        Route::get('/penilaian/detail', [PenilaianController::class, 'detail'])->name('adminpenilaian.detail');
        Route::post('/penilaian/detail/store', [PenilaianController::class, 'storeNilai'])->name('adminpenilaian.nilai.store');
        Route::post('/penilaian/update', [PenilaianController::class, 'update'])->name('adminpenilaian.update');
        Route::post('/penilaian/destroy', [PenilaianController::class, 'destroy'])->name('adminpenilaian.destroy');

        // buku induk
        Route::get('/bukuinduk', [BukuIndukController::class, 'index'])->name('adminbukuinduk');
        Route::get('/bukuinduk/create', [BukuIndukController::class, 'create'])->name('adminbukuinduk.create');
        Route::post('/bukuinduk/store', [BukuIndukController::class, 'store'])->name('adminbukuinduk.store');
        Route::get('/bukuinduk/edit', [BukuIndukController::class, 'edit'])->name('adminbukuinduk.edit');
        Route::post('/bukuinduk/update', [BukuIndukController::class, 'update'])->name('adminbukuinduk.update');
        Route::post('/bukuinduk/destroy', [BukuIndukController::class, 'destroy'])->name('adminbukuinduk.destroy');

        // daftar hadir
        Route::get('/daftarhadir', [DaftarHadirController::class, 'index'])->name('admindaftarhadir');
        Route::get('/daftarhadir/create', [DaftarHadirController::class, 'create'])->name('admindaftarhadir.create');
        Route::post('/daftarhadir/store', [DaftarHadirController::class, 'store'])->name('admindaftarhadir.store');
        Route::get('/daftarhadir/edit', [DaftarHadirController::class, 'edit'])->name('admindaftarhadir.edit');
        Route::post('/daftarhadir/update', [DaftarHadirController::class, 'update'])->name('admindaftarhadir.update');
        Route::post('/daftarhadir/destroy', [DaftarHadirController::class, 'destroy'])->name('admindaftarhadir.destroy');
        Route::get('/daftarhadir/detail', [DaftarHadirController::class, 'detail'])->name('admindaftarhadir.detail');
        Route::post('/daftarhadir/detail/store', [DaftarHadirController::class, 'storeHadir'])->name('admindaftarhadir.hadir.store');

        // rekap daftar hadir
        Route::get('/rekapdaftarhadir', [DaftarHadirController::class, 'rekapIndex'])->name('adminrekapdaftarhadir');
        Route::get('/rekapdaftarhadir/pdf', [DaftarHadirController::class, 'rekapPdf'])->name('adminrekapdaftarhadir.pdf');

        // surat masuk/keluar
        Route::get('/surat', [SuratController::class, 'index'])->name('adminsurat');
        Route::get('/surat/create', [SuratController::class, 'create'])->name('adminsurat.create');
        Route::post('/surat/store', [SuratController::class, 'store'])->name('adminsurat.store');
        Route::get('/surat/edit', [SuratController::class, 'edit'])->name('adminsurat.edit');
        Route::post('/surat/update', [SuratController::class, 'update'])->name('adminsurat.update');
        Route::post('/surat/destroy', [SuratController::class, 'destroy'])->name('adminsurat.destroy');

        // inventaris
        Route::get('/inventaris', [InventarisController::class, 'index'])->name('admininventaris');
        Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('admininventaris.create');
        Route::post('/inventaris/store', [InventarisController::class, 'store'])->name('admininventaris.store');
        Route::get('/inventaris/search', [InventarisController::class, 'search'])->name('admininventaris.search');
        Route::get('/inventaris/edit', [InventarisController::class, 'edit'])->name('admininventaris.edit');
        Route::post('/inventaris/update', [InventarisController::class, 'update'])->name('admininventaris.update');
        Route::post('/inventaris/destroy', [InventarisController::class, 'destroy'])->name('admininventaris.destroy');

        // buku tamu
        Route::get('/bukutamu', [BukuTamuController::class, 'index'])->name('adminbukutamu');
        Route::get('/bukutamu/create', [BukuTamuController::class, 'create'])->name('adminbukutamu.create');
        Route::post('/bukutamu/store', [BukuTamuController::class, 'store'])->name('adminbukutamu.store');
        Route::get('/bukutamu/edit', [BukuTamuController::class, 'edit'])->name('adminbukutamu.edit');
        Route::post('/bukutamu/update', [BukuTamuController::class, 'update'])->name('adminbukutamu.update');
        Route::post('/bukutamu/destroy', [BukuTamuController::class, 'destroy'])->name('adminbukutamu.destroy');

        // buku peminjaman
        Route::get('/bukupeminjaman', [BukuPeminjamanController::class, 'index'])->name('adminbukupeminjaman');
        Route::get('/bukupeminjaman/create', [BukuPeminjamanController::class, 'create'])->name('adminbukupeminjaman.create');
        Route::post('/bukupeminjaman/store', [BukuPeminjamanController::class, 'store'])->name('adminbukupeminjaman.store');
        Route::get('/bukupeminjaman/edit', [BukuPeminjamanController::class, 'edit'])->name('adminbukupeminjaman.edit');
        Route::post('/bukupeminjaman/update', [BukuPeminjamanController::class, 'update'])->name('adminbukupeminjaman.update');
        Route::post('/bukupeminjaman/destroy', [BukuPeminjamanController::class, 'destroy'])->name('adminbukupeminjaman.destroy');

        // buku kas
        Route::get('/bukukas', [BukuKasController::class, 'index'])->name('adminbukukas');
        Route::get('/bukukas/pdf', [BukuKasController::class, 'exportPdf'])->name('adminbukukas.pdf');
        // rekap buku kas (month-based)
        Route::get('/rekapbukukas', [BukuKasController::class, 'rekapIndex'])->name('adminrekapbukukas');
        Route::get('/rekapbukukas/pdf', [BukuKasController::class, 'rekapPdf'])->name('adminrekapbukukas.pdf');
        Route::get('/bukukas/create', [BukuKasController::class, 'create'])->name('adminbukukas.create');
        Route::post('/bukukas/store', [BukuKasController::class, 'store'])->name('adminbukukas.store');
        Route::get('/bukukas/edit', [BukuKasController::class, 'edit'])->name('adminbukukas.edit');
        Route::post('/bukukas/update', [BukuKasController::class, 'update'])->name('adminbukukas.update');
        Route::post('/bukukas/destroy', [BukuKasController::class, 'destroy'])->name('adminbukukas.destroy');

        // peminjaman kas
        Route::get('/peminjamankas', [PeminjamanKasController::class, 'index'])->name('adminpeminjamankas');
        Route::get('/peminjamankas/create', [PeminjamanKasController::class, 'create'])->name('adminpeminjamankas.create');
        Route::post('/peminjamankas/store', [PeminjamanKasController::class, 'store'])->name('adminpeminjamankas.store');
        Route::get('/peminjamankas/edit', [PeminjamanKasController::class, 'edit'])->name('adminpeminjamankas.edit');
        Route::post('/peminjamankas/update', [PeminjamanKasController::class, 'update'])->name('adminpeminjamankas.update');
        Route::post('/peminjamankas/destroy', [PeminjamanKasController::class, 'destroy'])->name('adminpeminjamankas.destroy');

        // kegiatan
        Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('adminkegiatan');
        // rekap kegiatan
        Route::get('/rekapkegiatan', [KegiatanController::class, 'rekapIndex'])->name('adminrekapkegiatan');
        Route::get('/rekapkegiatan/pdf', [KegiatanController::class, 'rekapPdf'])->name('adminrekapkegiatan.pdf');
        // rekap nilai
        Route::get('/rekapnilai', [PenilaianController::class, 'rekapIndex'])->name('adminrekapnilai');
        Route::get('/rekapnilai/pdf', [PenilaianController::class, 'rekapPdf'])->name('adminrekapnilai.pdf');
        Route::get('/kegiatan/show', [KegiatanController::class, 'show'])->name('adminkegiatan.show');
        Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('adminkegiatan.create');
        Route::post('/kegiatan/store', [KegiatanController::class, 'store'])->name('adminkegiatan.store');
        Route::get('/kegiatan/edit', [KegiatanController::class, 'edit'])->name('adminkegiatan.edit');
        Route::post('/kegiatan/update', [KegiatanController::class, 'update'])->name('adminkegiatan.update');
        Route::post('/kegiatan/destroy', [KegiatanController::class, 'destroy'])->name('adminkegiatan.destroy');
        Route::post('/kegiatan/registration/destroy', [KegiatanController::class, 'destroyRegistration'])->name('adminkegiatan.registration.destroy');

        // profil organisasi / admin
        Route::get('/profil', [ProfilController::class, 'index'])->name('admin.profil');
        Route::post('/profil', [ProfilController::class, 'updateOrganisasi'])->name('admin.profil.update');
        Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('admin.profil.password');
    });

Route::middleware(['auth', 'user'])->group(function () {
    Route::prefix('users')->group(function () {
        Route::get('/', [UserDashboardController::class, 'index'])->name('users.dashboard.index');
        Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('users.dashboard.profile.update');

        Route::post('/kegiatan/{kegiatan}/daftar', [UserDashboardController::class, 'daftarKegiatan'])->name('users.kegiatan.daftar');
        Route::get('/profil/cetak', [\App\Http\Controllers\user\DashboardPdfController::class, 'export'])->name('users.dashboard.profil.cetak');
        Route::get('/kta/cetak', [\App\Http\Controllers\user\DashboardPdfController::class, 'exportKta'])->name('users.dashboard.kta.cetak');

        // Rekap pages for users
        Route::get('/rekap/kegiatan', [UserRekapController::class, 'kegiatanIndex'])->name('users.rekap.kegiatan');

        Route::get('/rekap/nilai', [UserRekapController::class, 'nilaiIndex'])->name('users.rekap.nilai');

        Route::get('/rekap/daftar-hadir', [UserRekapController::class, 'daftarHadirIndex'])->name('users.rekap.daftarhadir');

        // Debug route (local only) — returns semesters and penilaian data for current user/org
        Route::get('/rekap/debug/nilai', [UserRekapController::class, 'debugNilaiData'])->name('users.rekap.debug.nilai');
    });
});
