<x-app-layout>
    <x-slot name="title">Verifikasi Pengajuan</x-slot>

    <x-container>
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-green-400 bg-green-50 px-4 py-3 text-green-800" role="alert">
                <div class="flex items-center">
                    <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Verifikasi Pengajuan</h2>
                <p class="mt-1 text-sm text-gray-600">Detail pengajuan perpindahan penduduk</p>
            </div>
            <a href="{{ route('admin.index') }}" 
               class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Kolom Kiri: Detail Pengajuan -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Pemohon -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Informasi Pemohon</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">Nomor KK</label>
                                <p class="text-base font-medium text-gray-900">{{ $pindah->nomor_kartu_keluarga }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">NIK Pemohon</label>
                                <p class="text-base font-medium text-gray-900">{{ $pindah->nik_pemohon }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">Nama Pemohon</label>
                                <p class="text-base font-medium text-gray-900">{{ $pindah->nama_lengkap_pemohon }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">Status Pengajuan</label>
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold
                                    @if($pindah->status == 'diajukan') bg-blue-100 text-blue-800
                                    @elseif($pindah->status == 'verifikasi') bg-yellow-100 text-yellow-800
                                    @elseif($pindah->status == 'ditolak') bg-red-100 text-red-800
                                    @else bg-green-100 text-green-800 @endif">
                                    @if($pindah->status == 'diajukan') Diajukan
                                    @elseif($pindah->status == 'verifikasi') Verifikasi
                                    @elseif($pindah->status == 'ditolak') Ditolak
                                    @else Diterima
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat Asal -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Alamat Asal</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-3 text-sm md:grid-cols-2">
                            <div><span class="font-medium text-gray-700">Alamat:</span> <span class="text-gray-900">{{ $pindah->alamat_asal }}</span></div>
                            <div><span class="font-medium text-gray-700">RT/RW:</span> <span class="text-gray-900">{{ $pindah->rt_asal }} / {{ $pindah->rw_asal }}</span></div>
                            <div><span class="font-medium text-gray-700">Kelurahan:</span> <span class="text-gray-900">{{ $pindah->kelurahan_asal }}</span></div>
                            <div><span class="font-medium text-gray-700">Kecamatan:</span> <span class="text-gray-900">{{ $pindah->kecamatan_asal }}</span></div>
                            <div><span class="font-medium text-gray-700">Kab/Kota:</span> <span class="text-gray-900">{{ $pindah->kabupaten_asal }}</span></div>
                            <div><span class="font-medium text-gray-700">Provinsi:</span> <span class="text-gray-900">{{ $pindah->provinsi_asal }}</span></div>
                            <div class="md:col-span-2"><span class="font-medium text-gray-700">Kode Pos:</span> <span class="text-gray-900">{{ $pindah->kode_pos_asal }}</span></div>
                        </div>
                    </div>
                </div>

                <!-- Alamat Tujuan -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Alamat Tujuan</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-3 text-sm md:grid-cols-2">
                            <div><span class="font-medium text-gray-700">Alamat:</span> <span class="text-gray-900">{{ $pindah->alamat_tujuan }}</span></div>
                            <div><span class="font-medium text-gray-700">RT/RW:</span> <span class="text-gray-900">{{ $pindah->rt_tujuan }} / {{ $pindah->rw_tujuan }}</span></div>
                            <div><span class="font-medium text-gray-700">Kelurahan:</span> <span class="text-gray-900">{{ $pindah->kelurahan_tujuan }}</span></div>
                            <div><span class="font-medium text-gray-700">Kecamatan:</span> <span class="text-gray-900">{{ $pindah->kecamatan_tujuan }}</span></div>
                            <div><span class="font-medium text-gray-700">Kab/Kota:</span> <span class="text-gray-900">{{ $pindah->kabupaten_tujuan }}</span></div>
                            <div><span class="font-medium text-gray-700">Provinsi:</span> <span class="text-gray-900">{{ $pindah->provinsi_tujuan }}</span></div>
                            <div class="md:col-span-2"><span class="font-medium text-gray-700">Kode Pos:</span> <span class="text-gray-900">{{ $pindah->kode_pos_tujuan }}</span></div>
                        </div>
                    </div>
                </div>

                <!-- Data Lainnya -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Data Lainnya</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">Alasan Pindah</label>
                                <p class="text-base font-medium text-gray-900">{{ ucfirst($pindah->alasan_pindah) }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase text-gray-500">Status Pindah Keluarga</label>
                                <p class="text-base font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $pindah->status_pindah_keluarga)) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Anggota Keluarga -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Anggota Keluarga</h3>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold text-gray-700">NIK</th>
                                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold text-gray-700">Nama Lengkap</th>
                                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold text-gray-700">Hubungan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse ($pindah->keluargas as $keluarga)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-gray-900">{{ $keluarga->nik }}</td>
                                            <td class="px-4 py-3 text-gray-900">{{ $keluarga->nama_lengkap }}</td>
                                            <td class="px-4 py-3 text-gray-900">{{ $keluarga->hubungan ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">Tidak ada anggota keluarga</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: File & Dokumen -->
            <div class="space-y-6">
                <!-- File Upload -->
                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Dokumen & File</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <!-- Foto Pemohon -->
                        @if($pindah->foto)
                            <div>
                                <label class="mb-2 block text-xs font-medium uppercase text-gray-500">Foto Pemohon</label>
                                <img src="{{ asset('storage/' . $pindah->foto) }}" alt="Foto Pemohon" class="w-full rounded-lg border border-gray-200 shadow-sm">
                            </div>
                        @endif

                        <!-- File KK -->
                        @if($pindah->kk_file)
                            <div>
                                <label class="mb-3 block text-sm font-semibold text-gray-700">File Kartu Keluarga (KK)</label>
                                <a href="{{ route('admin.download-kk', $pindah->id) }}"
                                   style="background-color: #16a34a !important; border-color: #15803d !important; color: #ffffff !important;"
                                   class="inline-flex w-full items-center justify-center rounded-lg border-2 px-6 py-4 text-lg font-bold shadow-lg hover:opacity-90 hover:shadow-xl transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-green-300 focus:ring-offset-2">
                                    <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ffffff !important;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    <span style="color: #ffffff !important;">DOWNLOAD FILE KK</span>
                                </a>
                            </div>
                        @else
                            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-3">
                                <p class="text-sm text-yellow-800">File KK belum diupload</p>
                            </div>
                        @endif

                        <!-- Dokumen Pendukung -->
                        @php
                            $dokumenPendukung = $pindah->dokumen_pendukung ? json_decode($pindah->dokumen_pendukung, true) : [];
                        @endphp
                        
                        @if(count($dokumenPendukung) > 0)
                            <div>
                                <label class="mb-2 block text-xs font-medium uppercase text-gray-500">Dokumen Pendukung</label>
                                <div class="space-y-2">
                                    @foreach($dokumenPendukung as $index => $dokumen)
                                        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-2">
                                            <div class="flex-1 min-w-0">
                                                <p class="truncate text-xs font-medium text-gray-900">{{ basename($dokumen) }}</p>
                                            </div>
                                            <div class="ml-2 flex gap-1">
                                                <a href="{{ asset('storage/' . $dokumen) }}" target="_blank" 
                                                   class="rounded bg-blue-500 p-1.5 text-white hover:bg-blue-600">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                </a>
                                                <a href="{{ asset('storage/' . $dokumen) }}" download
                                                   class="rounded bg-green-500 p-1.5 text-white hover:bg-green-600">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Catatan Verifikasi Sebelumnya -->
                @if($pindah->catatan_verifikasi)
                    <div class="overflow-hidden rounded-lg border border-yellow-200 bg-yellow-50">
                        <div class="border-b border-yellow-200 bg-yellow-100 px-6 py-3">
                            <h4 class="text-sm font-semibold text-yellow-900">Catatan Verifikasi Sebelumnya</h4>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-yellow-800">{{ $pindah->catatan_verifikasi }}</p>
                            @if($pindah->verifiedBy)
                                <p class="mt-2 text-xs text-yellow-700">
                                    Diverifikasi oleh: <span class="font-medium">{{ $pindah->verifiedBy->name }}</span><br>
                                    Pada: {{ $pindah->verified_at ? $pindah->verified_at->format('d/m/Y H:i') : '-' }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Form Verifikasi - Sticky di bawah dengan border yang jelas -->
        <div class="mt-8 overflow-hidden rounded-lg border-2 border-indigo-300 bg-gradient-to-br from-indigo-50 to-blue-50 shadow-xl">
            <div class="border-b-2 border-indigo-200 bg-indigo-100 px-6 py-4">
                <h3 class="text-xl font-bold text-indigo-900">Form Verifikasi Pengajuan</h3>
                <p class="mt-1 text-sm text-indigo-700">Ubah status dan tambahkan catatan verifikasi</p>
            </div>

            <form action="{{ route('admin.verify', $pindah->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                            Status Verifikasi <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="status"
                            id="status"
                            class="block w-full rounded-lg border-2 border-gray-300 bg-white px-4 py-3 text-base shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                            <option value="diajukan" {{ old('status', $pindah->status) == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                            <option value="verifikasi" {{ old('status', $pindah->status) == 'verifikasi' ? 'selected' : '' }}>Verifikasi (Lanjut Verifikasi)</option>
                            <option value="diterima" {{ old('status', $pindah->status) == 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ old('status', $pindah->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan_verifikasi" class="mb-2 block text-sm font-semibold text-gray-700">
                            Catatan Verifikasi
                        </label>
                        <textarea
                            name="catatan_verifikasi"
                            id="catatan_verifikasi"
                            rows="4"
                            class="block w-full rounded-lg border-2 border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Masukkan catatan verifikasi (opsional)">{{ old('catatan_verifikasi', $pindah->catatan_verifikasi) }}</textarea>
                        @error('catatan_verifikasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dokumen_pendukung" class="mb-2 block text-sm font-semibold text-gray-700">
                            Upload Dokumen Pendukung (Opsional)
                        </label>
                        <input 
                            type="file" 
                            name="dokumen_pendukung[]" 
                            id="dokumen_pendukung" 
                            multiple
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="block w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-gray-500">
                            Format: PDF, DOC, DOCX, JPG, PNG (Maks 5MB per file)
                        </p>
                        @error('dokumen_pendukung.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Button Area -->
                <div class="mt-8 border-t-2 border-indigo-200 pt-6">
                    <div class="flex flex-col-reverse gap-4 sm:flex-row sm:justify-end sm:items-center">
                        <a
                            href="{{ route('pindahs.print', $pindah->id) }}"
                            target="_blank"
                            class="inline-flex w-full items-center justify-center rounded-lg px-6 py-3 text-base font-semibold text-white shadow-md transition focus:outline-none focus:ring-2 focus:ring-offset-2 sm:w-auto"
                            style="background:#16a34a !important; border:1px solid #15803d !important; color:#ffffff !important;">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Print Surat
                        </a>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-lg px-8 py-3 text-base font-bold text-white shadow-md transition focus:outline-none focus:ring-2 focus:ring-offset-2 sm:w-auto"
                            style="background:#2563eb !important; border:1px solid #1d4ed8 !important; color:#ffffff !important;">
                            <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            SIMPAN VERIFIKASI
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </x-container>
</x-app-layout>
