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
        Schema::create('jurusan_status_ppdb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('status_ppdb_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jurusan_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurusan_status_ppdb');
    }
};
