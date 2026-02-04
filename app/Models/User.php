<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Collection;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser, HasTenants
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'id_siswa',
        'is_read',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- STRUKTUR MULTI-TENANT (Wajib ada untuk HasTenants) ---

    /**
     * Mengembalikan koleksi sekolah yang dimiliki user.
     */
    public function getTenants(Panel $panel): Collection
    {
        return $this->sekolahs;
    }

    /**
     * Menentukan apakah user bisa mengakses tenant (sekolah) tertentu.
     */
    public function canAccessTenant(Model $tenant): bool
    {
        return $this->sekolahs->contains($tenant);
    }

    /**
     * Menentukan apakah user bisa masuk ke panel Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Ambil daftar role yang dilarang masuk admin
        $roleSiswa = ['Calon_Siswa', 'Siswa', 'Wali_Murid'];

        if ($panel->getId() === 'admin') {
            // Izinkan ke /admin ASALKAN user TIDAK memiliki role siswa
            return ! $this->hasAnyRole($roleSiswa);
        }

        if ($panel->getId() === 'siswa') {
            // Izinkan ke /siswa HANYA JIKA user memiliki role siswa
            return $this->hasAnyRole($roleSiswa);
        }

        return false;
    }

    // --- RELASI ---

    /**
     * Relasi many-to-many ke model Sekolah.
     */
    public function sekolahs(): BelongsToMany
    {
        return $this->belongsToMany(Sekolah::class);
    }
}