<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Form Saldo-awal</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($item->id) ? route('saldo-awal.update', $item) : route('saldo-awal.store') }}" method="POST">
                    @csrf
                    @if(isset($item->id)) @method('PUT') @endif
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal peralihan</label>
                        <input type="text" name="tanggal_peralihan" value="{{ old('tanggal_peralihan', $item->tanggal_peralihan ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Total tbs kg</label>
                        <input type="text" name="total_tbs_kg" value="{{ old('total_tbs_kg', $item->total_tbs_kg ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Total cpo kg</label>
                        <input type="text" name="total_cpo_kg" value="{{ old('total_cpo_kg', $item->total_cpo_kg ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Total pk kg</label>
                        <input type="text" name="total_pk_kg" value="{{ old('total_pk_kg', $item->total_pk_kg ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="flex items-center justify-between">
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
