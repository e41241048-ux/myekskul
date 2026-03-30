<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku_peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('buku_peminjaman', 'inventaris_id')) {
                $table->foreignId('inventaris_id')
                    ->nullable()
                    ->constrained('inventaris')
                    ->nullOnDelete()
                    ->after('nama_peminjam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('buku_peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('buku_peminjaman', 'inventaris_id')) {
                $table->dropConstrainedForeignId('inventaris_id');
            }
        });
    }
};
