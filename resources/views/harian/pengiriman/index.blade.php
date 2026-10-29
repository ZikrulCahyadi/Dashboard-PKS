<x-app-layout>

    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-slate-900 leading-tight tracking-tight">
                Data Harian <span class="text-green-300">/</span> Pengiriman
            </h2>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ 
        showModal: false, 
        tab: 'manual',
        closeModal() { this.showModal = false; this.tab = 'manual'; }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Kelola Data Pengiriman</h3>
                    <p class="text-sm text-gray-500 mt-1">Lihat, tambah, dan perbarui data operasional pabrik.</p>
                </div>
                <button @click="showModal = true" class="group relative inline-flex items-center justify-center px-6 py-2.5 font-bold text-white transition-all duration-200 bg-gradient-to-r from-green-500 to-green-600 rounded-xl hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-600 shadow-[0_8px_20px_-6px_rgba(22,163,74,0.5)] hover:shadow-[0_12px_25px_-6px_rgba(22,163,74,0.6)] hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2 transition-transform duration-200 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Data Baru
                </button>
            </div>

            
            <!-- Table Card -->
            <div class="bg-white/80 backdrop-blur-xl shadow-xl shadow-slate-200/40 border border-slate-200/60 rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="overflow-x-auto custom-scrollbar pb-4">
                    <table class="w-full text-sm text-left text-slate-700 whitespace-nowrap">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-800 to-gray-700 text-white text-xs uppercase tracking-wider font-bold divide-x divide-gray-600">
                                <th class="px-6 py-4 border-b border-gray-600">Tanggal</th>
                                <th class="px-6 py-4 border-b border-gray-600">No Do</th>
                                <th class="px-6 py-4 border-b border-gray-600">Produk</th>
                                <th class="px-6 py-4 border-b border-gray-600">No Kontrak</th>
                                <th class="px-6 py-4 border-b border-gray-600">Sertifikasi</th>
                                <th class="px-6 py-4 border-b border-gray-600">No Polisi</th>
                                <th class="px-6 py-4 border-b border-gray-600">Jumlah Kg</th>
                                <th class="px-6 py-4 border-b border-gray-600">Tangki</th>
                                <th class="px-6 py-4 border-b border-gray-600">Mutu Alb</th>
                                <th class="px-6 py-4 border-b border-gray-600">Mutu Kadar Air</th>
                                <th class="px-6 py-4 border-b border-gray-600">Mutu Kadar Kotoran</th>
                                <th class="px-6 py-4 border-b border-gray-600">Mutu Broken</th>
                                <th class="px-6 py-4 border-b border-gray-600">Mutu Mi</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($data as $item)
                            <tr class="hover:bg-green-50 transition-colors group divide-x divide-gray-200 even:bg-gray-50">
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->no_do }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->produk }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->no_kontrak }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->sertifikasi }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->no_polisi }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ number_format($item->jumlah_kg, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->tangki->nomor_tangki ?? $item->tangki_id }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->mutu_alb }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->mutu_kadar_air }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->mutu_kadar_kotoran }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->mutu_broken }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium border-b border-gray-200">{{ $item->mutu_mi }}</td>
                                <td class="px-6 py-4 text-right border-b border-gray-200">
                                    <div class="flex justify-end gap-2 opacity-100 transition-opacity">
                                        <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <form action="{{ route('pengiriman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="100%" class="px-6 py-12 text-center text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    Belum ada data tersedia.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($data->hasPages())
                <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $data->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Pop-up Modal -->
        <div x-show="showModal" 
             class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden p-4" 
             style="display: none;">
            
            <!-- Backdrop -->
            <div x-show="showModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeModal"
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

            <!-- Modal Panel -->
            <div x-show="showModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl mx-auto flex flex-col max-h-[90vh]">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900">Tambah Data Pengiriman</h3>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 p-2 rounded-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Tabs Navigation -->
                <div class="flex px-6 pt-4 space-x-1 border-b border-gray-100">
                    <button @click="tab = 'manual'" :class="tab === 'manual' ? 'border-green-500 text-green-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="px-6 py-2.5 font-bold text-sm border-b-2 transition-colors">Input Manual</button>
                    <button @click="tab = 'import'" :class="tab === 'import' ? 'border-blue-500 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="px-6 py-2.5 font-bold text-sm border-b-2 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Import Excel
                    </button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="p-6 overflow-y-auto flex-1">
                    
                    <!-- Tab: Manual -->
                    <div x-show="tab === 'manual'">
                        <form action="{{ route('pengiriman.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Tanggal</label>
                                <input type="date" name="tanggal" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">No Do</label>
                                <input type="text" name="no_do" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Produk</label>
                                <input type="text" name="produk" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">No Kontrak</label>
                                <input type="text" name="no_kontrak" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Sertifikasi</label>
                                <input type="text" name="sertifikasi" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">No Polisi</label>
                                <input type="text" name="no_polisi" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Jumlah Kg</label>
                                <input type="text" name="jumlah_kg" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Tangki Id</label>
                                <input type="text" name="tangki_id" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Mutu Alb</label>
                                <input type="text" name="mutu_alb" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Mutu Kadar Air</label>
                                <input type="text" name="mutu_kadar_air" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Mutu Kadar Kotoran</label>
                                <input type="text" name="mutu_kadar_kotoran" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Mutu Broken</label>
                                <input type="text" name="mutu_broken" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">Mutu Mi</label>
                                <input type="text" name="mutu_mi" required class="block w-full rounded-xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-green-500 focus:ring-green-500 focus:bg-white transition-colors text-sm">
                            </div>
                            <div class="col-span-full pt-4 border-t border-gray-100 mt-2 flex justify-end">
                                <button type="submit" class="px-8 py-3 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 shadow-[0_4px_12px_-2px_rgba(22,163,74,0.4)] transition-all">Simpan Data</button>
                            </div>
                        </form>
                    </div>

                    <!-- Tab: Import Excel -->
                    <div x-show="tab === 'import'" style="display: none;" class="py-4 flex flex-col items-center justify-center text-center">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Upload Template Excel</h4>
                        <p class="text-sm text-gray-500 mb-6 max-w-sm">Untuk mempercepat pengisian, Anda dapat mengunduh template Excel dan mengunggahnya kembali ke sini.</p>
                        
                        <div class="flex gap-4 w-full max-w-md">
                            <button type="button" class="flex-1 px-4 py-3 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh Template
                            </button>
                            <label class="flex-1 px-4 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md cursor-pointer transition-all flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Pilih File
                                <input type="file" class="hidden" accept=".xlsx,.xls">
                            </label>
                        </div>
                        
                        <div class="mt-8 p-4 bg-yellow-50 rounded-xl border border-yellow-100 text-left w-full max-w-md">
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-yellow-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-xs text-yellow-700">Fitur parsing Excel backend sedang dalam tahap integrasi akhir. Silakan gunakan format template yang disediakan jika sudah tersedia.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
