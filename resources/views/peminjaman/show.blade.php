<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Peminjaman') }} #{{ $peminjaman->id }}
            </h2>
            <a href="{{ route('peminjaman.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-b pb-8">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 uppercase tracking-wider">Informasi Peminjam</h3>
                            <div class="space-y-2">
                                <p><span class="font-medium text-gray-500">Nama:</span> {{ $peminjaman->peminjam->nama_peminjam }}</p>
                                <p><span class="font-medium text-gray-500">Kode:</span> {{ $peminjaman->peminjam->kode_peminjam }}</p>
                                <p><span class="font-medium text-gray-500">Alamat:</span> {{ $peminjaman->peminjam->alamat }}</p>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 uppercase tracking-wider">Status Transaksi</h3>
                            <div class="space-y-2">
                                <p><span class="font-medium text-gray-500">Tanggal Pinjam:</span> {{ $peminjaman->tanggal_pinjam }}</p>
                                <p><span class="font-medium text-gray-500">Tanggal Kembali:</span> {{ $peminjaman->tanggal_kembali ?? '-' }}</p>
                                <p>
                                    <span class="font-medium text-gray-500">Status:</span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $peminjaman->status_peminjaman == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($peminjaman->status_peminjaman) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mb-4 uppercase tracking-wider">Daftar Barang</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Barang</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($peminjaman->detailPeminjamans as $detail)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $detail->barang->nama }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $detail->barang->kode_barang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center font-bold">{{ $detail->jumlah }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($peminjaman->status_peminjaman == 'dipinjam')
                        <div class="mt-8 pt-8 border-t flex justify-end">
                            <form id="return-form-show" action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="button" class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-bold text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="confirmAction('Konfirmasi Pengembalian', 'Apakah semua barang ingin dikembalikan?', 'question', 'return-form-show')">
                                    Kembalikan Semua Barang
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
