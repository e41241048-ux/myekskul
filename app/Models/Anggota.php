<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    use BelongsToOrganisasi;

    protected $table = 'anggota';

    protected $fillable = [
        'organisasi_id',
        'nta',
        'full_name',
        'tempat_lahir',
        'gender',
        'tanggal_lahir',
        'kelas',
        'agama',
        'jabatan',
        'email',
        'alamat',
        'no_hp',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
}
