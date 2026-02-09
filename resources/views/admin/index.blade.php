<x-app-layout>
    @slot('title', 'Admin - Verifikasi Pengajuan')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verifikasi Pengajuan Pindah') }}
        </h2>
    </x-slot>
    
    <x-container>
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mb-4 flex items-center justify-between bg-blue-50 p-4 rounded-lg border border-blue-200">
            <div>
                <p class="text-sm font-semibold text-gray-700">Total Pengajuan: <span class="text-2xl font-bold text-blue-600">{{ $pindahs->count() }}</span> pengajuan</p>
                <p class="text-xs text-gray-500 mt-1">Halaman ini menampilkan SEMUA pengajuan dari semua user</p>
            </div>
            <div>
                <a href="{{ route('admin.index') }}" class="text-sm text-blue-600 hover:underline font-medium">🔄 Refresh</a>
            </div>
        </div>
        
        <script src="https://cdn.tailwindcss.com"></script>
        <x-table>
            <x-table.thead>
                <tr>
                    <x-table.th>No</x-table.th>
                    <x-table.th>Nomor KK</x-table.th>
                    <x-table.th>Nama Pemohon</x-table.th>
                    <x-table.th>NIK</x-table.th>
                    <x-table.th>Jumlah Pindahan</x-table.th>
                    <x-table.th>Alamat Asal</x-table.th>
                    <x-table.th>Alamat Tujuan</x-table.th>
                    <x-table.th>Status Pengajuan</x-table.th>
                    <x-table.th>Diverifikasi Oleh</x-table.th>
                    <x-table.th>Action</x-table.th>
                </tr>
            </x-table.thead>
            <x-table.tbody>
                @forelse ($pindahs as $index => $pindah)
                    <tr>
                        <x-table.td>{{ $index + 1 }}</x-table.td>
                        <x-table.td>{{ $pindah->nomor_kartu_keluarga }}</x-table.td>
                        <x-table.td>{{ $pindah->nama_lengkap_pemohon }}</x-table.td>
                        <x-table.td>{{ $pindah->nik_pemohon }}</x-table.td>
                        <x-table.td>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                @if($pindah->jumlah_pindahan > 1) bg-orange-100 text-orange-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $pindah->jumlah_pindahan }}x
                            </span>
                        </x-table.td>
                        <x-table.td>{{ $pindah->alamat_asal }}</x-table.td>
                        <x-table.td>{{ $pindah->alamat_tujuan }}</x-table.td>
                        <x-table.td>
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
                        </x-table.td>
                        <x-table.td>
                            @if($pindah->verifiedBy && $pindah->verifiedBy->name)
                                <div class="text-sm">
                                    <div class="font-medium">{{ $pindah->verifiedBy->name }}</div>
                                    <div class="text-gray-500">{{ $pindah->verified_at ? $pindah->verified_at->format('d/m/Y H:i') : '-' }}</div>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </x-table.td>
                        <x-table.td>
                            <div class="flex justify-end space-x-2">
                                <a href="{{ route('admin.show', $pindah->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-sm font-medium rounded-md hover:bg-blue-600 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Verifikasi
                                </a>
                                <a href="{{ route('pindahs.print', $pindah->id) }}" target="_blank"
                                   class="inline-flex items-center px-3 py-1.5 bg-green-500 text-white text-sm font-medium rounded-md hover:bg-green-600 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    Print
                                </a>
                            </div>
                        </x-table.td>
                    </tr>
                @empty
                    <tr>
                        <x-table.td colspan="10" class="text-center py-8 text-gray-500">
                            Tidak ada pengajuan yang ditemukan.
                        </x-table.td>
                    </tr>
                @endforelse
            </x-table.tbody>
        </x-table>
    </x-container>
</x-app-layout>

