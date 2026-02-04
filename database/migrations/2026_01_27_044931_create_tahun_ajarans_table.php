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
        Schema::create('tahun_ajarans', function (Blueprint $table) {
            $table->id();
            // Penting untuk Multi-Tenancy
            $table->foreignId('sekolah_id')->constrained()->cascadeOnDelete();
            
            // Contoh isi: 2025/2026
            $table->string('tahun_ajaran'); 
            
            // Status: 1 (aktif), 0 (tidak aktif)
            $table->boolean('status_tahun_ajaran')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tahun_ajarans');
    }
};
