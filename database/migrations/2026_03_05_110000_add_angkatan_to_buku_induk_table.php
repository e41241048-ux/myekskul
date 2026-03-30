<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku_induk', function (Blueprint $table) {
            if (! Schema::hasColumn('buku_induk', 'angkatan')) {
                $table->string('angkatan', 10)->nullable()->after('email');
                $table->index(['full_name', 'angkatan']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('buku_induk', function (Blueprint $table) {
            if (Schema::hasColumn('buku_induk', 'angkatan')) {
                $table->dropIndex(['full_name', 'angkatan']);
                $table->dropColumn('angkatan');
            }
        });
    }
};
