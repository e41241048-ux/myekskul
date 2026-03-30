<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class BukuInduk extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'buku_induk';

    protected $fillable = [
        'organisasi_id',
        'source_anggota_id',
        'nta',
        'full_name',
        'gender',
        'email',
        'angkatan',
    ];
}
