<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('anggota')) {
            return;
        }

        if (! Schema::hasColumn('anggota', 'full_name')) {
            return;
        }

        if (Schema::hasColumn('anggota', 'nama_lengkap')) {
            return;
        }

        Schema::table('anggota', function (Blueprint $table) {
            $table->string('nama_lengkap')->nullable()->after('nta');
        });

        // Copy data
        DB::statement("UPDATE anggota SET nama_lengkap = full_name WHERE nama_lengkap IS NULL");

        // Drop old index if exists
        Schema::table('anggota', function (Blueprint $table) {
            try {
                $table->dropIndex('anggota_full_name_index');
            } catch (Throwable) {
                // ignore
            }
        });

        // Drop old column
        Schema::table('anggota', function (Blueprint $table) {
            if (Schema::hasColumn('anggota', 'full_name')) {
                $table->dropColumn('full_name');
            }
        });

        // Add new index
        Schema::table('anggota', function (Blueprint $table) {
            $table->index(['nama_lengkap']);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('anggota')) {
            return;
        }

        if (! Schema::hasColumn('anggota', 'nama_lengkap')) {
            return;
        }

        if (Schema::hasColumn('anggota', 'full_name')) {
            return;
        }

        Schema::table('anggota', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('nta');
        });

        DB::statement("UPDATE anggota SET full_name = nama_lengkap WHERE full_name IS NULL");

        Schema::table('anggota', function (Blueprint $table) {
            try {
                $table->dropIndex('anggota_nama_lengkap_index');
            } catch (Throwable) {
                // ignore
            }
        });

        Schema::table('anggota', function (Blueprint $table) {
            if (Schema::hasColumn('anggota', 'nama_lengkap')) {
                $table->dropColumn('nama_lengkap');
            }
        });

        Schema::table('anggota', function (Blueprint $table) {
            $table->index(['full_name']);
        });
    }
};
