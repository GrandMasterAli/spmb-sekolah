<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPpdb extends Model
{
    protected $fillable = [
        'sekolah_id', 
        'tahun_ajaran_id', 
        'gelombang_id', 
        'is_bukapendaftaran', 
        'tgl_buka', 
        'tgl_tutup'
    ];

    public function sekolah() { return $this->belongsTo(Sekolah::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function gelombang() { return $this->belongsTo(Gelombang::class); }

    public function jurusans(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        // Cukup ini saja, hapus versi yang tanpa return type
        return $this->belongsToMany(Jurusan::class, 'jurusan_status_ppdb');
    }

    protected $casts = [
        'tgl_buka' => 'datetime',
        'tgl_tutup' => 'datetime',
    ];

    protected static function booted()
    {
        // LOGIKA 1: Otomatis matikan jika waktu habis (yang kita buat sebelumnya)
        static::retrieved(function ($record) {
            if ($record->is_bukapendaftaran && $record->tgl_tutup && now()->gt($record->tgl_tutup)) {
                $record->is_bukapendaftaran = false;
                $record->save();
            }
        });

        // LOGIKA 2: Pastikan hanya 1 yang aktif per Sekolah (Tenancy)
        // Menjalankan perintah sebelum data disimpan (saving) ke database
        static::saving(function ($record) {
            // Jika data yang akan disimpan ini statusnya "Dibuka" (true)
            if ($record->is_bukapendaftaran) {
                // Matikan semua pendaftaran lain milik sekolah yang sama
                static::where('sekolah_id', $record->sekolah_id)
                    ->where('id', '!=', $record->id) // Kecuali data yang sedang diproses ini
                    ->update(['is_bukapendaftaran' => false]);
            }
        });
    }
}
