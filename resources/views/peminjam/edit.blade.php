<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Peminjam') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('peminjam.update', $peminjam) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <x-input-label for="kode_peminjam" :value="__('Kode Peminjam')" />
                                <x-text-input id="kode_peminjam" class="block mt-1 w-full" type="text" name="kode_peminjam" :value="old('kode_peminjam', $peminjam->kode_peminjam)" required />
                                <x-input-error :messages="$errors->get('kode_peminjam')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nama_peminjam" :value="__('Nama Peminjam')" />
                                <x-text-input id="nama_peminjam" class="block mt-1 w-full" type="text" name="nama_peminjam" :value="old('nama_peminjam', $peminjam->nama_peminjam)" required />
                                <x-input-error :messages="$errors->get('nama_peminjam')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="alamat" :value="__('Alamat')" />
                                <textarea id="alamat" name="alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('alamat', $peminjam->alamat) }}</textarea>
                                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('peminjam.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">Batal</a>
                            <x-primary-button>
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
