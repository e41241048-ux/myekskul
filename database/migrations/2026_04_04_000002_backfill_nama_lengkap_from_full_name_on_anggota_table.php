<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('anggota')) {
            return;
        }

        if (! Schema::hasColumn('anggota', 'nama_lengkap')) {
            return;
        }

        // Only run if legacy column still exists.
        if (! Schema::hasColumn('anggota', 'full_name')) {
            return;
        }

        DB::statement("UPDATE anggota SET nama_lengkap = full_name WHERE (nama_lengkap IS NULL OR nama_lengkap = '') AND (full_name IS NOT NULL AND full_name <> '')");
    }

    public function down(): void
    {
        // no-op
    }
};
