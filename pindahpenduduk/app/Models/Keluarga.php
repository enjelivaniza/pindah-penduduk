<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluarga extends Model
{
    protected $fillable = [
        'pindah_id',
        'nik',
        'nama_lengkap',
        'hubungan',
    ];

    public function pindah(): BelongsTo
    {
        return $this->belongsTo(Pindah::class);
    }
}
