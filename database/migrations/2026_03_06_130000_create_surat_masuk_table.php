<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('no_surat', 150);
            $table->string('pengirim', 150);
            $table->string('perihal', 255);
            $table->timestamps();

            $table->index(['tanggal']);
            $table->index(['no_surat']);
            $table->index(['pengirim']);
            $table->index(['perihal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
