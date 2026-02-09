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
            'nomor_kartu_keluarga' => 'required|string|max:255',
            'nama_lengkap_pemohon' => 'required|string|max:255',
            'nik_pemohon' => 'required|string|size:16|regex:/^[0-9]+$/',

            'alamat_asal' => 'required|string|max:255',
            'rt_asal' => 'nullable|string|max:3',
            'rw_asal' => 'nullable|string|max:3',
            'kelurahan_asal' => 'required|string|max:255',
            'kecamatan_asal' => 'nullable|string|max:255',
            'kabupaten_asal' => 'required|string|max:255',
            'provinsi_asal' => 'nullable|string|max:255',
            'kode_pos_asal' => 'nullable|string|max:5',

            'alamat_tujuan' => 'required|string|max:255',
            'rt_tujuan' => 'nullable|string|max:3',
            'rw_tujuan' => 'nullable|string|max:3',
            'kelurahan_tujuan' => 'required|string|max:255',
            'kecamatan_tujuan' => 'required|string|max:255',
            'kabupaten_tujuan' => 'required|string|max:255',
            'provinsi_tujuan' => 'required|string|max:255',
            'kode_pos_tujuan' => 'nullable|string|max:5',

            'alasan_pindah' => 'required|in:pekerjaan,pendidikan,keamanan,kesehatan,perumahan,keluarga,lainnya',
            'status_pindah_keluarga' => 'required|in:kepala_keluarga,kepala_keluarga_semua,kepala_keluarga_sebagian,anggota_keluarga',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kk_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'ttd_elektronik' => 'nullable|file|mimes:png|max:2048',
            'keluargas' => 'required|array|min:1',
            'keluargas.*.nik' => 'required|string|size:16|regex:/^[0-9]+$/',
            'keluargas.*.nama_lengkap' => 'required|string|max:255',
            'keluargas.*.hubungan' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik_pemohon.size' => 'NIK harus terdiri dari 16 digit angka.',
            'nik_pemohon.regex' => 'NIK hanya boleh berisi angka.',
            'nomor_kartu_keluarga.required' => 'Nomor Kartu Keluarga wajib diisi.',
            'nama_lengkap_pemohon.required' => 'Nama lengkap pemohon wajib diisi.',
            'alamat_asal.required' => 'Alamat asal wajib diisi.',
            'alamat_tujuan.required' => 'Alamat tujuan wajib diisi.',
            'kelurahan_asal.required' => 'Kelurahan asal wajib diisi.',
            'kabupaten_asal.required' => 'Kabupaten asal wajib diisi.',
            'kelurahan_tujuan.required' => 'Kelurahan tujuan wajib diisi.',
            'kecamatan_tujuan.required' => 'Kecamatan tujuan wajib diisi.',
            'kabupaten_tujuan.required' => 'Kabupaten tujuan wajib diisi.',
            'provinsi_tujuan.required' => 'Provinsi tujuan wajib diisi.',
            'alasan_pindah.required' => 'Alasan pindah wajib dipilih.',
            'status_pindah_keluarga.required' => 'Status pindah keluarga wajib dipilih.',
        ];
    }
}
