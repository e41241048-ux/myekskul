<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_menus', function (Blueprint $table) {
            $table->id();
            $table->string('role', 30)->nullable(); // role dari tabel users
            $table->string('jabatan', 100)->nullable(); // jabatan dari tabel anggota
            $table->string('menu_key', 100); // key/menu identifier
            $table->unsignedBigInteger('anggota_id')->nullable(); // optional anggota id
            $table->timestamps();
            $table->unique(['role', 'jabatan', 'menu_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_menus');
    }
};
