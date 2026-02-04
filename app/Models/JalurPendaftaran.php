<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JalurPendaftaran extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sekolah_id', // WAJIB ADA agar mass assignment tidak error
        'nama_jalur',
        'is_active',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }
    }
