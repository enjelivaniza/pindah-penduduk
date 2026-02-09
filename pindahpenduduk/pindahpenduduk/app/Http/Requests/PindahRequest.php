<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PindahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nomor_kartu_keluarga' => 'required|string',
            'nama_lengkap_pemohon' => 'required|string',
            'nik_pemohon' => 'required|string',

            'alamat_asal' => 'required|string',
            'rt_asal' => 'required|string',
            'rw_asal' => 'required|string',
            'kelurahan_asal' => 'required|string',
            'kecamatan_asal' => 'required|string',
            'kabupaten_asal' => 'required|string',
            'provinsi_asal' => 'required|string',
            'kode_pos_asal' => 'required|string',

            'alamat_tujuan' => 'required|string',
            'rt_tujuan' => 'required|string',
            'rw_tujuan' => 'required|string',
            'kelurahan_tujuan' => 'required|string',
            'kecamatan_tujuan' => 'required|string',
            'kabupaten_tujuan' => 'required|string',
            'provinsi_tujuan' => 'required|string',
            'kode_pos_tujuan' => 'required|string',

            'alasan_pindah' => 'required|string',
            'status_pindah_keluarga' => 'required|in:kepala_keluarga,kepala_keluarga_semua,kepala_keluarga_sebagian,anggota_keluarga',
        ];
    }
}
