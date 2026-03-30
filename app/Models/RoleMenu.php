<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Anggota;

class RoleMenu extends Model
{
    protected $table = 'role_menus';
    protected $fillable = [
        'role',
        'jabatan',
        'menu_key',
        'anggota_id',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
}
