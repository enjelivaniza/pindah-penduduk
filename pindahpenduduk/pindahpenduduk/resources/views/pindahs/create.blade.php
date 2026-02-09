<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pindah Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <x-container>
            <x-card>
                <x-card.header>
                    <x-card.title>
                        Ajukan perpindahan penduduk
                    </x-card.title>
                    <x-card.description>
                        
                    </x-card.description>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('pindahs.store') }}" method="post" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
                        @csrf

                        <div>
                            <x-input-label for="nomor_kartu_keluarga" :value="__('Nomor Kartu Keluarga')" />
                            <x-text-input id="nomor_kartu_keluarga" class="block mt-1 w-full" type="text" name="nomor_kartu_keluarga" :value="old('nomor_kartu_keluarga')" required />
                            <x-input-error :messages="$errors->get('nomor_kartu_keluarga')" class="mt-2" />

                            <x-input-label for="nama_lengkap_pemohon" :value="__('Nama Lengkap')" class="mt-4" />
                            <x-text-input id="nama_lengkap_pemohon" class="block mt-1 w-full" type="text" name="nama_lengkap_pemohon" :value="old('nama_lengkap_pemohon')" required />
                            <x-input-error :messages="$errors->get('nama_lengkap_pemohon')" class="mt-2" />

                            <x-input-label for="nik_pemohon" :value="__('NIK')" class="mt-4" />
                            <x-text-input id="nik_pemohon" class="block mt-1 w-full" type="text" name="nik_pemohon" :value="old('nik_pemohon')" required />
                            <x-input-error :messages="$errors->get('nik_pemohon')" class="mt-2" />
                        </div>

                        <div></div>

                        <div class="p-4 border rounded-lg bg-gray-50">
                            <h3 class="text-lg font-semibold mb-4">Alamat Asal</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <x-input-label for="alamat_asal" :value="__('Alamat Asal')" />
                                    <x-text-input id="alamat_asal" class="block mt-1 w-full" type="text" name="alamat_asal" :value="old('alamat_asal')" required />
                                    <x-input-error :messages="$errors->get('alamat_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="rt_asal" :value="__('RT')" />
                                    <x-text-input id="rt_asal" class="block mt-1 w-full" type="text" name="rt_asal" :value="old('rt_asal')" required />
                                    <x-input-error :messages="$errors->get('rt_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="rw_asal" :value="__('RW')" />
                                    <x-text-input id="rw_asal" class="block mt-1 w-full" type="text" name="rw_asal" :value="old('rw_asal')" required />
                                    <x-input-error :messages="$errors->get('rw_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kelurahan_asal" :value="__('Kelurahan')" />
                                    <x-text-input id="kelurahan_asal" class="block mt-1 w-full" type="text" name="kelurahan_asal" :value="old('kelurahan_asal')" required />
                                    <x-input-error :messages="$errors->get('kelurahan_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kecamatan_asal" :value="__('Kecamatan')" />
                                    <x-text-input id="kecamatan_asal" class="block mt-1 w-full" type="text" name="kecamatan_asal" :value="old('kecamatan_asal')" required />
                                    <x-input-error :messages="$errors->get('kecamatan_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kabupaten_asal" :value="__('Kabupaten')" />
                                    <x-text-input id="kabupaten_asal" class="block mt-1 w-full" type="text" name="kabupaten_asal" :value="old('kabupaten_asal')" required />
                                    <x-input-error :messages="$errors->get('kabupaten_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="provinsi_asal" :value="__('Provinsi')" />
                                    <x-text-input id="provinsi_asal" class="block mt-1 w-full" type="text" name="provinsi_asal" :value="old('provinsi_asal')" required />
                                    <x-input-error :messages="$errors->get('provinsi_asal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kode_pos_asal" :value="__('Kode Pos')" />
                                    <x-text-input id="kode_pos_asal" class="block mt-1 w-full" type="text" name="kode_pos_asal" :value="old('kode_pos_asal')" required />
                                    <x-input-error :messages="$errors->get('kode_pos_asal')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="p-4 border rounded-lg bg-gray-50">
                            <h3 class="text-lg font-semibold mb-4">Alamat Tujuan</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <x-input-label for="alamat_tujuan" :value="__('Alamat Tujuan')" />
                                    <x-text-input id="alamat_tujuan" class="block mt-1 w-full" type="text" name="alamat_tujuan" :value="old('alamat_tujuan')" required />
                                    <x-input-error :messages="$errors->get('alamat_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="rt_tujuan" :value="__('RT')" />
                                    <x-text-input id="rt_tujuan" class="block mt-1 w-full" type="text" name="rt_tujuan" :value="old('rt_tujuan')" required />
                                    <x-input-error :messages="$errors->get('rt_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="rw_tujuan" :value="__('RW')" />
                                    <x-text-input id="rw_tujuan" class="block mt-1 w-full" type="text" name="rw_tujuan" :value="old('rw_tujuan')" required />
                                    <x-input-error :messages="$errors->get('rw_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kelurahan_tujuan" :value="__('Kelurahan')" />
                                    <x-text-input id="kelurahan_tujuan" class="block mt-1 w-full" type="text" name="kelurahan_tujuan" :value="old('kelurahan_tujuan')" required />
                                    <x-input-error :messages="$errors->get('kelurahan_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kecamatan_tujuan" :value="__('Kecamatan')" />
                                    <x-text-input id="kecamatan_tujuan" class="block mt-1 w-full" type="text" name="kecamatan_tujuan" :value="old('kecamatan_tujuan')" required />
                                    <x-input-error :messages="$errors->get('kecamatan_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kabupaten_tujuan" :value="__('Kabupaten')" />
                                    <x-text-input id="kabupaten_tujuan" class="block mt-1 w-full" type="text" name="kabupaten_tujuan" :value="old('kabupaten_tujuan')" required />
                                    <x-input-error :messages="$errors->get('kabupaten_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="provinsi_tujuan" :value="__('Provinsi')" />
                                    <x-text-input id="provinsi_tujuan" class="block mt-1 w-full" type="text" name="provinsi_tujuan" :value="old('provinsi_tujuan')" required />
                                    <x-input-error :messages="$errors->get('provinsi_tujuan')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="kode_pos_tujuan" :value="__('Kode Pos')" />
                                    <x-text-input id="kode_pos_tujuan" class="block mt-1 w-full" type="text" name="kode_pos_tujuan" :value="old('kode_pos_tujuan')" required />
                                    <x-input-error :messages="$errors->get('kode_pos_tujuan')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2">
                            <x-input-label for="alasan_pindah" :value="__('Alasan Pindah')" />
                            <select id="alasan_pindah" name="alasan_pindah" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">-- Pilih Alasan --</option>
                                <option value="pekerjaan" {{ old('alasan_pindah')=='Pekerjaan' ? 'selected' : '' }}>Pekerjaan</option>
                                <option value="pendidikan" {{ old('alasan_pindah')=='Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="keamanan" {{ old('alasan_pindah')=='Keamanan' ? 'selected' : '' }}>Keamanan</option>
                                <option value="kesehatan" {{ old('alasan_pindah')=='Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="perumahan" {{ old('alasan_pindah')=='Perumahan' ? 'selected' : '' }}>Perumahan</option>
                                <option value="keluarga" {{ old('alasan_pindah')=='Keluarga' ? 'selected' : '' }}>Keluarga</option>
                                <option value="lainnya" {{ old('alasan_pindah')=='Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            <x-input-error :messages="$errors->get('alasan_pindah')" class="mt-2" />
                        </div>

                        <div class="col-span-2">
                            <x-input-label for="status_pindah_keluarga" :value="__('Status Pindah Keluarga')" />
                            <select id="status_pindah_keluarga" name="status_pindah_keluarga" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="kepala_keluarga" {{ old('status_pindah_keluarga')=='Kepala Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                                <option value="kepala_keluarga_semua" {{ old('status_pindah_keluarga')=='Kepala Keluarga (semua)' ? 'selected' : '' }}>Kepala Keluarga (Semua)</option>
                                <option value="kepala_keluarga_sebagian" {{ old('status_pindah_keluarga')=='Kepala Keluarga (sebagian)' ? 'selected' : '' }}>Kepala Keluarga (Sebagian)</option>
                                <option value="anggota_keluarga" {{ old('status_pindah_keluarga')=='Anggota Keluarga' ? 'selected' : '' }}>Anggota Keluarga</option>
                            </select>
                            <x-input-error :messages="$errors->get('status_pindah_keluarga')" class="mt-2" />
                        </div>

                        <div class="col-span-2">
                            <x-primary-button>
                                Save
                            </x-primary-button>
                        </div>
                    </form>
                </x-card.content>
            </x-card>
        </x-container>
    </div>
</x-app-layout>
