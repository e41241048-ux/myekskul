<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'inventaris';

    protected $fillable = [
        'organisasi_id',
        'nama',
        'merk',
        'jumlah',
        'kondisi',
    ];
}
