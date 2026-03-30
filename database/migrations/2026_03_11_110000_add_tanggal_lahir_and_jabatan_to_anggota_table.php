<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('anggota')) {
            return;
        }

        Schema::table('anggota', function (Blueprint $table) {
            if (! Schema::hasColumn('anggota', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('gender');
            }

            if (! Schema::hasColumn('anggota', 'jabatan')) {
                $table->string('jabatan', 100)->nullable()->after('kelas');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('anggota')) {
            return;
        }

        Schema::table('anggota', function (Blueprint $table) {
            if (Schema::hasColumn('anggota', 'tanggal_lahir')) {
                $table->dropColumn('tanggal_lahir');
            }

            if (Schema::hasColumn('anggota', 'jabatan')) {
                $table->dropColumn('jabatan');
            }
        });
    }
};
