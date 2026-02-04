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
        Schema::table('spmbs', function (Blueprint $table) {
            $table->foreignId('kelas_kursi_id')->nullable()->constrained('kelas_kursis')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spmbs', function (Blueprint $table) {
            //
        });
    }
};
