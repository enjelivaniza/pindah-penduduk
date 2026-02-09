<x-app-layout>
    @slot('title', 'Pindah')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengajuan pindah') }}
        </h2>
    </x-slot>
    
    <x-container>
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(auth()->user()->role === 'admin')
            <div class="mb-4 bg-blue-50 p-4 rounded-lg border border-blue-200">
                <p class="text-sm font-semibold text-gray-700">Mode Admin: Menampilkan <span class="text-2xl font-bold text-blue-600">{{ $pindahs->count() }}</span> pengajuan dari semua user</p>
            </div>
        @endif
        
        <script src="https://cdn.tailwindcss.com"></script>
        <x-table>
            <x-table.thead>
                <tr>
                    <x-table.th>No</x-table.th>
                    <x-table.th>Nomor KK</x-table.th>
                    <x-table.th>Nama Pemohon</x-table.th>
                    <x-table.th>NIK</x-table.th>
                    @if(auth()->user()->role === 'admin')
                        <x-table.th>Jumlah Pindahan</x-table.th>
                    @endif
                    <x-table.th>Alamat Asal</x-table.th>
                    <x-table.th>Alamat Tujuan</x-table.th>
                    <x-table.th>Alasan Pindah</x-table.th>
                    <x-table.th>Status Pindah Keluarga</x-table.th>
                    <x-table.th>Status Pengajuan</x-table.th>
                    <x-table.th>Action</x-table.th>
                </tr>
            </x-table.thead>
            <x-table.tbody>
                @forelse ($pindahs as $index => $pindah)
                    <tr>
                        <x-table.td>{{$index +1}}</x-table.td>
                        <x-table.td>{{$pindah->nomor_kartu_keluarga}}</x-table.td>
                        <x-table.td>{{$pindah->nama_lengkap_pemohon}}</x-table.td>
                        <x-table.td>{{$pindah->nik_pemohon}}</x-table.td>
                        @if(auth()->user()->role === 'admin')
                            <x-table.td>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                    @if(isset($pindah->jumlah_pindahan) && $pindah->jumlah_pindahan > 1) bg-orange-100 text-orange-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ isset($pindah->jumlah_pindahan) ? $pindah->jumlah_pindahan : 1 }}x
                                </span>
                            </x-table.td>
                        @endif
                        <x-table.td>{{$pindah->alamat_asal}}</x-table.td>
                        <x-table.td>{{$pindah->alamat_tujuan}}</x-table.td>
                        <x-table.td>{{$pindah->alasan_pindah}}</x-table.td>
                        <x-table.td>{{$pindah->status_pindah_keluarga}}</x-table.td>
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
                            <div class="flex justify-end space-x-2">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.show', $pindah->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-indigo-500 text-white text-sm font-medium rounded-md hover:bg-indigo-600 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Verifikasi
                                    </a>
                                @endif
                                <a href="{{ route('pindahs.show', $pindah->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-sm font-medium rounded-md hover:bg-blue-600 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    View
                                </a>
                                @if(auth()->user()->role !== 'admin' || $pindah->user_id == auth()->id())
                                    <a href="{{ route('pindahs.edit', $pindah->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-yellow-500 text-white text-sm font-medium rounded-md hover:bg-yellow-600 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('pindahs.destroy', $pindah->id) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-red-500 text-white text-sm font-medium rounded-md hover:bg-red-600 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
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
                        <x-table.td colspan="{{ auth()->user()->role === 'admin' ? '11' : '10' }}" class="text-center py-8">
                        </x-table.td>
                    </tr>
                @endforelse
            </x-table.tbody>
        </x-table>
    </x-container>
</x-app-layout>
