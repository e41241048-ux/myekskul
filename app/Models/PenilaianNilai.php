<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class PenilaianNilai extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'penilaian_nilai';

    protected $fillable = [
        'organisasi_id',
        'semester_id',
        'student_no',
        'full_name',
        'kelas',
        'gender',
        'nilai',
    ];
}
