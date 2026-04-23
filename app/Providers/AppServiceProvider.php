<?php

namespace App\Providers;

use App\Models\BukuInduk;
use App\Models\BukuPeminjaman;
use App\Models\BukuTamu;
use App\Models\DaftarHadir;
use App\Models\DaftarHadirItem;
use App\Models\Inventaris;
use App\Models\IuranAnggota;
use App\Models\Kegiatan;
use App\Models\Organisasi;
use App\Models\PeminjamanKas;
use App\Models\Pengurus;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Models\Semester;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Observers\ActivityLogObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api-auth', function (Request $request) {
            $email = (string) $request->input('email');

            return Limit::perMinute(10)->by($request->ip() . '|' . $email);
        });

        BukuInduk::observe(ActivityLogObserver::class);
        BukuPeminjaman::observe(ActivityLogObserver::class);
        BukuTamu::observe(ActivityLogObserver::class);
        DaftarHadir::observe(ActivityLogObserver::class);
        DaftarHadirItem::observe(ActivityLogObserver::class);
        Inventaris::observe(ActivityLogObserver::class);
        IuranAnggota::observe(ActivityLogObserver::class);
        Kegiatan::observe(ActivityLogObserver::class);
        Organisasi::observe(ActivityLogObserver::class);
        PeminjamanKas::observe(ActivityLogObserver::class);
        Pengurus::observe(ActivityLogObserver::class);
        PenilaianNilai::observe(ActivityLogObserver::class);
        ProfilOrganisasi::observe(ActivityLogObserver::class);
        Semester::observe(ActivityLogObserver::class);
        SuratKeluar::observe(ActivityLogObserver::class);
        SuratMasuk::observe(ActivityLogObserver::class);
    }
}
