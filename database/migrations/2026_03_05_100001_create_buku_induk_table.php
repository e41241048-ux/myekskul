<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_induk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('source_anggota_id')->nullable();
            $table->string('nta', 50);
            $table->string('full_name');
            $table->string('gender', 20);
            $table->string('email')->nullable();
            $table->string('jabatan', 100);
            $table->timestamps();

            $table->unique(['nta']);
            $table->index(['full_name', 'jabatan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_induk');
    }
};
