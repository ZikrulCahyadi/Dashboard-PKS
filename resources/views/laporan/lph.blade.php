<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Laporan Harian Pabrik (LPH)</h2>
                <p class="text-xs text-slate-500 mt-0.5">PKS Limpah Sejahtera — Data Bulan Berjalan</p>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel
            </button>
        </div>
    </x-slot>

    <div class="p-6" x-data="{ tab: 'tbs' }">

        <!-- ── TAB BAR ── -->
        <div class="flex gap-1 bg-white rounded-xl border border-slate-200 p-1 mb-6 w-fit shadow-sm">
            <button @click="tab='tbs'" :class="tab==='tbs' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50'"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-150 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                I. Pengolahan TBS
            </button>
            <button @click="tab='produksi'" :class="tab==='produksi' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50'"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-150 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                II. Produksi
            </button>
            <button @click="tab='pengiriman'" :class="tab==='pengiriman' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50'"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-150 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16l2.879-2.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                III. Pengiriman
            </button>
            <button @click="tab='utilisasi'" :class="tab==='utilisasi' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50'"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-150 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                IV. Utilisasi Pabrik
            </button>
        </div>

        <!-- ── TAB: I. PENGOLAHAN TBS ── -->
        <div x-show="tab==='tbs'" x-transition.opacity>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">1.1 Stock Awal TBS</p>
                    <p class="text-3xl font-black text-slate-900">— <span class="text-lg font-semibold text-slate-400">KG</span></p>
                    <p class="text-xs text-slate-400 mt-2">Saldo awal hari ini</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">1.2 TBS Diterima</p>
                    <p class="text-3xl font-black text-slate-900">— <span class="text-lg font-semibold text-slate-400">KG</span></p>
                    <p class="text-xs text-slate-400 mt-2">Total penerimaan hari ini</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">1.3 TBS Diolah</p>
                    <p class="text-3xl font-black text-slate-900">— <span class="text-lg font-semibold text-slate-400">KG</span></p>
                    <p class="text-xs text-slate-400 mt-2">Total TBS masuk proses</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-800 text-sm">Detail Penerimaan TBS per Supplier (S.D. hari ini)</h3>
                    <span class="text-xs text-slate-400 font-medium">{{ now()->format('d M Y') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="px-5 py-3 font-semibold">No</th>
                                <th class="px-5 py-3 font-semibold">Supplier</th>
                                <th class="px-5 py-3 font-semibold">Kategori</th>
                                <th class="px-5 py-3 font-semibold text-right">Hari Ini (KG)</th>
                                <th class="px-5 py-3 font-semibold text-right">S.D. Bulan Ini (KG)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($penerimaanData ?? [] as $i => $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3 text-slate-400 text-xs">{{ $i+1 }}</td>
                                <td class="px-5 py-3 font-medium text-slate-800">{{ $row->supplier_nama ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ $row->kategori ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3 text-right font-mono text-slate-700">{{ number_format($row->jumlah_kg ?? 0, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-mono font-semibold text-slate-900">{{ number_format($row->sd_bulan ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400 text-sm">
                                    Belum ada data penerimaan TBS.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-slate-50 border-t border-slate-200">
                            <tr class="font-bold text-slate-800">
                                <td colspan="3" class="px-5 py-3 text-xs uppercase tracking-wider">JUMLAH TBS DITERIMA</td>
                                <td class="px-5 py-3 text-right font-mono">—</td>
                                <td class="px-5 py-3 text-right font-mono">—</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- ── TAB: II. PRODUKSI ── -->
        <div x-show="tab==='produksi'" x-transition.opacity style="display:none">
            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">CPO Produksi</p>
                    <p class="text-2xl font-black text-blue-700">— <span class="text-sm font-semibold text-slate-400">KG</span></p>
                    <div class="mt-2 h-1 bg-slate-100 rounded-full"><div class="h-1 bg-blue-500 rounded-full w-3/4"></div></div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">OER</p>
                    <p class="text-2xl font-black text-emerald-700">— <span class="text-sm font-semibold text-slate-400">%</span></p>
                    <div class="mt-2 h-1 bg-slate-100 rounded-full"><div class="h-1 bg-emerald-500 rounded-full w-4/5"></div></div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">PK Produksi</p>
                    <p class="text-2xl font-black text-amber-700">— <span class="text-sm font-semibold text-slate-400">KG</span></p>
                    <div class="mt-2 h-1 bg-slate-100 rounded-full"><div class="h-1 bg-amber-500 rounded-full w-1/2"></div></div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">KER</p>
                    <p class="text-2xl font-black text-amber-700">— <span class="text-sm font-semibold text-slate-400">%</span></p>
                    <div class="mt-2 h-1 bg-slate-100 rounded-full"><div class="h-1 bg-amber-400 rounded-full w-2/5"></div></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- CPO -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-blue-50/50">
                        <h3 class="font-semibold text-blue-800 text-sm">2.1 Crude Palm Oil (CPO)</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Produksi CPO</span>
                            <span class="font-mono font-semibold text-slate-800">— KG</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Rendemen CPO (OER)</span>
                            <span class="font-mono font-semibold text-blue-700">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">FFA CPO</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Moisture CPO</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Dirt CPO</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                    </div>
                </div>

                <!-- PK -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-amber-50/50">
                        <h3 class="font-semibold text-amber-800 text-sm">2.2 Palm Kernel (PK)</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Produksi PK</span>
                            <span class="font-mono font-semibold text-slate-800">— KG</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Rendemen PK (KER)</span>
                            <span class="font-mono font-semibold text-amber-700">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">FFA PK</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Moisture PK</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                        <div class="px-5 py-3 flex justify-between items-center">
                            <span class="text-sm text-slate-600">Broken PK</span>
                            <span class="font-mono font-semibold text-slate-800">— %</span>
                        </div>
                    </div>
                </div>

                <!-- Produk Samping -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden lg:col-span-2">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="font-semibold text-slate-700 text-sm">Produk Samping & By-Product</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 divide-x divide-slate-100">
                        @foreach([['EFB', 'Janjang Kosong'], ['POME', 'Limbah Cair'], ['Solid', 'Solid Decanter'], ['Ash', 'Abu Janjang'], ['Shell', 'Cangkang'], ['Fibre', 'Fibre']] as [$code, $label])
                        <div class="px-4 py-4 text-center">
                            <p class="text-xs text-slate-400 font-semibold uppercase">{{ $code }}</p>
                            <p class="text-sm font-bold text-slate-700 mt-1">— KG</p>
                            <p class="text-[10px] text-slate-400 mt-0.5 leading-tight">{{ $label }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB: III. PENGIRIMAN ── -->
        <div x-show="tab==='pengiriman'" x-transition.opacity style="display:none">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- CPO Pengiriman -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-blue-50/40 flex items-center justify-between">
                        <h3 class="font-semibold text-blue-800 text-sm">3.1 CPO — Pengiriman</h3>
                        <span class="text-xs font-bold text-blue-600 bg-blue-100 px-2.5 py-1 rounded-full">CPO</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3 text-left font-semibold">Tujuan</th>
                                    <th class="px-5 py-3 text-right font-semibold">Hari Ini</th>
                                    <th class="px-5 py-3 text-right font-semibold">S.D. Bulan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-slate-100 hover:bg-slate-50">
                                    <td class="px-5 py-3 text-slate-600">—</td>
                                    <td class="px-5 py-3 text-right font-mono text-slate-700">— KG</td>
                                    <td class="px-5 py-3 text-right font-mono font-semibold">— KG</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200">
                                <tr class="font-bold text-slate-800">
                                    <td class="px-5 py-3 text-xs uppercase">Total CPO Terkirim</td>
                                    <td class="px-5 py-3 text-right font-mono text-blue-700">—</td>
                                    <td class="px-5 py-3 text-right font-mono text-blue-700">—</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- PK Pengiriman -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-amber-50/40 flex items-center justify-between">
                        <h3 class="font-semibold text-amber-800 text-sm">3.2 PK — Pengiriman</h3>
                        <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2.5 py-1 rounded-full">PK</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3 text-left font-semibold">Tujuan</th>
                                    <th class="px-5 py-3 text-right font-semibold">Hari Ini</th>
                                    <th class="px-5 py-3 text-right font-semibold">S.D. Bulan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-slate-100 hover:bg-slate-50">
                                    <td class="px-5 py-3 text-slate-600">—</td>
                                    <td class="px-5 py-3 text-right font-mono text-slate-700">— KG</td>
                                    <td class="px-5 py-3 text-right font-mono font-semibold">— KG</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200">
                                <tr class="font-bold text-slate-800">
                                    <td class="px-5 py-3 text-xs uppercase">Total PK Terkirim</td>
                                    <td class="px-5 py-3 text-right font-mono text-amber-700">—</td>
                                    <td class="px-5 py-3 text-right font-mono text-amber-700">—</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Produk Samping Pengiriman -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden lg:col-span-2">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="font-semibold text-slate-700 text-sm">3.3 – 3.8 Pengiriman Produk Samping</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3 text-left font-semibold">Produk</th>
                                    <th class="px-5 py-3 text-right font-semibold">Hari Ini (KG)</th>
                                    <th class="px-5 py-3 text-right font-semibold">S.D. Bulan (KG)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach(['Janjang Kosong (EFB)', 'Limbah Cair (POME)', 'Solid Decanter', 'Abu Janjang (Bunch Ash)', 'Cangkang (Shell)', 'Fibre'] as $produk)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-5 py-3 text-slate-700">{{ $produk }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-slate-600">—</td>
                                    <td class="px-5 py-3 text-right font-mono font-semibold text-slate-800">—</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB: IV. UTILISASI PABRIK ── -->
        <div x-show="tab==='utilisasi'" x-transition.opacity style="display:none">
            <!-- KPI Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">4.1 Jam Shift</p>
                    <p class="text-3xl font-black text-slate-900">—<span class="text-lg font-semibold text-slate-400 ml-1">Jam</span></p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">4.2 Jam Olah</p>
                    <p class="text-3xl font-black text-emerald-700">—<span class="text-lg font-semibold text-slate-400 ml-1">Jam</span></p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">4.3 Kapasitas Olah</p>
                    <p class="text-3xl font-black text-blue-700">—<span class="text-lg font-semibold text-slate-400 ml-1">Ton/Jam</span></p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">4.5 UF Commercial</p>
                    <p class="text-3xl font-black text-violet-700">—<span class="text-lg font-semibold text-slate-400 ml-1">%</span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Detail Utilisasi -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="font-semibold text-slate-700 text-sm">Detail Utilisasi & Kapasitas</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach([
                            ['4.1', 'Jam Shift', 'JAM'],
                            ['4.2', 'Jam Olah', 'JAM'],
                            ['4.3', 'Kapasitas Olah', 'TON/JAM'],
                            ['4.4', 'Utility Factor Capacity', '%'],
                            ['4.5', 'Utility Factor Commercial', '%'],
                            ['4.6', 'Lori / Steriliser Olah', 'UNIT'],
                            ['4.7', 'Jam Press', 'HM'],
                        ] as [$no, $uraian, $sat])
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold">{{ $no }}</span>
                                <span class="text-sm text-slate-700 ml-2">{{ $uraian }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-semibold text-slate-900">—</span>
                                <span class="text-xs text-slate-400 ml-1">{{ $sat }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pemakaian Kalsium -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="font-semibold text-slate-700 text-sm">V. Pemakaian Kalsium</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-5 py-3 flex items-center justify-between">
                            <span class="text-sm text-slate-700">5.1 Pemakaian Calcium</span>
                            <div class="text-right">
                                <span class="font-mono font-semibold text-slate-900">—</span>
                                <span class="text-xs text-slate-400 ml-1">KG</span>
                            </div>
                        </div>
                        <div class="px-5 py-3 flex items-center justify-between">
                            <span class="text-sm text-slate-700">Rasio Calcium / TBS</span>
                            <div class="text-right">
                                <span class="font-mono font-semibold text-slate-900">—</span>
                                <span class="text-xs text-slate-400 ml-1">KG/TON</span>
                            </div>
                        </div>
                    </div>

                    <!-- Losses Summary -->
                    <div class="border-t border-slate-200">
                        <div class="px-5 py-4 border-b border-slate-100 bg-rose-50/30">
                            <h3 class="font-semibold text-rose-700 text-sm">VI. Losses</h3>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach([
                                ['OIL LOSSES — Janjang Kosong', '%'],
                                ['OIL LOSSES — Berondolan', '%'],
                                ['OIL LOSSES — Fibre', '%'],
                                ['OIL LOSSES — Effluent', '%'],
                                ['KERNEL LOSSES', '%'],
                            ] as [$uraian, $sat])
                            <div class="px-5 py-3 flex items-center justify-between">
                                <span class="text-xs text-slate-600">{{ $uraian }}</span>
                                <div class="text-right">
                                    <span class="font-mono font-semibold text-rose-600">—</span>
                                    <span class="text-xs text-slate-400 ml-1">{{ $sat }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>