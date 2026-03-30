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
        Schema::table('peminjaman_kas', function (Blueprint $table) {
            $table->foreignId('anggota_id')
                ->after('bukukas_id')
                ->nullable()
                ->constrained('anggota')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreignId('bukukas_bayar_id')
                ->nullable()
                ->after('bukukas_id')
                ->constrained('bukukas')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->index(['anggota_id']);
            $table->index(['bukukas_bayar_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_kas', function (Blueprint $table) {
            $table->dropIndex(['anggota_id']);
            $table->dropIndex(['bukukas_bayar_id']);

            $table->dropConstrainedForeignId('bukukas_bayar_id');
            $table->dropConstrainedForeignId('anggota_id');
        });
    }
};
