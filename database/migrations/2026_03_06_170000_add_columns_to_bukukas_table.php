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
        Schema::table('bukukas', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('id');
            $table->string('jenis', 10)->nullable()->after('tanggal');
            $table->decimal('nominal', 15, 2)->default(0)->after('jenis');
            $table->string('keterangan')->nullable()->after('nominal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukukas', function (Blueprint $table) {
            $table->dropColumn(['tanggal', 'jenis', 'nominal', 'keterangan']);
        });
    }
};
