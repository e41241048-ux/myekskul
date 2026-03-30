<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class BukuKas extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'bukukas';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'jenis',
        'nominal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function peminjamanKas()
    {
        return $this->hasMany(PeminjamanKas::class, 'bukukas_id');
    }
}
