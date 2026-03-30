<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'no_wa')) {
                $table->string('no_wa', 30)->nullable()->after('organisasi_id');
            }

            if (! Schema::hasColumn('users', 'foto_path')) {
                $table->string('foto_path')->nullable()->after('no_wa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'foto_path')) {
                $table->dropColumn('foto_path');
            }

            if (Schema::hasColumn('users', 'no_wa')) {
                $table->dropColumn('no_wa');
            }
        });
    }
};
