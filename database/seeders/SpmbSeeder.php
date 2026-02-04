<?php

namespace Database\Seeders;

use App\Models\Spmb;
use App\Models\Sekolah;
use App\Models\TahunAjaran;
use App\Models\Gelombang;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class SpmbSeeder extends Seeder
{
    public function run(): void
    {
        $sekolah = Sekolah::first(); 
        $tahun = TahunAjaran::where('sekolah_id', $sekolah->id)->first();
        $gelombang = Gelombang::where('sekolah_id', $sekolah->id)->first();
        
        // Ambil SEMUA ID jurusan yang aktif milik sekolah tersebut dalam bentuk array
        $jurusanIds = Jurusan::where('sekolah_id', $sekolah->id)
                    ->where('is_active', true)
                    ->pluck('id') // Hanya mengambil kolom ID
                    ->toArray();

        if ($sekolah && $tahun && $gelombang && !empty($jurusanIds)) {
            // Membuat 50 data pendaftar palsu
            for ($i = 0; $i < 50; $i++) {
                Spmb::factory()->create([
                    'sekolah_id' => $sekolah->id,
                    'tahun_ajaran_id' => $tahun->id,
                    'gelombang_id' => $gelombang->id,
                    // Mengambil satu ID secara acak dari array jurusan
                    'jurusan_id' => $jurusanIds[array_rand($jurusanIds)], 
                ]);
            }
        }
    }
}