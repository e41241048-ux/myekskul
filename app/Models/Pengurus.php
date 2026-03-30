<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'pengurus';

    protected $fillable = [
        'organisasi_id',
        'anggota_id',
        'full_name',
        'gender',
        'position',
        'email',
        'phone',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
}
