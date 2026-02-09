<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pengajuan Perpindahan Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <x-container>
            <x-card>
                <x-card.header>
                    <x-card.title>
                        Edit Pengajuan Perpindahan Penduduk
                    </x-card.title>
                    <x-card.description>
                        Ubah data pengajuan perpindahan penduduk
                    </x-card.description>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('pindahs.update', $pindah->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Data Pemohon -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-gray-900 border-b pb-3">Data Pemohon</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <x-input-label for="nomor_kartu_keluarga" :value="__('Nomor Kartu Keluarga')" />
                                    <x-text-input id="nomor_kartu_keluarga" class="block mt-1 w-full" type="text" name="nomor_kartu_keluarga" :value="old('nomor_kartu_keluarga', $pindah->nomor_kartu_keluarga)" placeholder="16 digit" required />
                                    <x-input-error :messages="$errors->get('nomor_kartu_keluarga')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="nama_lengkap_pemohon" :value="__('Nama Lengkap')" />
                                    <x-text-input id="nama_lengkap_pemohon" class="block mt-1 w-full" type="text" name="nama_lengkap_pemohon" :value="old('nama_lengkap_pemohon', $pindah->nama_lengkap_pemohon)" placeholder="Nama sesuai KTP" required />
                                    <x-input-error :messages="$errors->get('nama_lengkap_pemohon')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="nik_pemohon" :value="__('NIK')" />
                                    <x-text-input id="nik_pemohon" class="block mt-1 w-full" type="text" name="nik_pemohon" :value="old('nik_pemohon', $pindah->nik_pemohon)" placeholder="16 digit" required />
                                    <x-input-error :messages="$errors->get('nik_pemohon')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Alamat Asal dan Tujuan -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Alamat Asal -->
                            <div class="p-6 border-2 border-gray-200 rounded-lg bg-blue-50 shadow-sm">
                                <h3 class="text-lg font-semibold mb-6 text-blue-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Alamat Asal
                                </h3>
                                <div class="space-y-5">
                                    <div>
                                        <x-input-label for="alamat_asal" :value="__('Alamat Lengkap')" />
                                        <x-text-input id="alamat_asal" class="block mt-2 w-full" type="text" name="alamat_asal" :value="old('alamat_asal', $pindah->alamat_asal)" required />
                                        <x-input-error :messages="$errors->get('alamat_asal')" class="mt-2" />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="rt_asal" :value="__('RT')" />
                                            <x-text-input id="rt_asal" class="block mt-2 w-full" type="text" name="rt_asal" :value="old('rt_asal', $pindah->rt_asal)" />
                                            <x-input-error :messages="$errors->get('rt_asal')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="rw_asal" :value="__('RW')" />
                                            <x-text-input id="rw_asal" class="block mt-2 w-full" type="text" name="rw_asal" :value="old('rw_asal', $pindah->rw_asal)" />
                                            <x-input-error :messages="$errors->get('rw_asal')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="kelurahan_asal" :value="__('Kelurahan')" />
                                            <x-text-input id="kelurahan_asal" class="block mt-2 w-full" type="text" name="kelurahan_asal" :value="old('kelurahan_asal', $pindah->kelurahan_asal)" required />
                                            <x-input-error :messages="$errors->get('kelurahan_asal')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="kecamatan_asal" :value="__('Kecamatan')" />
                                            <x-text-input id="kecamatan_asal" class="block mt-2 w-full" type="text" name="kecamatan_asal" :value="old('kecamatan_asal', $pindah->kecamatan_asal)" />
                                            <x-input-error :messages="$errors->get('kecamatan_asal')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="kabupaten_asal" :value="__('Kabupaten')" />
                                            <x-text-input id="kabupaten_asal" class="block mt-2 w-full" type="text" name="kabupaten_asal" :value="old('kabupaten_asal', $pindah->kabupaten_asal)" required />
                                            <x-input-error :messages="$errors->get('kabupaten_asal')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="provinsi_asal" :value="__('Provinsi')" />
                                            <x-text-input id="provinsi_asal" class="block mt-2 w-full" type="text" name="provinsi_asal" :value="old('provinsi_asal', $pindah->provinsi_asal)" />
                                            <x-input-error :messages="$errors->get('provinsi_asal')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="kode_pos_asal" :value="__('Kode Pos')" />
                                        <x-text-input id="kode_pos_asal" class="block mt-2 w-full" type="text" name="kode_pos_asal" :value="old('kode_pos_asal', $pindah->kode_pos_asal)" />
                                        <x-input-error :messages="$errors->get('kode_pos_asal')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat Tujuan -->
                            <div class="p-6 border-2 border-gray-200 rounded-lg bg-green-50 shadow-sm">
                                <h3 class="text-lg font-semibold mb-6 text-green-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Alamat Tujuan
                                </h3>
                                <div class="space-y-5">
                                    <div>
                                        <x-input-label for="alamat_tujuan" :value="__('Alamat Lengkap')" />
                                        <x-text-input id="alamat_tujuan" class="block mt-2 w-full" type="text" name="alamat_tujuan" :value="old('alamat_tujuan', $pindah->alamat_tujuan)" required />
                                        <x-input-error :messages="$errors->get('alamat_tujuan')" class="mt-2" />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="rt_tujuan" :value="__('RT')" />
                                            <x-text-input id="rt_tujuan" class="block mt-2 w-full" type="text" name="rt_tujuan" :value="old('rt_tujuan', $pindah->rt_tujuan)" />
                                            <x-input-error :messages="$errors->get('rt_tujuan')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="rw_tujuan" :value="__('RW')" />
                                            <x-text-input id="rw_tujuan" class="block mt-2 w-full" type="text" name="rw_tujuan" :value="old('rw_tujuan', $pindah->rw_tujuan)" />
                                            <x-input-error :messages="$errors->get('rw_tujuan')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="kelurahan_tujuan" :value="__('Kelurahan')" />
                                            <x-text-input id="kelurahan_tujuan" class="block mt-2 w-full" type="text" name="kelurahan_tujuan" :value="old('kelurahan_tujuan', $pindah->kelurahan_tujuan)" required />
                                            <x-input-error :messages="$errors->get('kelurahan_tujuan')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="kecamatan_tujuan" :value="__('Kecamatan')" />
                                            <x-text-input id="kecamatan_tujuan" class="block mt-2 w-full" type="text" name="kecamatan_tujuan" :value="old('kecamatan_tujuan', $pindah->kecamatan_tujuan)" required />
                                            <x-input-error :messages="$errors->get('kecamatan_tujuan')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="kabupaten_tujuan" :value="__('Kabupaten')" />
                                            <x-text-input id="kabupaten_tujuan" class="block mt-2 w-full" type="text" name="kabupaten_tujuan" :value="old('kabupaten_tujuan', $pindah->kabupaten_tujuan)" required />
                                            <x-input-error :messages="$errors->get('kabupaten_tujuan')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="provinsi_tujuan" :value="__('Provinsi')" />
                                            <x-text-input id="provinsi_tujuan" class="block mt-2 w-full" type="text" name="provinsi_tujuan" :value="old('provinsi_tujuan', $pindah->provinsi_tujuan)" required />
                                            <x-input-error :messages="$errors->get('provinsi_tujuan')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="kode_pos_tujuan" :value="__('Kode Pos')" />
                                        <x-text-input id="kode_pos_tujuan" class="block mt-2 w-full" type="text" name="kode_pos_tujuan" :value="old('kode_pos_tujuan', $pindah->kode_pos_tujuan)" />
                                        <x-input-error :messages="$errors->get('kode_pos_tujuan')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alasan dan Status -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-gray-900 border-b pb-3">Informasi Perpindahan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="alasan_pindah" :value="__('Alasan Pindah')" />
                                    <select id="alasan_pindah" name="alasan_pindah" class="block mt-2 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">-- Pilih Alasan --</option>
                                        <option value="pekerjaan" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'pekerjaan' ? 'selected' : '' }}>Pekerjaan</option>
                                        <option value="pendidikan" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                        <option value="keamanan" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                                        <option value="kesehatan" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                        <option value="perumahan" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'perumahan' ? 'selected' : '' }}>Perumahan</option>
                                        <option value="keluarga" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                                        <option value="lainnya" {{ old('alasan_pindah', $pindah->alasan_pindah) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('alasan_pindah')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="status_pindah_keluarga" :value="__('Status Pindah Keluarga')" />
                                    <select id="status_pindah_keluarga" name="status_pindah_keluarga" class="block mt-2 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="kepala_keluarga" {{ old('status_pindah_keluarga', $pindah->status_pindah_keluarga) == 'kepala_keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                                        <option value="kepala_keluarga_semua" {{ old('status_pindah_keluarga', $pindah->status_pindah_keluarga) == 'kepala_keluarga_semua' ? 'selected' : '' }}>Kepala Keluarga (Semua)</option>
                                        <option value="kepala_keluarga_sebagian" {{ old('status_pindah_keluarga', $pindah->status_pindah_keluarga) == 'kepala_keluarga_sebagian' ? 'selected' : '' }}>Kepala Keluarga (Sebagian)</option>
                                        <option value="anggota_keluarga" {{ old('status_pindah_keluarga', $pindah->status_pindah_keluarga) == 'anggota_keluarga' ? 'selected' : '' }}>Anggota Keluarga</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status_pindah_keluarga')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Anggota Keluarga -->
                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b pb-3">
                                <h3 class="text-lg font-semibold text-gray-900">Anggota Keluarga yang Ikut Pindah</h3>
                                <button type="button" id="add-row" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Anggota
                                </button>
                            </div>
                            
                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table id="keluarga-table" class="w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/3">NIK</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2">Nama Lengkap</th>
                                            <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="keluarga-body" class="bg-white divide-y divide-gray-200">
                                        @foreach ($pindah->keluargas as $i => $kel)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4">
                                                    <input type="hidden" name="keluargas[{{ $i }}][id]" value="{{ $kel->id }}">
                                                    <x-text-input class="block w-full" type="text" name="keluargas[{{ $i }}][nik]" :value="old('keluargas.'.$i.'.nik', $kel->nik)" placeholder="Masukkan NIK 16 digit" required />
                                                    <x-input-error :messages="$errors->get('keluargas.'.$i.'.nik')" class="mt-1" />
                                                </td>
                                                <td class="px-6 py-4">
                                                    <x-text-input class="block w-full" type="text" name="keluargas[{{ $i }}][nama_lengkap]" :value="old('keluargas.'.$i.'.nama_lengkap', $kel->nama_lengkap)" placeholder="Masukkan Nama Lengkap" required />
                                                    <x-input-error :messages="$errors->get('keluargas.'.$i.'.nama_lengkap')" class="mt-1" />
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center justify-center gap-2">
                                                        <button type="button" style="background-color: #16a34a !important; color: #ffffff !important;" class="add-row-btn hover:opacity-90 px-3 py-1.5 rounded text-sm transition-colors flex items-center justify-center" title="Tambah Anggota">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ffffff !important;">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                            </svg>
                                                        </button>
                                                        <button type="button" style="background-color: #dc2626 !important; color: #ffffff !important;" class="remove-row hover:opacity-90 px-3 py-1.5 rounded text-sm transition-colors">
                                                            <span style="color: #ffffff !important;">Hapus</span>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Upload File -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-gray-900 border-b pb-3">Dokumen Pendukung</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <x-input-label for="foto" :value="__('Foto (Opsional)')" />
                                    @if($pindah->foto)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $pindah->foto) }}" alt="Foto saat ini" class="w-full rounded-lg border border-gray-200 shadow-sm mb-2">
                                            <p class="text-sm text-gray-600">Foto saat ini</p>
                                        </div>
                                    @endif
                                    <input id="foto" class="block mt-2 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="foto" accept="image/*" />
                                    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, GIF (Maks 2MB)</p>
                                </div>

                                <div>
                                    <x-input-label for="kk_file" :value="__('File Kartu Keluarga (KK) (Opsional)')" />
                                    @if($pindah->kk_file)
                                        <div class="mb-3">
                                            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-3 mb-2">
                                                <div class="flex-1 min-w-0">
                                                    <p class="truncate text-sm font-medium text-gray-900">{{ basename($pindah->kk_file) }}</p>
                                                    <p class="text-xs text-gray-500">File KK saat ini</p>
                                                </div>
                                                <a href="{{ asset('storage/' . $pindah->kk_file) }}" download
                                                   class="ml-3 inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-700 transition-colors">
                                                    <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                    </svg>
                                                    Download
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                    <input id="kk_file" class="block mt-2 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="kk_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                                    <x-input-error :messages="$errors->get('kk_file')" class="mt-2" />
                                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah file KK. Format: PDF, DOC, DOCX, JPG, PNG (Maks 5MB)</p>
                                </div>

                                <div>
                                    <x-input-label for="ttd_elektronik" :value="__('TTD Elektronik (PNG) (Opsional)')" />
                                    @if($pindah->ttd_elektronik)
                                        <div class="mb-3">
                                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 mb-2">
                                                <p class="text-sm text-gray-700 mb-2">TTD Elektronik saat ini:</p>
                                                <img src="{{ asset('storage/' . $pindah->ttd_elektronik) }}" alt="TTD Elektronik" class="max-w-xs h-20 object-contain border border-gray-300 rounded">
                                            </div>
                                        </div>
                                    @endif
                                    <input id="ttd_elektronik" class="block mt-2 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="ttd_elektronik" accept=".png" />
                                    <x-input-error :messages="$errors->get('ttd_elektronik')" class="mt-2" />
                                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah TTD. Format: PNG (Maks 2MB). TTD akan ditampilkan di surat print.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4 pt-6 mt-6 border-t">
                            <a href="{{ route('pindahs.index') }}" 
                               class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                Batal
                            </a>
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5">
                                Simpan Perubahan
                            </x-primary-button>
                        </div>
                    </form>
                </x-card.content>
            </x-card>
        </x-container>
    </div>
</x-app-layout>

<script>
    let rowIndex = {{ $pindah->keluargas->count() }};

    function createRow(index) {
        return `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
                <input type="text"
                    name="keluargas[${index}][nik]"
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Masukkan NIK 16 digit"
                    required>
            </td>
            <td class="px-6 py-4">
                <input type="text"
                    name="keluargas[${index}][nama_lengkap]"
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Masukkan Nama Lengkap"
                    required>
            </td>
            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-2">
                    <button type="button" style="background-color: #16a34a !important; color: #ffffff !important;" class="add-row-btn hover:opacity-90 px-3 py-1.5 rounded text-sm transition-colors flex items-center justify-center" title="Tambah Anggota">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ffffff !important;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                    <button type="button" style="background-color: #dc2626 !important; color: #ffffff !important;" class="remove-row hover:opacity-90 px-3 py-1.5 rounded text-sm transition-colors">
                        <span style="color: #ffffff !important;">Hapus</span>
                    </button>
                </div>
            </td>
        </tr>
        `;
    }

    // Fungsi untuk menambah baris
    function addRowAfter(button) {
        const tbody = document.getElementById('keluarga-body');
        const currentRow = button.closest('tr');
        const newRow = document.createElement('tr');
        newRow.className = 'hover:bg-gray-50';
        newRow.innerHTML = createRow(rowIndex);
        currentRow.insertAdjacentElement('afterend', newRow);
        rowIndex++;
    }

    // Tombol tambah di header (jika masih digunakan)
    if (document.getElementById('add-row')) {
        document.getElementById('add-row').addEventListener('click', function () {
            const tbody = document.getElementById('keluarga-body');
            tbody.insertAdjacentHTML('beforeend', createRow(rowIndex));
            rowIndex++;
        });
    }

    // Event delegation untuk tombol tambah di setiap baris
    document.addEventListener('click', function (e) {
        if (e.target.closest('.add-row-btn')) {
            const button = e.target.closest('.add-row-btn');
            addRowAfter(button);
        }
        
        if (e.target.classList.contains('remove-row') || e.target.closest('.remove-row')) {
            const button = e.target.classList.contains('remove-row') ? e.target : e.target.closest('.remove-row');
            const tbody = document.getElementById('keluarga-body');
            if (tbody.children.length > 1) {
                button.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 anggota keluarga');
            }
        }
    });
</script>
