<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class PeminjamanKas extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'peminjaman_kas';

    protected $fillable = [
        'organisasi_id',
        'bukukas_id',
        'bukukas_bayar_id',
        'anggota_id',
        'tanggal',
        'nominal',
        'keterangan',
        'jatuh_tempo',
        'tanggal_kembali',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function bukuKas()
    {
        return $this->belongsTo(BukuKas::class, 'bukukas_id');
    }

    public function bukuKasBayar()
    {
        return $this->belongsTo(BukuKas::class, 'bukukas_bayar_id');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
}
