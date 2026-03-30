<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_pinjam');
            $table->string('nama_peminjam');
            $table->string('barang');
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_kembali')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['tanggal_pinjam']);
            $table->index(['nama_peminjam']);
            $table->index(['barang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_peminjaman');
    }
};
