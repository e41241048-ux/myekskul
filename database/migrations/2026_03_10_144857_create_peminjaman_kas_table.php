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
        Schema::create('peminjaman_kas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bukukas_id')
                ->constrained('bukukas')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->string('peminjam')->nullable();
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan')->nullable();
            $table->date('jatuh_tempo')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_kas');
    }
};
