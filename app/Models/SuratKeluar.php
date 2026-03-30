<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'no_surat',
        'tujuan',
        'perihal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
