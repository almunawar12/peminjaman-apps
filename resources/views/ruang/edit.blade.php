<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Ruang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('ruang.update', $ruang) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <x-input-label for="kode_ruang" :value="__('Kode Ruang')" />
                                <x-text-input id="kode_ruang" class="block mt-1 w-full" type="text" name="kode_ruang" :value="old('kode_ruang', $ruang->kode_ruang)" required />
                                <x-input-error :messages="$errors->get('kode_ruang')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nama_ruang" :value="__('Nama Ruang')" />
                                <x-text-input id="nama_ruang" class="block mt-1 w-full" type="text" name="nama_ruang" :value="old('nama_ruang', $ruang->nama_ruang)" required />
                                <x-input-error :messages="$errors->get('nama_ruang')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="keterangan" :value="__('Keterangan')" />
                                <textarea id="keterangan" name="keterangan" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('keterangan', $ruang->keterangan) }}</textarea>
                                <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('ruang.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">Batal</a>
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
