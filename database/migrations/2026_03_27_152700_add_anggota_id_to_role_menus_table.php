<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('role_menus', function (Blueprint $table) {
            if (!Schema::hasColumn('role_menus', 'anggota_id')) {
                $table->unsignedBigInteger('anggota_id')->nullable()->after('menu_key');
                // Anggota table is named 'anggota'
                $table->foreign('anggota_id')->references('id')->on('anggota')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('role_menus', function (Blueprint $table) {
            if (Schema::hasColumn('role_menus', 'anggota_id')) {
                $table->dropForeign(['anggota_id']);
                $table->dropColumn('anggota_id');
            }
        });
    }
};
