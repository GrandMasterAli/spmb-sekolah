<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Spmb extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'spmbs';

    protected $fillable = [
        'sekolah_id', 'status_daftar', 'nisn', 'nik', 'nama_lengkap', 'alamatsiswa', 'id_daftar', 'email_aktif', 'seluler_aktif', 'tempat_lahir', 'tgl_lahir', 'agama', 'jenis_kelamin',
        'provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'kode_pos',
        'file_kk', 'file_ktp_kts', 'file_akta', 'file_ijazah',
        'file_surat_permohonan_pindah', 'file_surat_mutasi', 'file_rapor',
        'status_pendaftaran',
        'tahun_ajaran_id',
        'gelombang_id',
        'jurusan_id',
        'status_bayar',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_telp_ayah',
        'no_telp_ibu',
        'alasan_ditolak',
        'deleted_at',
        'is_read',
        'kode_referral_saya',
        'pakai_referral_siapa',
        'jalur_pendaftaran_id',
        'nominal_bonus',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tahun_ajaran_id' => 'integer',
        'gelombang_id' => 'integer',
        'status_bayar' => 'boolean',
        'is_read' => 'boolean',
    ];

    public function tahunAjaran(): BelongsTo 
    { 
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id')->withTrashed(); 
    }

    public function gelombang(): BelongsTo 
    { 
        return $this->belongsTo(Gelombang::class, 'gelombang_id')->withTrashed(); 
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id')->withTrashed();
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'sekolah_id');
    }

    public function areaProvinsi(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'provinsi', 'code');
    }

    public function areaKabupaten(): BelongsTo
    {
        return $this->belongsTo(City::class, 'kabupaten', 'code');
    }

    // PAKSA PENCOCOKAN STRING (Agar kode wilayah panjang tidak dianggap nol/kosong)
    public function areaKecamatan(): BelongsTo
    {
        return $this->belongsTo(\Laravolt\Indonesia\Models\District::class, (string) 'kecamatan', 'code');
    }

    public function areaKelurahan(): BelongsTo
    {
        return $this->belongsTo(\Laravolt\Indonesia\Models\Village::class, (string) 'kelurahan', 'code');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jalurPendaftaran()
    {
        return $this->belongsTo(JalurPendaftaran::class, 'jalur_pendaftaran_id');
    }

    public function getNamaProvinsiAttribute() { return $this->areaProvinsi->name ?? '-'; }
    public function getNamaKabupatenAttribute() { return $this->areaKabupaten->name ?? '-'; }
    public function getNamaKecamatanAttribute() { return $this->areaKecamatan->name ?? '-'; }
    public function getNamaKelurahanAttribute() { return $this->areaKelurahan->name ?? '-'; }

    protected static function booted()
{
    static::saving(function ($record) {
    if ($record->status_pendaftaran === 'Diterima') {
        
        // 1. GENERATE NIS (Jika Kosong)
        if (empty($record->nomor_induk)) {
            $tahun = now()->format('Y');
            $jurusanId = str_pad($record->jurusan_id, 2, '0', STR_PAD_LEFT);
            
            $lastRecord = self::where('status_pendaftaran', 'Diterima')
                ->where('jurusan_id', $record->jurusan_id)
                ->whereYear('updated_at', $tahun)
                ->whereNotNull('nomor_induk')
                ->orderBy('nomor_induk', 'desc')
                ->first();

            $nextNumber = $lastRecord ? ((int) substr($lastRecord->nomor_induk, -3)) + 1 : 1;
            $record->nomor_induk = $tahun . $jurusanId . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        }

        // 2. GENERATE REFERRAL (Jika Kosong)
        if (empty($record->kode_referral_saya)) {
            $namaDepan = strtoupper(substr(str_replace(' ', '', $record->nama_lengkap), 0, 4));
            $record->kode_referral_saya = $namaDepan . rand(100, 999);
        }

    } else {
        // 3. KOSONGKAN JIKA STATUS BUKAN 'Diterima'
        // Ini otomatis jalan kalau Admin ganti status dari Diterima ke status lain
        $record->nomor_induk = null;
        $record->kode_referral_saya = null;
        $record->kelas_kursi_id = null; // Kosongkan juga kelasnya agar kursi kembali tersedia
    }
});
}

    public static function getNavigationBadge(): ?string
    {
        // Hitung pendaftar yang belum dibaca (is_read = false)
        return static::getModel()::where('is_read', false)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger'; // Warna merah
    }

    public function getTotalPendapatanReferralAttribute()
    {
        $setting = \App\Models\ReferralSetting::where('tahun_ajaran_id', $this->tahun_ajaran_id)
                    ->where('gelombang_id', $this->gelombang_id)
                    ->where('is_active', true)
                    ->first();

        if (!$setting || empty($setting->jurusan_settings)) return 0;

        $totalPendapatanSemuaJurusan = 0;
        
        // Ambil daftar anak buah (siswa yang diajak dan sudah Diterima)
        $anakBuah = self::where('pakai_referral_siapa', $this->kode_referral_saya)
                        ->where('status_pendaftaran', 'Diterima')
                        ->get()
                        ->groupBy('jurusan_id'); // Kelompokkan pendaftar per jurusan

        foreach ($setting->jurusan_settings as $rules) {
            $jurusanId = $rules['jurusan_id'];
            $nominalBonus = $rules['nominal'];
            $limitBonus = $rules['maksimal_pendapatan'];

            // Cek apakah ada anak buah di jurusan ini
            if ($anakBuah->has($jurusanId)) {
                $jumlahSiswaDiJurusanIni = $anakBuah->get($jurusanId)->count();
                $hitungRaw = $jumlahSiswaDiJurusanIni * $nominalBonus;
                
                // Terapkan batas maksimal per jurusan
                $totalPendapatanSemuaJurusan += min($hitungRaw, $limitBonus);
            }
        }

        return $totalPendapatanSemuaJurusan;
    }

    public function pemilikReferral()
    {
        // Hubungkan pakai_referral_siapa (kode di tabel spmb) ke kode_referral (di tabel users)
        return $this->belongsTo(Spmb::class, 'pakai_referral_siapa', 'kode_referral_saya');
    }
}