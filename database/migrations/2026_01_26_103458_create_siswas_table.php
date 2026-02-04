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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekolah_id')->constrained()->cascadeOnDelete();
            $table->enum('status_daftar', ['Baru', 'Pindahan']);
            
            // Data Pribadi
            $table->string('nisn')->unique();
            $table->string('nik')->unique();
            $table->string('nama_lengkap');
            
            // Berkas Wajib & Opsional (Menyimpan Path File)
            $table->string('file_kk'); // Wajib
            $table->string('file_ktp_kts'); // Wajib
            $table->string('file_akta'); // Wajib
            $table->string('file_ijazah')->nullable(); // Opsional
            
            // Berkas Khusus Pindahan (Opsional di DB, Wajib di Logic jika Pindahan)
            $table->string('file_surat_permohonan_pindah')->nullable();
            $table->string('file_surat_mutasi')->nullable();
            $table->string('file_rapor')->nullable();

            $table->string('status_pendaftaran')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
