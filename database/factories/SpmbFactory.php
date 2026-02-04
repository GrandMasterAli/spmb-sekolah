<?php

namespace Database\Factories;

use App\Models\Spmb;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Spmb>
 */
class SpmbFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kecamatan = \Laravolt\Indonesia\Models\District::inRandomOrder()->first();
        $kelurahan = \Laravolt\Indonesia\Models\Village::where('district_code', $kecamatan?->code)->first();

        return [
            'id_daftar' => '2026' . rand(10, 99) . strtoupper(Str::random(4)),
            'status_daftar' => $this->faker->randomElement(['Baru', 'Pindahan']),
            'nisn' => $this->faker->unique()->numerify('##########'),
            'nik' => $this->faker->unique()->numerify('################'),
            'nama_lengkap' => $this->faker->name(),
            'alamatsiswa' => $this->faker->address(),
            'email_aktif' => $this->faker->safeEmail(),
            'seluler_aktif' => '62812' . $this->faker->numerify('########'),
            'tempat_lahir' => $this->faker->city(),
            'tgl_lahir' => $this->faker->date(),
            'agama' => 'Islam',
            'jenis_kelamin' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'provinsi'  => $kecamatan?->province_code,
            'kabupaten' => $kecamatan?->city_code,
            'kecamatan' => $kecamatan?->code,
            'kelurahan' => $kelurahan?->code,
            'kode_pos'  => $this->faker->numerify('#####'),
            'status_pendaftaran' => 'Pending',
            // File diisi string dummy karena ini hanya untuk tes database
            'file_kk' => 'pendaftaran/dummy/kk.jpg',
            'file_ktp_kts' => 'pendaftaran/dummy/ktp.jpg',
            'file_akta' => 'pendaftaran/dummy/akta.jpg',
            'tahun_ajaran_id' => null, // Akan diisi oleh Seeder
            'gelombang_id' => null,    // Akan diisi oleh Seeder
            'jurusan_id' => null,
        ];
    }
}
