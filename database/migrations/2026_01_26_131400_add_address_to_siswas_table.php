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
            $table->char('provinsi', 2)->nullable()->after('nama_lengkap');
            $table->char('kabupaten', 4)->nullable()->after('provinsi');
            $table->char('kecamatan', 7)->nullable()->after('kabupaten');
            $table->char('kelurahan', 10)->nullable()->after('kecamatan');
            $table->string('kode_pos', 5)->nullable()->after('kelurahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'kode_pos']);
        });
    }
};
