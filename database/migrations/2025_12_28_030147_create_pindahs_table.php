<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pindahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('nomor_kartu_keluarga');
            $table->string('nama_lengkap_pemohon');
            $table->string('nik_pemohon', 16);
            $table->string('alamat_asal');
            $table->string('rt_asal', 3)->nullable();
            $table->string('rw_asal', 3)->nullable();
            $table->string('kelurahan_asal');
            $table->string('kecamatan_asal')->nullable();
            $table->string('kabupaten_asal');
            $table->string('provinsi_asal')->nullable();
            $table->string('kode_pos_asal', 5)->nullable();
            $table->string('alamat_tujuan');
            $table->string('rt_tujuan', 3)->nullable();
            $table->string('rw_tujuan', 3)->nullable();
            $table->string('kelurahan_tujuan');
            $table->string('kecamatan_tujuan');
            $table->string('kabupaten_tujuan');
            $table->string('provinsi_tujuan');
            $table->string('kode_pos_tujuan', 5)->nullable();

            $table->enum('alasan_pindah', [
                'pekerjaan',
                'pendidikan',
                'keamanan',
                'kesehatan',
                'perumahan',
                'keluarga',
                'lainnya'
            ]);
            
            $table->enum('status_pindah_keluarga', [
                'kepala_keluarga',
                'kepala_keluarga_semua',
                'kepala_keluarga_sebagian',
                'anggota_keluarga'
            ]);

            $table->enum('status_pengajuan', ['diajukan', 'verifikasi', 'diterima'])
      ->default('diajukan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pindahs');
    }
};
