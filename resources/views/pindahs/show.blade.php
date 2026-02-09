<x-app-layout>
    <x-slot name="title">Detail Pengajuan</x-slot>

    <x-container>
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-lg font-bold mb-4">Detail Pengajuan Perpindahan Penduduk</h3>

            <table class="w-full text-sm border border-gray-200">
                <tr class="border-b">
                    <td class="font-semibold p-2 w-1/3">Nomor KK</td>
                    <td class="p-2">{{ $pindah->nomor_kartu_keluarga }}</td>
                </tr>
                <tr class="border-b">
                    <td class="font-semibold p-2">NIK Pemohon</td>
                    <td class="p-2">{{ $pindah->nik_pemohon }}</td>
                </tr>
                <tr class="border-b">
                    <td class="font-semibold p-2">Nama Pemohon</td>
                    <td class="p-2">{{ $pindah->nama_lengkap_pemohon }}</td>
                </tr>

                {{-- ALAMAT ASAL --}}
                <tr class="bg-gray-50">
                    <td colspan="2" class="font-bold p-2">Alamat Asal</td>
                </tr>
                <tr><td class="p-2">Alamat</td><td class="p-2">{{ $pindah->alamat_asal }}</td></tr>
                <tr><td class="p-2">RT / RW</td><td class="p-2">{{ $pindah->rt_asal }} / {{ $pindah->rw_asal }}</td></tr>
                <tr><td class="p-2">Kelurahan</td><td class="p-2">{{ $pindah->kelurahan_asal }}</td></tr>
                <tr><td class="p-2">Kecamatan</td><td class="p-2">{{ $pindah->kecamatan_asal }}</td></tr>
                <tr><td class="p-2">Kab/Kota</td><td class="p-2">{{ $pindah->kabupaten_asal }}</td></tr>
                <tr><td class="p-2">Provinsi</td><td class="p-2">{{ $pindah->provinsi_asal }}</td></tr>
                <tr><td class="p-2">Kode Pos</td><td class="p-2">{{ $pindah->kode_pos_asal }}</td></tr>

                {{-- ALAMAT TUJUAN --}}
                <tr class="bg-gray-50">
                    <td colspan="2" class="font-bold p-2">Alamat Tujuan</td>
                </tr>
                <tr><td class="p-2">Alamat</td><td class="p-2">{{ $pindah->alamat_tujuan }}</td></tr>
                <tr><td class="p-2">RT / RW</td><td class="p-2">{{ $pindah->rt_tujuan }} / {{ $pindah->rw_tujuan }}</td></tr>
                <tr><td class="p-2">Kelurahan</td><td class="p-2">{{ $pindah->kelurahan_tujuan }}</td></tr>
                <tr><td class="p-2">Kecamatan</td><td class="p-2">{{ $pindah->kecamatan_tujuan }}</td></tr>
                <tr><td class="p-2">Kab/Kota</td><td class="p-2">{{ $pindah->kabupaten_tujuan }}</td></tr>
                <tr><td class="p-2">Provinsi</td><td class="p-2">{{ $pindah->provinsi_tujuan }}</td></tr>
                <tr><td class="p-2">Kode Pos</td><td class="p-2">{{ $pindah->kode_pos_tujuan }}</td></tr>

                {{-- DATA LAIN --}}
                <tr class="border-t">
                    <td class="font-semibold p-2">Alasan Pindah</td>
                    <td class="p-2">{{ $pindah->alasan_pindah }}</td>
                </tr>
                <tr>
                    <td class="font-semibold p-2">Jenis Kepindahan</td>
                    <td class="p-2">{{ $pindah->jenis_kepindahan }}</td>
                </tr>
                <tr>
                    <td class="font-semibold p-2">Status Pengajuan</td>
                    <td class="p-2">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold 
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
                    </td>
                </tr>
                @if($pindah->foto)
                <tr>
                    <td class="font-semibold p-2">Foto</td>
                    <td class="p-2">
                        <img src="{{ asset('storage/' . $pindah->foto) }}" alt="Foto Pemohon" class="max-w-xs rounded-lg shadow">
                    </td>
                </tr>
                @endif
                @if($pindah->kk_file)
                <tr>
                    <td class="font-semibold p-2">File Kartu Keluarga (KK)</td>
                    <td class="p-2">
                        <div class="flex items-center gap-3">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ basename($pindah->kk_file) }}</p>
                                <p class="text-xs text-gray-500">File KK</p>
                            </div>
                            <a href="{{ asset('storage/' . $pindah->kk_file) }}" download
                               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Download File KK
                            </a>
                        </div>
                    </td>
                </tr>
                @endif
            </table>

            <h4 class="text-md font-bold mt-6 mb-4">Anggota Keluarga</h4>
            <table class="w-full text-sm border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border border-gray-200 p-2">NIK</th>
                        <th class="border border-gray-200 p-2">Nama Lengkap</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pindah->keluargas as $keluarga)
                        <tr>
                            <td class="border border-gray-200 p-2">{{ $keluarga->nik }}</td>
                            <td class="border border-gray-200 p-2">{{ $keluarga->nama_lengkap }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="border border-gray-200 p-2 text-center">Tidak ada anggota keluarga</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-6 flex space-x-4">
                <a href="{{ route('pindahs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                    ← Kembali
                </a>
                <a href="{{ route('pindahs.print', $pindah->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    🖨️ Cetak Surat Keterangan
                </a>
            </div>
        </div>
    </x-container>
</x-app-layout>
