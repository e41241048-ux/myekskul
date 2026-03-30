<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            if (! Schema::hasColumn('anggota', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable()->after('full_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            if (Schema::hasColumn('anggota', 'tempat_lahir')) {
                $table->dropColumn('tempat_lahir');
            }
        });
    }
};
