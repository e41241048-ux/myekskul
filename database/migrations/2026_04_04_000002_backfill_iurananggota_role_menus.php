<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('role_menus')) {
            return;
        }

        $sourceKeys = ['keuangan', 'bukukas', 'peminjamankas'];

        $grants = DB::table('role_menus')
            ->select('role', 'jabatan', 'anggota_id')
            ->whereIn('menu_key', $sourceKeys)
            ->distinct()
            ->get();

        $now = now();

        foreach ($grants as $g) {
            $role = $g->role;
            $jabatan = $g->jabatan;
            $anggotaId = $g->anggota_id;

            $exists = DB::table('role_menus')
                ->where('menu_key', 'iurananggota')
                ->when($role === null, fn ($q) => $q->whereNull('role'), fn ($q) => $q->where('role', $role))
                ->when($jabatan === null, fn ($q) => $q->whereNull('jabatan'), fn ($q) => $q->where('jabatan', $jabatan))
                ->when($anggotaId === null, fn ($q) => $q->whereNull('anggota_id'), fn ($q) => $q->where('anggota_id', $anggotaId))
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('role_menus')->insert([
                'role' => $role,
                'jabatan' => $jabatan,
                'menu_key' => 'iurananggota',
                'anggota_id' => $anggotaId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // no-op: this is a safety/backfill migration
    }
};
