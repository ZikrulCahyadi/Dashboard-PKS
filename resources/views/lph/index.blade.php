<x-app-layout>
<div class="px-6 py-6" x-data="{ date: '{{ $tanggal ?? '' }}' }">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">LAPORAN HARIAN PABRIK</h1>
            <p class="text-gray-600">PKS Limpah Sejahtera - Tanggal: {{ $tanggal ?? '-' }}</p>
        </div>
        <div>
            <form method="GET" class="flex space-x-2">
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="rounded border-gray-300">
                <button type="submit" class="bg-[#12544F] text-white px-4 py-2 rounded">Tampilkan</button>
            </form>
        </div>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            {{ $error }}
        </div>
    @else
        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow border-t-4 border-[#12544F]">
                <div class="text-sm text-gray-500">TBS Diolah Hari Ini</div>
                <div class="text-xl font-bold">{{ number_format($proses['tbs_diolah'] ?? 0, 0, ',', '.') }} Kg</div>
            </div>
            <div class="bg-white p-4 rounded shadow border-t-4 border-[#12544F]">
                <div class="text-sm text-gray-500">Jam Olah</div>
                <div class="text-xl font-bold">{{ number_format($proses['jam_olah'] ?? 0, 2, ',', '.') }} Jam</div>
            </div>
            <div class="bg-white p-4 rounded shadow border-t-4 border-[#12544F]">
                <div class="text-sm text-gray-500">Kapasitas Olah</div>
                <div class="text-xl font-bold">{{ number_format($proses['kapasitas_olah'] ?? 0, 2, ',', '.') }} Ton/Jam</div>
            </div>
            <div class="bg-white p-4 rounded shadow border-t-4 border-[#12544F]">
                <div class="text-sm text-gray-500">Produksi CPO</div>
                <div class="text-xl font-bold">{{ number_format($stok['produksi_cpo'] ?? 0, 0, ',', '.') }} Kg</div>
            </div>
        </div>

        <!-- Tabel LPH -->
        <div class="bg-white rounded-lg shadow overflow-hidden p-6 text-center text-gray-500">
            Tabel laporan harian (Bagian I s.d. VII) akan di-render di sini menggunakan data dari controller.
        </div>
    @endif
</div>
</x-app-layout>
