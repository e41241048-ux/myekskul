<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Kegiatan extends Model
{
    use BelongsToOrganisasi;

    protected $fillable = [
        'organisasi_id',
        'tanggalmulai',
        'tanggalselesai',
        'nama',
        'lokasi',
        'keterangan',
    ];

    protected $casts = [
        'tanggalmulai' => 'date',
        'tanggalselesai' => 'date',
    ];

    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }

    public function getStatusLabelAttribute(): string
    {
        $today = Carbon::today();
        $mulai = $this->tanggalmulai;

        if ($mulai instanceof Carbon) {
            if ($today->lt($mulai)) {
                return 'Akan dimulai';
            }
            if ($today->eq($mulai)) {
                return 'Sedang berlangsung';
            }
            if ($today->gt($mulai)) {
                return 'Selesai';
            }
        }
        return '-';
    }
}
