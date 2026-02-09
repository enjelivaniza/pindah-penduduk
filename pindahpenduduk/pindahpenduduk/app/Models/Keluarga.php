<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    protected $fillable = [
        'pindah_id',
        'nik',
        'nama_lengkap',
    ];

    public function pindah(): BelongsTo
    {
        return $this->belongsTo(Pindah::class);
    }
}
