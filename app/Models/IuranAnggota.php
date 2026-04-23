<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranAnggota extends Model
{
    use HasFactory, BelongsToOrganisasi;

    protected $table = 'iuran_anggotas';

    protected $fillable = [
        'organisasi_id',
        'tanggal',
        'nominal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(IuranAnggotaItem::class, 'iuran_anggota_id');
    }
}
