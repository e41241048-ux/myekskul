<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            if (! Schema::hasColumn('pengurus', 'anggota_id')) {
                $table->foreignId('anggota_id')->nullable()->constrained('anggota')->nullOnDelete()->after('organisasi_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            if (Schema::hasColumn('pengurus', 'anggota_id')) {
                $table->dropConstrainedForeignId('anggota_id');
            }
        });
    }
};
