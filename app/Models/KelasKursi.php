<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KelasKursi extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    // Relasi yang dicari Filament tapi dianggap NULL karena belum dibuat:
    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function gelombang(): BelongsTo
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    // Accessor untuk hitung kursi
    public function getKursiTerisiAttribute()
    {
        $totalDiterima = Spmb::where('jurusan_id', $this->jurusan_id)
            ->where('tahun_ajaran_id', $this->tahun_ajaran_id)
            ->where('gelombang_id', $this->gelombang_id)
            ->where('status_pendaftaran', 'Diterima')
            ->count();

        $kapasitasSudahTerpakai = self::where('jurusan_id', $this->jurusan_id)
            ->where('tahun_ajaran_id', $this->tahun_ajaran_id)
            ->where('gelombang_id', $this->gelombang_id)
            ->where('id', '<', $this->id)
            ->sum('jumlah_kursi');

        $sisaSiswa = max(0, $totalDiterima - $kapasitasSudahTerpakai);
        return min($sisaSiswa, $this->jumlah_kursi);
    }

    public function getKursiKosongAttribute()
    {
        return $this->jumlah_kursi - $this->kursi_terisi;
    }
}