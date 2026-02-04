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
        Schema::table('referral_settings', function (Blueprint $table) {
            // Hapus kolom lama hanya jika masih ada
        if (Schema::hasColumn('referral_settings', 'jurusan_ids')) {
            $table->dropColumn('jurusan_ids');
        }

        // Tambah kolom jurusan_id jika belum ada
        if (!Schema::hasColumn('referral_settings', 'jurusan_id')) {
            $table->foreignId('jurusan_id')->nullable()->after('gelombang_id')->constrained('jurusans');
        }

        // Tambah kolom jalur_pendaftaran_id jika belum ada
        if (!Schema::hasColumn('referral_settings', 'jalur_pendaftaran_id')) {
            $table->foreignId('jalur_pendaftaran_id')->nullable()->after('jurusan_id')->constrained('jalur_pendaftarans');
        }

        // Tambah nominal_per_siswa jika belum ada
        if (!Schema::hasColumn('referral_settings', 'nominal_per_siswa')) {
            $table->decimal('nominal_per_siswa', 15, 2)->default(0)->after('jalur_pendaftaran_id');
        }

        // Tambah maksimal_pendapatan jika belum ada
        if (!Schema::hasColumn('referral_settings', 'maksimal_pendapatan')) {
            $table->decimal('maksimal_pendapatan', 15, 2)->default(0)->after('nominal_per_siswa');
        }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('referral_settings', function (Blueprint $table) {
            //
        });
    }
};
