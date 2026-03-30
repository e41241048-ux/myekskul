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
        Schema::create('daftar_hadir_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daftar_hadir_id')->constrained('daftar_hadirs')->cascadeOnDelete();
            $table->unsignedInteger('member_no');
            $table->string('nta')->nullable();
            $table->string('full_name');
            $table->string('gender')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();

            $table->unique(['daftar_hadir_id', 'member_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftar_hadir_items');
    }
};
