<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('organisasi') && DB::table('organisasi')->count() === 0) {
            DB::table('organisasi')->insert([
                'nama' => 'Pramuka',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $tables = [
            'anggota',
            'pengurus',
            'semesters',
            'penilaian_nilai',
            'buku_induk',
            'bukukas',
            'kegiatans',
            'daftar_hadirs',
            'daftar_hadir_items',
            'surat_masuk',
            'surat_keluar',
            'inventaris',
            'buku_tamu',
            'buku_peminjaman',
            'peminjaman_kas',
            'profil_organisasi',
        ];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'organisasi_id')) {
                    $table->foreignId('organisasi_id')->nullable()->constrained('organisasi')->nullOnDelete();
                }
            });
        }

        $defaultOrganisasiId = DB::table('organisasi')->orderBy('id')->value('id');
        if ($defaultOrganisasiId) {
            foreach ($tables as $tableName) {
                if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'organisasi_id')) {
                    continue;
                }

                DB::table($tableName)
                    ->whereNull('organisasi_id')
                    ->update(['organisasi_id' => $defaultOrganisasiId]);
            }

            DB::table('users')
                ->where('role', 'admin')
                ->whereNull('organisasi_id')
                ->update(['organisasi_id' => $defaultOrganisasiId]);
        }
    }

    public function down(): void
    {
        $tables = [
            'anggota',
            'pengurus',
            'semesters',
            'penilaian_nilai',
            'buku_induk',
            'bukukas',
            'kegiatans',
            'daftar_hadirs',
            'daftar_hadir_items',
            'surat_masuk',
            'surat_keluar',
            'inventaris',
            'buku_tamu',
            'buku_peminjaman',
            'peminjaman_kas',
            'profil_organisasi',
        ];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'organisasi_id')) {
                    $table->dropConstrainedForeignId('organisasi_id');
                }
            });
        }
    }
};
