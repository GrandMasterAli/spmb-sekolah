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
        Schema::create('gelombangs', function (Blueprint $table) {
            $table->id();
            // Penting untuk Multi-Tenancy
            $table->foreignId('sekolah_id')->constrained()->cascadeOnDelete();
            
            // Nama gelombang: 1, 2, 3, dst
            $table->integer('nama_gelombang'); 
            
            // Status: 1 (aktif), 0 (tidak aktif)
            $table->boolean('status_gelombang')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gelombangs');
    }
};
