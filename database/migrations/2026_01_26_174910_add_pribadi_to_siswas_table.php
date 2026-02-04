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
        Schema::table('siswas', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('alamatsiswa');
            $table->date('tgl_lahir')->nullable()->after('tempat_lahir');
            $table->string('agama', 20)->nullable()->after('tgl_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('agama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn(['tempat_lahir', 'tgl_lahir', 'agama', 'jenis_kelamin']);
        });
    }
};
