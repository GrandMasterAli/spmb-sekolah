<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sekolah_id', 
        'nama_jurusan', 
        'kode_jurusan', 
        'biaya_pendaftaran', // Tambahkan ini
        'is_active'
    ];

    public function kelasKursis(): HasMany
    {
        return $this->hasMany(KelasKursi::class);
    }

    public function sekolah() { return $this->belongsTo(Sekolah::class); }
}
