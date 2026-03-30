<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'no_surat',
        'pengirim',
        'perihal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
