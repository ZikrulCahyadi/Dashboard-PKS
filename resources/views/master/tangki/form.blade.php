<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Form Tangki</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($item->id) ? route('tangki.update', $item) : route('tangki.store') }}" method="POST">
                    @csrf
                    @if(isset($item->id)) @method('PUT') @endif
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kode</label>
                        <input type="text" name="kode" value="{{ old('kode', $item->kode ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jenis produk</label>
                        <input type="text" name="jenis_produk" value="{{ old('jenis_produk', $item->jenis_produk ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="flex items-center justify-between">
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
