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
        'nama_lengkap',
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

    public function getNamaLengkapAttribute($value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;
        if ($value !== null && $value !== '') {
            return $value;
        }

        $legacy = $this->attributes['full_name'] ?? null;
        $legacy = is_string($legacy) ? trim($legacy) : $legacy;

        return ($legacy !== null && $legacy !== '') ? $legacy : null;
    }

    public function setNamaLengkapAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;

        if (array_key_exists('full_name', $this->attributes)) {
            $this->attributes['full_name'] = $value;
        }
    }

    public function getFullNameAttribute(): ?string
    {
        return $this->nama_lengkap;
    }

    public function setFullNameAttribute($value): void
    {
        $this->nama_lengkap = $value;
    }
}
