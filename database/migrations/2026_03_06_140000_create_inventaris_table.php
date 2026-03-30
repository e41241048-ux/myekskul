<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('merk');
            $table->unsignedInteger('jumlah');
            $table->string('kondisi');
            $table->timestamps();

            $table->index(['nama']);
            $table->index(['merk']);
            $table->index(['kondisi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
