<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BukuPeminjaman extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'buku_peminjaman';

    protected $fillable = [
        'organisasi_id',
        'tanggal_pinjam',
        'nama_peminjam',
        'inventaris_id',
        'barang',
        'jumlah',
        'tanggal_kembali',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function inventaris(): BelongsTo
    {
        return $this->belongsTo(Inventaris::class, 'inventaris_id');
    }
}
