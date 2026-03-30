<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilOrganisasi extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'profil_organisasi';

    protected $fillable = [
        'organisasi_id',
        'nama',
        'email',
        'no_wa',
        'alamat',
        'foto_path',
    ];

    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
}
