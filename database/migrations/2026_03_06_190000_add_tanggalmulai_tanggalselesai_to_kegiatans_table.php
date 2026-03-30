<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            if (!Schema::hasColumn('kegiatans', 'tanggalmulai')) {
                $table->date('tanggalmulai')->nullable()->after('id');
            }

            if (!Schema::hasColumn('kegiatans', 'tanggalselesai')) {
                $table->date('tanggalselesai')->nullable()->after('tanggalmulai');
            }
        });

        // Backfill dari kolom lama jika ada (aman untuk data existing).
        if (Schema::hasColumn('kegiatans', 'tanggal')) {
            DB::table('kegiatans')
                ->whereNull('tanggalmulai')
                ->update(['tanggalmulai' => DB::raw('tanggal')]);

            DB::table('kegiatans')
                ->whereNull('tanggalselesai')
                ->update(['tanggalselesai' => DB::raw('tanggal')]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            if (Schema::hasColumn('kegiatans', 'tanggalselesai')) {
                $table->dropColumn('tanggalselesai');
            }
            if (Schema::hasColumn('kegiatans', 'tanggalmulai')) {
                $table->dropColumn('tanggalmulai');
            }
        });
    }
};
