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
        Schema::table('status_ppdbs', function (Blueprint $table) {
            $table->dateTime('tgl_buka')->nullable();
            $table->dateTime('tgl_tutup')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('status_ppdbs', function (Blueprint $table) {
            //
        });
    }
};
