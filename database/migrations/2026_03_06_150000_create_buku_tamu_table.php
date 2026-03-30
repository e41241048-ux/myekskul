<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_tamu', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama');
            $table->string('instansi')->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->string('alamat')->nullable();
            $table->text('keperluan');
            $table->timestamps();

            $table->index(['tanggal']);
            $table->index(['nama']);
            $table->index(['instansi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_tamu');
    }
};
