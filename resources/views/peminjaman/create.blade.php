<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Form Peminjaman Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('peminjaman.store') }}" method="POST" x-data="{ items: [{ barang_id: '', jumlah: 1 }] }">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <x-input-label for="peminjam_id" :value="__('Peminjam')" />
                                <select id="peminjam_id" name="peminjam_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">Pilih Peminjam</option>
                                    @foreach($peminjams as $peminjam)
                                        <option value="{{ $peminjam->id }}">{{ $peminjam->nama_peminjam }} ({{ $peminjam->kode_peminjam }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="tanggal_pinjam" :value="__('Tanggal Pinjam')" />
                                <x-text-input id="tanggal_pinjam" class="block mt-1 w-full" type="date" name="tanggal_pinjam" :value="date('Y-m-d')" required />
                            </div>
                        </div>

                        <div class="mb-4 flex justify-between items-center">
                            <h3 class="text-lg font-medium text-gray-800">Daftar Barang yang Dipinjam</h3>
                            <button type="button" @click="items.push({ barang_id: '', jumlah: 1 })" class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                + Tambah Barang
                            </button>
                        </div>

                        <div class="overflow-x-auto bg-gray-50 p-4 rounded-lg mb-6">
                            <table class="min-w-full">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm text-gray-600">Nama Barang</th>
                                        <th class="px-4 py-2 text-left text-sm text-gray-600">Jumlah</th>
                                        <th class="px-4 py-2 text-right text-sm text-gray-600 w-20">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="border-t border-gray-200">
                                            <td class="px-4 py-2">
                                                <select :name="'barangs['+index+'][barang_id]'" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                    <option value="">Pilih Barang</option>
                                                    @foreach($barangs as $barang)
                                                        <option value="{{ $barang->id }}">{{ $barang->nama }} (Stok: {{ $barang->jumlah }})</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-2">
                                                <input type="number" :name="'barangs['+index+'][jumlah]'" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" min="1" required x-model="item.jumlah">
                                            </td>
                                            <td class="px-4 py-2 text-right">
                                                <button type="button" @click="if(items.length > 1) items.splice(index, 1)" class="text-red-600 hover:text-red-900">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('peminjaman.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">Batal</a>
                            <x-primary-button>
                                {{ __('Simpan Peminjaman') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
