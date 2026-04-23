<?php

use Illuminate\Support\Facades\MaintenanceMode;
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
use App\Http\Controllers\admin\IuranAnggotaController;
use App\Http\Controllers\admin\PeminjamanKasController;
use App\Http\Controllers\admin\KegiatanController;
use App\Http\Controllers\admin\ProfilController;
use App\Http\Controllers\admin\ActivityLogController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetOtpController;

use App\Http\Controllers\superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\superadmin\OrganisasiController as SuperadminOrganisasiController;
use App\Http\Controllers\superadmin\AdminOrganisasiController;
use App\Http\Controllers\superadmin\ProfilController as SuperadminProfilController;
use App\Http\Controllers\superadmin\KegiatanController as SuperadminKegiatanController;
use App\Http\Controllers\superadmin\AnggotaController as SuperadminAnggotaController;
use App\Http\Controllers\superadmin\PenilaianController as SuperadminPenilaianController;

use App\Http\Controllers\user\DashboardController as UserDashboardController;
use App\Http\Controllers\user\RekapController as UserRekapController;
use App\Http\Controllers\Landingpage\LandingPageController;

// Return 404 for any direct `/storage` requests (defense-in-depth)
Route::any('/storage{any?}', function () {
    abort(404);
})->where('any', '.*');

// Root landing page
Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/cari-anggota', [LandingPageController::class, 'cariAnggota'])->name('cari-anggota');
Route::get('/kegiatan', [LandingPageController::class, 'kegiatanIndex'])->name('kegiatan.index');
Route::get('/kegiatan/{kegiatan}', [LandingPageController::class, 'kegiatanDetail'])
    ->whereNumber('kegiatan')
    ->name('kegiatan.detail');
Route::get('/ekskul', [LandingPageController::class, 'ekskulIndex'])->name('ekskul.index');
Route::get('/ekskul/{organisasi}', [LandingPageController::class, 'ekskulDetail'])
    ->whereNumber('organisasi')
    ->name('ekskul.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login.index');
    })->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', function () {
        return view('auth.register.index');
    })->name('register');

    // Lupa password (OTP)
    Route::get('/reset-password', function () {
        return view('auth.lupa-password.index');
    })->name('password.request');

    Route::post('/reset-password', [PasswordResetOtpController::class, 'send'])->name('password.otp.send');
    Route::get('/reset-password/otp', [PasswordResetOtpController::class, 'showOtpForm'])->name('password.otp.show');
    Route::post('/reset-password/otp', [PasswordResetOtpController::class, 'verify'])->name('password.otp.verify');
    Route::post('/reset-password/resend', [PasswordResetOtpController::class, 'resend'])->name('password.otp.resend');
    Route::get('/reset-password/new', [PasswordResetOtpController::class, 'showResetForm'])->name('password.otp.reset');
    Route::post('/reset-password/new', [PasswordResetOtpController::class, 'updatePassword'])->name('password.otp.update');

    // Legacy token reset routes (optional)
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.update');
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
        Route::get('/kegiatan/{kegiatan}', [SuperadminKegiatanController::class, 'show'])
            ->whereNumber('kegiatan')
            ->name('superadmin.kegiatan.show');

        Route::get('/penilaian', [SuperadminPenilaianController::class, 'index'])
            ->name('superadmin.penilaian.index');
        Route::get('/penilaian/pdf', [SuperadminPenilaianController::class, 'pdf'])
            ->name('superadmin.penilaian.pdf');

        Route::get('/anggota', [SuperadminAnggotaController::class, 'index'])->name('superadmin.anggota.index');
        Route::get('/anggota/{anggota}', [SuperadminAnggotaController::class, 'show'])
            ->whereNumber('anggota')
            ->name('superadmin.anggota.show');

        Route::get('/profil', [SuperadminProfilController::class, 'index'])->name('superadmin.profil.index');
        Route::post('/profil', [SuperadminProfilController::class, 'update'])->name('superadmin.profil.update');
        Route::post('/profil/password', [SuperadminProfilController::class, 'updatePassword'])->name('superadmin.profil.password');

        Route::get('/organisasi/{organisasi}/switch', [SuperadminDashboardController::class, 'switchOrganisasi'])->name('superadmin.organisasi.switch');
        Route::get('/organisasi/switch/all', [SuperadminDashboardController::class, 'switchAll'])->name('superadmin.organisasi.switchAll');

        Route::get('/organisasi', [SuperadminOrganisasiController::class, 'index'])->name('superadmin.organisasi.index');
        Route::get('/organisasi/create', [SuperadminOrganisasiController::class, 'create'])->name('superadmin.organisasi.create');
        Route::get('/organisasi/{organisasi}', [SuperadminOrganisasiController::class, 'show'])->name('superadmin.organisasi.show');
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
        Route::get('/anggota/template', [AnggotaController::class, 'downloadTemplate'])->name('adminanggota.template');
        Route::post('/anggota/import', [AnggotaController::class, 'importExcel'])->name('adminanggota.import');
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
        Route::get('/bukuinduk/show', [BukuIndukController::class, 'show'])->name('adminbukuinduk.show');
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

        // rekap surat
        Route::get('/rekapsurat', [SuratController::class, 'rekapIndex'])->name('adminrekapsurat');
        Route::get('/rekapsurat/pdf', [SuratController::class, 'rekapPdf'])->name('adminrekapsurat.pdf');

        // inventaris
        Route::get('/inventaris', [InventarisController::class, 'index'])->name('admininventaris');
        Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('admininventaris.create');
        Route::post('/inventaris/store', [InventarisController::class, 'store'])->name('admininventaris.store');
        Route::get('/inventaris/search', [InventarisController::class, 'search'])->name('admininventaris.search');
        Route::get('/inventaris/edit', [InventarisController::class, 'edit'])->name('admininventaris.edit');
        Route::post('/inventaris/update', [InventarisController::class, 'update'])->name('admininventaris.update');
        Route::post('/inventaris/destroy', [InventarisController::class, 'destroy'])->name('admininventaris.destroy');

        // rekap inventaris
        Route::get('/rekapinventaris', [InventarisController::class, 'rekapIndex'])->name('adminrekapinventaris');
        Route::get('/rekapinventaris/pdf', [InventarisController::class, 'rekapPdf'])->name('adminrekapinventaris.pdf');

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

        // iuran anggota
        Route::get('/iurananggota', [IuranAnggotaController::class, 'index'])->name('adminiurananggota');
        Route::get('/iurananggota/create', [IuranAnggotaController::class, 'create'])->name('adminiurananggota.create');
        Route::post('/iurananggota/store', [IuranAnggotaController::class, 'store'])->name('adminiurananggota.store');
        Route::get('/iurananggota/edit', [IuranAnggotaController::class, 'edit'])->name('adminiurananggota.edit');
        Route::post('/iurananggota/update', [IuranAnggotaController::class, 'update'])->name('adminiurananggota.update');
        Route::post('/iurananggota/destroy', [IuranAnggotaController::class, 'destroy'])->name('adminiurananggota.destroy');
        Route::get('/iurananggota/detail', [IuranAnggotaController::class, 'detail'])->name('adminiurananggota.detail');
        Route::post('/iurananggota/detail/store', [IuranAnggotaController::class, 'storeDetail'])->name('adminiurananggota.detail.store');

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
        Route::post('/kegiatan/attendance/store', [KegiatanController::class, 'storeAttendance'])->name('adminkegiatan.attendance.store');

        // profil organisasi / admin
        Route::get('/profil', [ProfilController::class, 'index'])->name('admin.profil');
        Route::post('/profil', [ProfilController::class, 'updateOrganisasi'])->name('admin.profil.update');
        Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('admin.profil.password');
    });

Route::middleware(['auth', 'user'])->group(function () {
    Route::prefix('users')->group(function () {
        Route::get('/', [UserDashboardController::class, 'index'])->name('users.dashboard.index');
        Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('users.dashboard.profile.update');
        Route::put('/password', [UserDashboardController::class, 'updatePassword'])->name('users.password.update');

        Route::post('/kegiatan/{kegiatan}/daftar', [UserDashboardController::class, 'daftarKegiatan'])->name('users.kegiatan.daftar');
        Route::get('/profil/cetak', [\App\Http\Controllers\user\DashboardPdfController::class, 'export'])->name('users.dashboard.profil.cetak');
        // KTA PDF export route removed (handled via JPG export or server-side process)

        // Rekap pages for users
        Route::get('/rekap/kegiatan', [UserRekapController::class, 'kegiatanIndex'])
            ->name('users.rekap.kegiatan');

        Route::get('/rekap/nilai', [UserRekapController::class, 'nilaiIndex'])
            ->name('users.rekap.nilai');

        Route::get('/rekap/daftar-hadir', [UserRekapController::class, 'daftarHadirIndex'])
            ->name('users.rekap.daftarhadir');

        // Debug route (local only) — returns semesters and penilaian data for current user/org
        Route::get('/rekap/debug/nilai', [UserRekapController::class, 'debugNilaiData'])->name('users.rekap.debug.nilai');

        // Kelola (admin-like modules) inside Users area
        Route::prefix('kelola')->name('users.kelola.')->middleware('users.kelola.rewrite')->group(function () {
            // Data Anggota
            Route::get('/anggota', [\App\Http\Controllers\admin\AnggotaController::class, 'index'])->middleware('user.menu:anggota')->name('anggota');
            Route::get('/anggota/template', [\App\Http\Controllers\admin\AnggotaController::class, 'downloadTemplate'])->middleware('user.menu:anggota')->name('anggota.template');
            Route::post('/anggota/import', [\App\Http\Controllers\admin\AnggotaController::class, 'importExcel'])->middleware('user.menu:anggota')->name('anggota.import');
            Route::get('/anggota/create', [\App\Http\Controllers\admin\AnggotaController::class, 'create'])->middleware('user.menu:anggota')->name('anggota.create');
            Route::post('/anggota/store', [\App\Http\Controllers\admin\AnggotaController::class, 'store'])->middleware('user.menu:anggota')->name('anggota.store');
            Route::get('/anggota/search', [\App\Http\Controllers\admin\AnggotaController::class, 'search'])->middleware('user.menu:anggota')->name('anggota.search');
            Route::get('/anggota/show', [\App\Http\Controllers\admin\AnggotaController::class, 'show'])->middleware('user.menu:anggota')->name('anggota.show');
            Route::get('/anggota/edit', [\App\Http\Controllers\admin\AnggotaController::class, 'edit'])->middleware('user.menu:anggota')->name('anggota.edit');
            Route::post('/anggota/update', [\App\Http\Controllers\admin\AnggotaController::class, 'update'])->middleware('user.menu:anggota')->name('anggota.update');
            Route::post('/anggota/destroy', [\App\Http\Controllers\admin\AnggotaController::class, 'destroy'])->middleware('user.menu:anggota')->name('anggota.destroy');

            Route::get('/pengurus', [\App\Http\Controllers\admin\PengurusController::class, 'index'])->middleware('user.menu:pengurus')->name('pengurus');
            Route::get('/pengurus/create', [\App\Http\Controllers\admin\PengurusController::class, 'create'])->middleware('user.menu:pengurus')->name('pengurus.create');
            Route::post('/pengurus/store', [\App\Http\Controllers\admin\PengurusController::class, 'store'])->middleware('user.menu:pengurus')->name('pengurus.store');
            Route::get('/pengurus/edit', [\App\Http\Controllers\admin\PengurusController::class, 'edit'])->middleware('user.menu:pengurus')->name('pengurus.edit');
            Route::post('/pengurus/update', [\App\Http\Controllers\admin\PengurusController::class, 'update'])->middleware('user.menu:pengurus')->name('pengurus.update');
            Route::post('/pengurus/destroy', [\App\Http\Controllers\admin\PengurusController::class, 'destroy'])->middleware('user.menu:pengurus')->name('pengurus.destroy');

            Route::get('/penilaian', [\App\Http\Controllers\admin\PenilaianController::class, 'index'])->middleware('user.menu:penilaian')->name('penilaian');
            Route::get('/penilaian/create', [\App\Http\Controllers\admin\PenilaianController::class, 'create'])->middleware('user.menu:penilaian')->name('penilaian.create');
            Route::post('/penilaian/store', [\App\Http\Controllers\admin\PenilaianController::class, 'store'])->middleware('user.menu:penilaian')->name('penilaian.store');
            Route::get('/penilaian/edit', [\App\Http\Controllers\admin\PenilaianController::class, 'edit'])->middleware('user.menu:penilaian')->name('penilaian.edit');
            Route::get('/penilaian/detail', [\App\Http\Controllers\admin\PenilaianController::class, 'detail'])->middleware('user.menu:penilaian')->name('penilaian.detail');
            Route::post('/penilaian/detail/store', [\App\Http\Controllers\admin\PenilaianController::class, 'storeNilai'])->middleware('user.menu:penilaian')->name('penilaian.nilai.store');
            Route::post('/penilaian/update', [\App\Http\Controllers\admin\PenilaianController::class, 'update'])->middleware('user.menu:penilaian')->name('penilaian.update');
            Route::post('/penilaian/destroy', [\App\Http\Controllers\admin\PenilaianController::class, 'destroy'])->middleware('user.menu:penilaian')->name('penilaian.destroy');

            // Administrasi
            Route::get('/bukuinduk', [\App\Http\Controllers\admin\BukuIndukController::class, 'index'])->middleware('user.menu:bukuinduk')->name('bukuinduk');
            Route::get('/bukuinduk/create', [\App\Http\Controllers\admin\BukuIndukController::class, 'create'])->middleware('user.menu:bukuinduk')->name('bukuinduk.create');
            Route::post('/bukuinduk/store', [\App\Http\Controllers\admin\BukuIndukController::class, 'store'])->middleware('user.menu:bukuinduk')->name('bukuinduk.store');
            Route::get('/bukuinduk/edit', [\App\Http\Controllers\admin\BukuIndukController::class, 'edit'])->middleware('user.menu:bukuinduk')->name('bukuinduk.edit');
            Route::post('/bukuinduk/update', [\App\Http\Controllers\admin\BukuIndukController::class, 'update'])->middleware('user.menu:bukuinduk')->name('bukuinduk.update');
            Route::post('/bukuinduk/destroy', [\App\Http\Controllers\admin\BukuIndukController::class, 'destroy'])->middleware('user.menu:bukuinduk')->name('bukuinduk.destroy');

            Route::get('/bukutamu', [\App\Http\Controllers\admin\BukuTamuController::class, 'index'])->middleware('user.menu:bukutamu')->name('bukutamu');
            Route::get('/bukutamu/create', [\App\Http\Controllers\admin\BukuTamuController::class, 'create'])->middleware('user.menu:bukutamu')->name('bukutamu.create');
            Route::post('/bukutamu/store', [\App\Http\Controllers\admin\BukuTamuController::class, 'store'])->middleware('user.menu:bukutamu')->name('bukutamu.store');
            Route::get('/bukutamu/edit', [\App\Http\Controllers\admin\BukuTamuController::class, 'edit'])->middleware('user.menu:bukutamu')->name('bukutamu.edit');
            Route::post('/bukutamu/update', [\App\Http\Controllers\admin\BukuTamuController::class, 'update'])->middleware('user.menu:bukutamu')->name('bukutamu.update');
            Route::post('/bukutamu/destroy', [\App\Http\Controllers\admin\BukuTamuController::class, 'destroy'])->middleware('user.menu:bukutamu')->name('bukutamu.destroy');

            Route::get('/bukupeminjaman', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'index'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman');
            Route::get('/bukupeminjaman/create', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'create'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman.create');
            Route::post('/bukupeminjaman/store', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'store'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman.store');
            Route::get('/bukupeminjaman/edit', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'edit'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman.edit');
            Route::post('/bukupeminjaman/update', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'update'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman.update');
            Route::post('/bukupeminjaman/destroy', [\App\Http\Controllers\admin\BukuPeminjamanController::class, 'destroy'])->middleware('user.menu:bukupeminjaman')->name('bukupeminjaman.destroy');

            Route::get('/daftarhadir', [\App\Http\Controllers\admin\DaftarHadirController::class, 'index'])->middleware('user.menu:daftarhadir')->name('daftarhadir');
            Route::get('/daftarhadir/create', [\App\Http\Controllers\admin\DaftarHadirController::class, 'create'])->middleware('user.menu:daftarhadir')->name('daftarhadir.create');
            Route::post('/daftarhadir/store', [\App\Http\Controllers\admin\DaftarHadirController::class, 'store'])->middleware('user.menu:daftarhadir')->name('daftarhadir.store');
            Route::get('/daftarhadir/detail', [\App\Http\Controllers\admin\DaftarHadirController::class, 'detail'])->middleware('user.menu:daftarhadir')->name('daftarhadir.detail');
            Route::post('/daftarhadir/detail/store', [\App\Http\Controllers\admin\DaftarHadirController::class, 'storeHadir'])->middleware('user.menu:daftarhadir')->name('daftarhadir.hadir.store');
            Route::get('/daftarhadir/edit', [\App\Http\Controllers\admin\DaftarHadirController::class, 'edit'])->middleware('user.menu:daftarhadir')->name('daftarhadir.edit');
            Route::post('/daftarhadir/update', [\App\Http\Controllers\admin\DaftarHadirController::class, 'update'])->middleware('user.menu:daftarhadir')->name('daftarhadir.update');
            Route::post('/daftarhadir/destroy', [\App\Http\Controllers\admin\DaftarHadirController::class, 'destroy'])->middleware('user.menu:daftarhadir')->name('daftarhadir.destroy');

            Route::get('/surat', [\App\Http\Controllers\admin\SuratController::class, 'index'])->middleware('user.menu:surat')->name('surat');
            Route::get('/surat/create', [\App\Http\Controllers\admin\SuratController::class, 'create'])->middleware('user.menu:surat')->name('surat.create');
            Route::post('/surat/store', [\App\Http\Controllers\admin\SuratController::class, 'store'])->middleware('user.menu:surat')->name('surat.store');
            Route::get('/surat/edit', [\App\Http\Controllers\admin\SuratController::class, 'edit'])->middleware('user.menu:surat')->name('surat.edit');
            Route::post('/surat/update', [\App\Http\Controllers\admin\SuratController::class, 'update'])->middleware('user.menu:surat')->name('surat.update');
            Route::post('/surat/destroy', [\App\Http\Controllers\admin\SuratController::class, 'destroy'])->middleware('user.menu:surat')->name('surat.destroy');

            Route::get('/inventaris', [\App\Http\Controllers\admin\InventarisController::class, 'index'])->middleware('user.menu:inventaris')->name('inventaris');
            Route::get('/inventaris/search', [\App\Http\Controllers\admin\InventarisController::class, 'search'])->middleware('user.menu:inventaris')->name('inventaris.search');
            Route::get('/inventaris/create', [\App\Http\Controllers\admin\InventarisController::class, 'create'])->middleware('user.menu:inventaris')->name('inventaris.create');
            Route::post('/inventaris/store', [\App\Http\Controllers\admin\InventarisController::class, 'store'])->middleware('user.menu:inventaris')->name('inventaris.store');
            Route::get('/inventaris/edit', [\App\Http\Controllers\admin\InventarisController::class, 'edit'])->middleware('user.menu:inventaris')->name('inventaris.edit');
            Route::post('/inventaris/update', [\App\Http\Controllers\admin\InventarisController::class, 'update'])->middleware('user.menu:inventaris')->name('inventaris.update');
            Route::post('/inventaris/destroy', [\App\Http\Controllers\admin\InventarisController::class, 'destroy'])->middleware('user.menu:inventaris')->name('inventaris.destroy');

            // Keuangan
            Route::get('/bukukas', [\App\Http\Controllers\admin\BukuKasController::class, 'index'])->middleware('user.menu:bukukas')->name('bukukas');
            Route::get('/bukukas/pdf', [\App\Http\Controllers\admin\BukuKasController::class, 'exportPdf'])->middleware('user.menu:bukukas')->name('bukukas.pdf');
            Route::get('/bukukas/create', [\App\Http\Controllers\admin\BukuKasController::class, 'create'])->middleware('user.menu:bukukas')->name('bukukas.create');
            Route::post('/bukukas/store', [\App\Http\Controllers\admin\BukuKasController::class, 'store'])->middleware('user.menu:bukukas')->name('bukukas.store');
            Route::get('/bukukas/edit', [\App\Http\Controllers\admin\BukuKasController::class, 'edit'])->middleware('user.menu:bukukas')->name('bukukas.edit');
            Route::post('/bukukas/update', [\App\Http\Controllers\admin\BukuKasController::class, 'update'])->middleware('user.menu:bukukas')->name('bukukas.update');
            Route::post('/bukukas/destroy', [\App\Http\Controllers\admin\BukuKasController::class, 'destroy'])->middleware('user.menu:bukukas')->name('bukukas.destroy');

            Route::get('/iurananggota', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'index'])->middleware('user.menu:iurananggota')->name('iurananggota');
            Route::get('/iurananggota/create', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'create'])->middleware('user.menu:iurananggota')->name('iurananggota.create');
            Route::post('/iurananggota/store', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'store'])->middleware('user.menu:iurananggota')->name('iurananggota.store');
            Route::get('/iurananggota/edit', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'edit'])->middleware('user.menu:iurananggota')->name('iurananggota.edit');
            Route::post('/iurananggota/update', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'update'])->middleware('user.menu:iurananggota')->name('iurananggota.update');
            Route::post('/iurananggota/destroy', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'destroy'])->middleware('user.menu:iurananggota')->name('iurananggota.destroy');
            Route::get('/iurananggota/detail', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'detail'])->middleware('user.menu:iurananggota')->name('iurananggota.detail');
            Route::post('/iurananggota/detail/store', [\App\Http\Controllers\admin\IuranAnggotaController::class, 'storeDetail'])->middleware('user.menu:iurananggota')->name('iurananggota.detail.store');

            Route::get('/peminjamankas', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'index'])->middleware('user.menu:peminjamankas')->name('peminjamankas');
            Route::get('/peminjamankas/create', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'create'])->middleware('user.menu:peminjamankas')->name('peminjamankas.create');
            Route::post('/peminjamankas/store', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'store'])->middleware('user.menu:peminjamankas')->name('peminjamankas.store');
            Route::get('/peminjamankas/edit', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'edit'])->middleware('user.menu:peminjamankas')->name('peminjamankas.edit');
            Route::post('/peminjamankas/update', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'update'])->middleware('user.menu:peminjamankas')->name('peminjamankas.update');
            Route::post('/peminjamankas/destroy', [\App\Http\Controllers\admin\PeminjamanKasController::class, 'destroy'])->middleware('user.menu:peminjamankas')->name('peminjamankas.destroy');

            // Kegiatan
            Route::get('/kegiatan', [\App\Http\Controllers\admin\KegiatanController::class, 'index'])->middleware('user.menu:kegiatan')->name('kegiatan');
            Route::get('/kegiatan/show', [\App\Http\Controllers\admin\KegiatanController::class, 'show'])->middleware('user.menu:kegiatan')->name('kegiatan.show');
            Route::get('/kegiatan/create', [\App\Http\Controllers\admin\KegiatanController::class, 'create'])->middleware('user.menu:kegiatan')->name('kegiatan.create');
            Route::post('/kegiatan/store', [\App\Http\Controllers\admin\KegiatanController::class, 'store'])->middleware('user.menu:kegiatan')->name('kegiatan.store');
            Route::get('/kegiatan/edit', [\App\Http\Controllers\admin\KegiatanController::class, 'edit'])->middleware('user.menu:kegiatan')->name('kegiatan.edit');
            Route::post('/kegiatan/update', [\App\Http\Controllers\admin\KegiatanController::class, 'update'])->middleware('user.menu:kegiatan')->name('kegiatan.update');
            Route::post('/kegiatan/destroy', [\App\Http\Controllers\admin\KegiatanController::class, 'destroy'])->middleware('user.menu:kegiatan')->name('kegiatan.destroy');
            Route::post('/kegiatan/registration/destroy', [\App\Http\Controllers\admin\KegiatanController::class, 'destroyRegistration'])->middleware('user.menu:kegiatan')->name('kegiatan.registration.destroy');
        });
    });
});

Route::get('/maintenance', function () {
    return response()->view('errors.maintenance', [], 503);
})->name('errors.maintenance');

Route::fallback(function () {
    if (MaintenanceMode::active()) {
        return response()->view('errors.maintenance', [], 503);
    }
    return response()->view('errors.404', [], 404);
});
