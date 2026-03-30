<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarHadir extends Model
{
    use HasFactory, BelongsToOrganisasi;

    protected $table = 'daftar_hadirs';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'kegiatan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
