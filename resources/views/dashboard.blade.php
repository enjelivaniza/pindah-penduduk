<x-app-layout>
    @slot('title', 'Dashboard')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <x-container>
            @if(auth()->user()->role === 'admin' && isset($stats))
                <!-- Admin Dashboard -->
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Dashboard Admin</h3>
                    <p class="text-gray-600">Ringkasan statistik pengajuan perpindahan penduduk</p>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Pengajuan -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Total Pengajuan</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_pengajuan'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengajuan Diajukan -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Diajukan</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pengajuan_diajukan'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengajuan Diterima -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Diterima</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pengajuan_diterima'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengajuan Ditolak -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-red-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Ditolak</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pengajuan_ditolak'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Pengajuan Verifikasi -->
                  

                    <!-- Pengajuan Hari Ini -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="margin-top: 20px;">
                        <div class="p-6">
                            <p class="text-sm font-medium text-gray-500 mb-2">Pengajuan Hari Ini</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $stats['pengajuan_hari_ini'] }}</p>
                        </div>
                    </div>

                    <!-- Total Users -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <p class="text-sm font-medium text-gray-500 mb-2">Total Pengguna</p>
                            <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_users'] }}</p>
                        </div>
                    </div>
                </div>

              
            @else
                <!-- User Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-xl font-semibold mb-4">Selamat Datang!</h3>
                        <p class="mb-4">Anda dapat mengajukan perpindahan penduduk melalui menu Pengajuan Pindah.</p>
                        <a href="{{ route('pindahs.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Buat Pengajuan Baru
                        </a>
                    </div>
                </div>
            @endif
        </x-container>
    </div>
</x-app-layout>
