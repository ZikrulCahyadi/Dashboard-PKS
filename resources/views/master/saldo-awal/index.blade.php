<x-app-layout>
<div class="px-6 py-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Master: Saldo Awal dan Peralihan</h1>
            <p class="text-gray-600">Pengelolaan data master Saldo Awal dan Peralihan.</p>
        </div>
        <button class="bg-[#12544F] text-white px-4 py-2 rounded shadow hover:bg-[#0d3b37] text-sm font-semibold flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Data
        </button>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#12544F] text-white">
                    <tr>
                        <th class="py-3 px-4 text-left border-r border-white/20">#</th>
                        <th class="py-3 px-4 text-left border-r border-white/20">Data</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Table row example -->
                    <tr class="bg-white border-b hover:bg-emerald-50">
                        <td class="py-2 px-4 border-r text-center" colspan="3">Modul CUD sedang dikembangkan. Tampilan disiapkan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
