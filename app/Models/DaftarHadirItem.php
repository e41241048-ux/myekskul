<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarHadirItem extends Model
{
    use HasFactory, BelongsToOrganisasi;

    protected $table = 'daftar_hadir_items';

    protected $fillable = [
        'organisasi_id',
        'daftar_hadir_id',
        'member_no',
        'nta',
        'full_name',
        'gender',
        'email',
        'status',
    ];

    public function daftarHadir()
    {
        return $this->belongsTo(DaftarHadir::class);
    }
}
