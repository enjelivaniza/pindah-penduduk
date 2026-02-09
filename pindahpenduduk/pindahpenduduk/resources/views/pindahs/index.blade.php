<x-app-layout>
    @slot('title', 'Pindah')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengajuan pindah') }}
        </h2>
    </x-slot>
    
    <x-container>
        <script src="https://cdn.tailwindcss.com"></script>
        <x-table>
            <x-table.thead>
                <tr>
                    <x-table.th>No</x-table.th>
                    <x-table.th>Nomor KK</x-table.th>
                    <x-table.th>Nama Pemohon</x-table.th>
                    <x-table.th>NIK</x-table.th>
                    <x-table.th>Alamat Asal</x-table.th>
                    <x-table.th>Alamat Tujuan</x-table.th>
                    <x-table.th>Alasan Pindah</x-table.th>
                    <x-table.th>Status Pindah Keluarga</x-table.th>
                    <x-table.th>Status Pengajuan</x-table.th>
                    <x-table.th>Action</x-table.th>
                </tr>
            </x-table.thead>
            <x-table.tbody>
                @foreach ($pindahs as $index => $pindah)
                    <tr>
                        <x-table.td>{{$index +1}}</x-table.td>
                        <x-table.td>{{$pindah->nomor_kartu_keluarga}}</x-table.td>
                        <x-table.td>{{$pindah->nama_lengkap_pemohon}}</x-table.td>
                        <x-table.td>{{$pindah->nik_pemohon}}</x-table.td>
                        <x-table.td>{{$pindah->alamat_asal}}</x-table.td>
                        <x-table.td>{{$pindah->alamat_tujuan}}</x-table.td>
                        <x-table.td>{{$pindah->alasan_pindah}}</x-table.td>
                        <x-table.td>{{$pindah->status_pindah_keluarga}}</x-table.td>
                        <x-table.td>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                @if($loop->iteration % 3 == 1) bg-blue-100 text-blue-800
                                @elseif($loop->iteration % 3 == 2) bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800 @endif">
                                @if($loop->iteration % 3 == 1) Diajukan
                                @elseif($loop->iteration % 3 == 2) Verifikasi
                                @else Diterima
                                @endif
                            </span>
                        </x-table.td>
                        <x-table.td>
                            <div class="flex justify-end space-x-4">
                                <a href="" class="hover:underline">View</a>
                                <a href="" class="hover:underline">Edit</a>
                            </div>
                        </x-table.td>
                    </tr>
                @endforeach
            </x-table.tbody>
        </x-table>
    </x-container>
</x-app-layout>
