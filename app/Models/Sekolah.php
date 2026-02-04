<?php

namespace App\Models;

use Filament\Models\Contracts\HasName; // IMPORT INI
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sekolah extends Model implements HasName // TAMBAHKAN IMPLEMENTS
{
    protected $fillable = [
        'nama_sekolah',
        'slug',
        'npsn',
        'alamat',
        'kepala_sekolah',
        'email_sekolah',
        'telp_lokal',
        'telp_seluler',
        'has_whatsapp',
        'visi',
        'misi',
        'logo',
        'website',
    ];

    // TAMBAHKAN METHOD INI
    public function getFilamentName(): string
    {
        return $this->nama_sekolah;
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class, 'sekolah_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function tahunAjarans(): HasMany
    {
        return $this->hasMany(TahunAjaran::class);
    }

    public function gelombangs(): HasMany
    {
        return $this->hasMany(Gelombang::class);
    }

    public function statusPpdbs(): HasMany
    {
        return $this->hasMany(StatusPpdb::class);
    }

    public function jurusans(): HasMany
    {
        return $this->hasMany(Jurusan::class);
    }

    public function sekolahs(): HasMany
    {
        // Relasi ke dirinya sendiri agar muncul di resource tenant
        return $this->hasMany(Sekolah::class, 'id', 'id');
    }

    public function kelasKursis(): HasMany
    {
        return $this->hasMany(KelasKursi::class);
    }

    public function referralSettings(): HasMany
    {
        return $this->hasMany(ReferralSetting::class);
    }

    public function jalurPendaftarans(): HasMany
    {
        return $this->hasMany(JalurPendaftaran::class);
    }
}