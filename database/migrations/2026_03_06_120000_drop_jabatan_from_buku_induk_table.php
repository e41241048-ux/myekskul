<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('buku_induk')) {
            return;
        }

        if (! Schema::hasColumn('buku_induk', 'jabatan')) {
            return;
        }

        Schema::table('buku_induk', function (Blueprint $table) {
            // Created by: $table->index(['full_name', 'jabatan']);
            // Default index name: buku_induk_full_name_jabatan_index
            $table->dropIndex('buku_induk_full_name_jabatan_index');
            $table->dropColumn('jabatan');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('buku_induk')) {
            return;
        }

        if (Schema::hasColumn('buku_induk', 'jabatan')) {
            return;
        }

        Schema::table('buku_induk', function (Blueprint $table) {
            $table->string('jabatan', 100)->after('email');
            $table->index(['full_name', 'jabatan']);
        });
    }
};
