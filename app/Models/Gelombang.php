<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gelombang extends Model
{
    use SoftDeletes;

    protected $fillable = ['sekolah_id', 'nama_gelombang', 'status_gelombang'];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }
}
