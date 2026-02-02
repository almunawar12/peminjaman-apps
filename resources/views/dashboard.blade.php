<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-blue-600 rounded-3xl p-8 mb-10 shadow-xl relative overflow-hidden">
                <div class="relative z-10 text-white">
                    <h1 class="text-3xl font-extrabold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
                    <p class="text-blue-50 text-lg opacity-90">Anda masuk sebagai <span class="bg-blue-500 px-3 py-1 rounded-full font-semibold border border-blue-400">{{ Auth::user()->level?->nama_level ?? 'User' }}</span>. Berikut adalah ringkasan sistem hari ini.</p>
                </div>
                <!-- Simple Abstract Design Elements -->
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-5 rounded-full"></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 {{ Auth::user()->level?->nama_level === 'Admin' ? 'md:grid-cols-3' : 'md:grid-cols-2' }} gap-6">
                <!-- Total Barang Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-4 bg-blue-100 rounded-xl text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Barang</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalBarang }}</p>
                    </div>
                </div>

                <!-- Peminjaman Aktif Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-4 bg-amber-100 rounded-xl text-amber-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wider">Peminjaman Aktif</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalPeminjamanAktif }}</p>
                    </div>
                </div>

                <!-- Total Peminjam Card (Admin Only) -->
                @if(Auth::user()->level?->nama_level === 'Admin')
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div class="p-4 bg-emerald-100 rounded-xl text-emerald-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Peminjam</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalPeminjam }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Quick Actions section -->
            <div class="mt-12 bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="w-2 h-8 bg-blue-600 rounded-full mr-3"></span>
                    Quick Actions
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('peminjaman.create') }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-blue-600 transition-all text-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        </div>
                        <span class="font-bold text-gray-700 text-sm group-hover:text-white">Pinjam Alat</span>
                    </a>
                    <a href="{{ route('barang.index') }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-slate-700 transition-all text-center">
                        <div class="w-12 h-12 bg-slate-200 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6 text-slate-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <span class="font-bold text-gray-700 text-sm group-hover:text-white">List Barang</span>
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-amber-600 transition-all text-center">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6 text-amber-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                        </div>
                        <span class="font-bold text-gray-700 text-sm group-hover:text-white">Riwayat</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-emerald-600 transition-all text-center">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <span class="font-bold text-gray-700 text-sm group-hover:text-white">Profil Akun</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
