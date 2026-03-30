<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Models\Anggota;
use App\Models\BukuInduk;
use App\Models\Bukukas;
use App\Models\BukuPeminjaman;
use App\Models\BukuTamu;
use App\Models\DaftarHadir;
use App\Models\DaftarHadirItem;
use App\Models\Inventaris;
use App\Models\Kegiatan;
use App\Models\KegiatanRegistration;
use App\Models\PeminjamanKas;
use App\Models\Pengurus;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Models\Semester;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\User;

class Organisasi extends Model
{
    use SoftDeletes;
    protected $table = 'organisasi';

    protected $fillable = [
        'nama',
    ];

    public function admins(): HasMany
    {
        return $this->hasMany(User::class, 'organisasi_id')
            ->where('role', 'admin');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class, 'organisasi_id');
    }

    public function profil(): HasOne
    {
        return $this->hasOne(ProfilOrganisasi::class, 'organisasi_id');
    }

    protected static function booted(): void
    {
        static::deleting(function (Organisasi $organisasi): void {
            // Ensure related data for the organisation is deleted (soft-delete)
            DB::transaction(function () use ($organisasi) {
                $id = (int) $organisasi->getKey();

                Anggota::where('organisasi_id', $id)->delete();
                BukuInduk::where('organisasi_id', $id)->delete();
                Bukukas::where('organisasi_id', $id)->delete();
                BukuPeminjaman::where('organisasi_id', $id)->delete();
                BukuTamu::where('organisasi_id', $id)->delete();
                DaftarHadir::where('organisasi_id', $id)->delete();
                DaftarHadirItem::where('organisasi_id', $id)->delete();
                Inventaris::where('organisasi_id', $id)->delete();
                Kegiatan::where('organisasi_id', $id)->delete();
                KegiatanRegistration::where('organisasi_id', $id)->delete();
                PeminjamanKas::where('organisasi_id', $id)->delete();
                Pengurus::where('organisasi_id', $id)->delete();
                PenilaianNilai::where('organisasi_id', $id)->delete();
                ProfilOrganisasi::where('organisasi_id', $id)->delete();
                Semester::where('organisasi_id', $id)->delete();
                SuratMasuk::where('organisasi_id', $id)->delete();
                SuratKeluar::where('organisasi_id', $id)->delete();

                // Remove users of this organisation so they cannot log in
                User::where('organisasi_id', $id)->delete();
            });
        });
    }
}
