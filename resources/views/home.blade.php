<x-app-layout>
    @slot('title', 'Home')

    <x-slot name="header">
        <h2 class="font-semibold text-[50px] text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Text -->
            <div class="text-center mb-8">
                <h1 class="text-[50px] font-bold text-gray-900 mb-4">
                    Selamat Datang
                </h1>
                <p class="text-[50px] text-gray-700 font-semibold">
                    Website Pengajuan Perpindahan Penduduk
                </p>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6 md:p-10">
                    <!-- Image Section -->
                    <div class="flex justify-center mb-6">
                        <img 
                            src="{{ asset('build/assets/images/home.jpg.webp') }}" 
                            alt="Dinas Kependudukan dan Pencatatan Sipil"
                            class="w-full max-w-5xl h-auto rounded-lg shadow-lg object-contain"
                            onerror="this.src='https://via.placeholder.com/1200x600?text=Sistem+Perpindahan+Penduduk'"
                        >
                    </div>

                    <!-- Description -->
                    <div class="text-center">
                        <p class="text-gray-700 text-[50px] leading-relaxed max-w-4xl mx-auto">
                            Sistem pengajuan perpindahan penduduk yang memudahkan proses administrasi
                            secara cepat, rapi, dan terintegrasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
