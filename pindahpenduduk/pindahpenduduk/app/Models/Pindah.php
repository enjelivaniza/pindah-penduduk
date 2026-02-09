<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pindah extends Model
{
    protected $fillable = [
        'user_id',
        'nomor_kartu_keluarga',
        'nama_lengkap_pemohon',
        'nik_pemohon',
        'alamat_asal',
        'rt_asal',
        'rw_asal',
        'kelurahan_asal',
        'kecamatan_asal',
        'kabupaten_asal',
        'provinsi_asal',
        'kode_pos_asal',
        'alamat_tujuan',
        'rt_tujuan',
        'rw_tujuan',
        'kelurahan_tujuan',
        'kecamatan_tujuan',
        'kabupaten_tujuan',
        'provinsi_tujuan',
        'kode_pos_tujuan',
        'alasan_pindah',
        'status_pindah_keluarga',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function keluargas(): HasMany
    {
        return $this->hasMany(Keluarga::class);
    }
}
