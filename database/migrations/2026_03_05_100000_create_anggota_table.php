<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nta', 50)->unique();
            $table->string('full_name');
            $table->string('gender', 20);
            $table->string('email')->nullable();
            $table->string('kelas', 20)->nullable();
            $table->timestamps();

            $table->index(['full_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
