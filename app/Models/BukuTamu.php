<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'buku_tamu';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'nama',
        'instansi',
        'no_hp',
        'alamat',
        'keperluan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
