<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->date('tanggalmulai')->nullable()->after('id');
            $table->date('tanggalselesai')->nullable()->after('tanggalmulai');
            $table->string('nama', 255)->nullable()->after('tanggalselesai');
            $table->string('lokasi', 255)->nullable()->after('nama');
            $table->text('keterangan')->nullable()->after('lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn(['tanggalmulai','tanggalselesai', 'nama', 'lokasi', 'keterangan']);
        });
    }
};
