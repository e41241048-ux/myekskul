<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('semesters')) {
            return;
        }

        if (! Schema::hasColumn('semesters', 'organisasi_id')) {
            Schema::table('semesters', function (Blueprint $table) {
                $table->foreignId('organisasi_id')->nullable()->constrained('organisasi')->nullOnDelete();
            });
        }

        Schema::table('semesters', function (Blueprint $table) {
            $table->dropUnique('semesters_semester_tahun_unique');
        });

        Schema::table('semesters', function (Blueprint $table) {
            $table->unique(['semester', 'tahun', 'organisasi_id'], 'semesters_semester_tahun_organisasi_unique');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('semesters')) {
            return;
        }

        Schema::table('semesters', function (Blueprint $table) {
            $table->dropUnique('semesters_semester_tahun_organisasi_unique');
        });

        Schema::table('semesters', function (Blueprint $table) {
            $table->unique(['semester', 'tahun'], 'semesters_semester_tahun_unique');
        });
    }
};
