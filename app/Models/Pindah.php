<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'status',
        'foto',
        'kk_file',
        'ttd_elektronik',
        'dokumen_pendukung',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function keluargas(): HasMany
    {
        return $this->hasMany(Keluarga::class);
    }
}
