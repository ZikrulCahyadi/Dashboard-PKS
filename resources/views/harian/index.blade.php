<x-app-layout>
<div class="px-6 py-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $config['judul'] }}</h1>
            <p class="text-gray-600">Input data operasional harian.</p>
        </div>
        <div class="flex space-x-2">
            <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded shadow text-sm font-semibold border">Impor Data</button>
            <button class="bg-[#12544F] text-white px-4 py-2 rounded shadow hover:bg-[#0d3b37] text-sm font-semibold">Simpan Data</button>
        </div>
    </div>

    <!-- UI Components Placeholder -->
    <div class="bg-white rounded-lg shadow overflow-hidden p-6 text-center text-gray-500">
        Grid isian untuk {{ $config['judul'] }} akan dirender di sini berdasarkan konfigurasi.
    </div>
</div>
</x-app-layout>
