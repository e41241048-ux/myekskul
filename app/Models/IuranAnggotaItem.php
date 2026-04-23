<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranAnggotaItem extends Model
{
    use HasFactory, BelongsToOrganisasi;

    protected $table = 'iuran_anggota_items';

    protected $fillable = [
        'organisasi_id',
        'iuran_anggota_id',
        'member_no',
        'nta',
        'full_name',
        'gender',
        'email',
        'status',
    ];

    public function iuranAnggota()
    {
        return $this->belongsTo(IuranAnggota::class, 'iuran_anggota_id');
    }
}
