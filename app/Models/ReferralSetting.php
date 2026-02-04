<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; 

class ReferralSetting extends Model
{
    protected $fillable = [
        'tahun_ajaran_id', 
        'gelombang_id', 
        'jurusan_id', 
        'jalur_pendaftaran_id', 
        'nominal_per_siswa', 
        'maksimal_pendapatan', 
        'is_active', 
        'sekolah_id'
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function gelombang(): BelongsTo
    {
        return $this->belongsTo(Gelombang::class);
    }

    // PASTIKAN DUA FUNGSI INI ADA
    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function jalurPendaftaran(): BelongsTo
    {
        return $this->belongsTo(JalurPendaftaran::class, 'jalur_pendaftaran_id');
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }
}
