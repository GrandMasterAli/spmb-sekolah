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
        Schema::table('roles', function (Blueprint $table) {
            // 1. Hapus index unik bawaan Spatie yang memblokir nama role duplikat
            // Nama index standar spatie biasanya: roles_name_guard_name_unique
            $table->dropUnique(['name', 'guard_name']);

            // 2. Buat index unik baru yang membolehkan nama role sama selama sekolah_id berbeda
            $table->unique(['name', 'guard_name', 'sekolah_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropUnique(['name', 'guard_name', 'sekolah_id']);
            $table->unique(['name', 'guard_name']);
        });
    }
};