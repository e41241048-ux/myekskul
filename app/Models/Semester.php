<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganisasi;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use BelongsToOrganisasi;

    protected $table = 'semesters';

    protected $fillable = [
        'organisasi_id',
        'semester',
        'tahun',
    ];
}
