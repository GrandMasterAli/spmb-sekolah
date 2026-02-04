<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Role extends SpatieRole
{
    protected static function booted()
    {
        // Filter otomatis berdasarkan sekolah yang sedang login
        static::addGlobalScope('sekolah', function (Builder $builder) {
            if (auth()->check() && filament()->getTenant()) {
                $builder->where('sekolah_id', filament()->getTenant()->id);
            }
        });

        // Otomatis isi sekolah_id saat membuat role baru
        static::creating(function ($role) {
            if (auth()->check() && filament()->getTenant()) {
                $role->sekolah_id = filament()->getTenant()->id;
            }
        });
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'sekolah_id');
    }
}