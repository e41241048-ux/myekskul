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
        Schema::create('iuran_anggota_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organisasi_id')->constrained('organisasi')->cascadeOnDelete();
            $table->foreignId('iuran_anggota_id')->constrained('iuran_anggotas')->cascadeOnDelete();
            $table->unsignedInteger('member_no');
            $table->string('nta')->nullable();
            $table->string('full_name');
            $table->string('gender')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();

            $table->unique(['iuran_anggota_id', 'member_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iuran_anggota_items');
    }
};
