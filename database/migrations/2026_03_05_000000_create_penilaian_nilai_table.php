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
        Schema::create('penilaian_nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->unsignedInteger('student_no');
            $table->string('full_name');
            $table->string('kelas', 20);
            $table->string('gender', 20);
            $table->unsignedSmallInteger('nilai')->nullable();
            $table->timestamps();

            $table->unique(['semester_id', 'student_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_nilai');
    }
};
