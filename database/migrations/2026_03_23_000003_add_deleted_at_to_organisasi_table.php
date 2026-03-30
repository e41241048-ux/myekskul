<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organisasi', function (Blueprint $table) {
            if (! Schema::hasColumn('organisasi', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('organisasi', function (Blueprint $table) {
            if (Schema::hasColumn('organisasi', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
