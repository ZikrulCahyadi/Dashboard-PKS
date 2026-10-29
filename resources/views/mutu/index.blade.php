<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Mutu Produksi
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Monitoring parameter mutu CPO & Kernel harian (Sumber: File LHP Sheet Lab)</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('mutu.index') }}" class="flex items-center gap-2">
                    <label class="text-xs font-semibold text-gray-600">Periode:</label>
                    <select name="tanggal" onchange="this.form.submit()" class="text-xs border-gray-300 rounded-lg shadow-sm focus:border-[#12544F] focus:ring-[#12544F] py-1.5 pl-3 pr-8 bg-white font-medium">
                        @foreach($availableDates as $d)
                            <option value="{{ $d }}" {{ $d === $selectedDate ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($d)->translatedFormat('d F Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" id="mutu-section">
        <!-- Sub Header -->
        <div class="flex items-center justify-between bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-[#12544F]/10 text-[#12544F]">
                    Periode Laporan
                </span>
                <span class="text-xs font-bold text-gray-800">{{ $periodTitle }}</span>
                <span class="text-xs text-gray-400">|</span>
                <span class="text-xs text-gray-500">{{ count($dailyRecords) }} hari olah</span>
            </div>
        </div>

        @if($dailyRecords->isEmpty() && !$summaryRecord)
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                Data Mutu Produksi belum tersedia untuk periode <strong>{{ $periodTitle }}</strong>. Silakan upload file LHP pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
            </div>
        @else

        <!-- 1. KARTU RINGKASAN DARI BARIS 40 (7 PARAMETER MUTU) -->
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                    Ringkasan Mutu Produksi (Rata-Rata Tertimbang s.d. Tanggal)
                </span>
                <span class="text-[11px] text-gray-400 italic">*Sumber: Baris 40 Sheet Lab</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 min-[1400px]:grid-cols-7 gap-3 sm:gap-3.5" id="cards-mutu-grid">
                @foreach($summaryCards as $cardKey => $card)
                    <div id="card-mutu-{{ $cardKey }}"
                         data-card-key="{{ $cardKey }}"
                         data-card-val="{{ (float)($card['nilai'] ?? 0) }}"
                         data-card-fmt="{{ $card['nilai_formatted'] }}"
                         data-card-std="{{ $card['standar_formatted'] }}"
                         data-card-good="{{ $card['is_good'] ? '1' : '0' }}"
                         class="kpi-mutu-card group bg-white rounded-xl shadow-2xs p-3.5 sm:p-4 flex flex-col justify-between hover:shadow-sm transition-all duration-300 relative select-none">
                        <div>
                            <div class="flex items-center justify-between gap-1 mb-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $card['komoditas'] === 'CPO' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $card['komoditas'] }}
                                </span>
                                <button type="button" data-copy="node" data-target="#card-mutu-{{ $cardKey }}" data-no-capture="true"
                                        class="text-gray-400 hover:text-[#12544F] p-0.5 rounded hover:bg-gray-100 transition opacity-0 group-hover:opacity-100 cursor-pointer" title="Salin Kartu">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </button>
                            </div>
                            <span class="text-xs font-bold text-gray-800 block leading-snug min-h-[28px] flex items-center" title="{{ $card['nama'] }}">
                                {{ $card['nama'] }}
                            </span>
                        </div>

                        <div class="mt-3">
                            <div class="text-xl sm:text-2xl font-black text-[#0f233a] tracking-tight leading-none flex items-baseline">
                                <span class="kpi-num-display" data-target="{{ (float)($card['nilai'] ?? 0) }}">{{ $card['nilai_formatted'] }}</span><span class="text-xs font-semibold text-gray-500 ml-0.5">%</span>
                            </div>
                            <div class="flex items-center justify-between gap-1 text-gray-500 mt-2.5 pt-2 border-t border-gray-100">
                                <span class="text-[10px] sm:text-[10.5px] text-gray-500 truncate">Std: {{ $card['operator'] }} {{ $card['standar_formatted'] }}%</span>
                                @if($card['is_good'] !== null)
                                    <span class="kpi-badge font-bold px-1.5 py-0.5 rounded text-[9.5px] sm:text-[10px] shrink-0 tracking-wide transition-transform {{ $card['is_good'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $card['is_good'] ? 'OK' : 'Over' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. GRAFIK TREN 7 PARAMETER MUTU LAB LENGKAP -->
        <div class="space-y-6">
            <!-- Bagian A: Parameter Mutu CPO (3 Parameter) -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-3 h-3 rounded-full bg-[#12544F]"></span>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Grafik Mutu CPO (Sheet Lab)</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- 1. FFA CPO -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">FFA CPO (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 3,50%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartFfaCpo" data-chart-title="Tren FFA CPO" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartFfaCpo"></canvas>
                        </div>
                    </div>

                    <!-- 2. Moisture CPO -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">Moisture CPO (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 0,35%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartMoistCpo" data-chart-title="Tren Moisture CPO" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartMoistCpo"></canvas>
                        </div>
                    </div>

                    <!-- 3. Dirt CPO -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">Dirt CPO (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 0,05%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartDirtCpo" data-chart-title="Tren Dirt CPO" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartDirtCpo"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian B: Parameter Mutu Kernel (4 Parameter) -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-3 h-3 rounded-full bg-[#0284c7]"></span>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Grafik Mutu Kernel (PK) (Sheet Lab)</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- 4. FFA Kernel -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">FFA Kernel (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 1,00%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartFfaKernel" data-chart-title="Tren FFA Kernel" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartFfaKernel"></canvas>
                        </div>
                    </div>

                    <!-- 5. Moisture Kernel -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">Moisture Kernel (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 6,50%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartMoistKernel" data-chart-title="Tren Moisture Kernel" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartMoistKernel"></canvas>
                        </div>
                    </div>

                    <!-- 6. Dirt Kernel -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">Dirt Kernel (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 6,50%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartDirtKernel" data-chart-title="Tren Dirt Kernel" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartDirtKernel"></canvas>
                        </div>
                    </div>

                    <!-- 7. Broken Kernel -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">Broken Kernel (%)</h4>
                                <p class="text-[10px] text-gray-400">Standar: ≤ 15,00%</p>
                            </div>
                            <button data-copy="chart" data-target="#chartBrokenKernel" data-chart-title="Tren Broken Kernel" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                        <div class="relative w-full h-52 min-w-0">
                            <canvas id="chartBrokenKernel"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. TABEL HARIAN LENGKAP -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" id="tabel-mutu-container">
            <div class="px-6 py-3 bg-[#12544F] flex justify-between items-center">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">
                    Tabel Mutu & Produksi Harian - {{ $monthTitle }}
                </h3>
                <div class="flex items-center gap-2" data-no-capture="true">
                    <button type="button" data-copy="node" data-target="#tabel-mutu-container" data-no-capture="true"
                            class="text-xs font-bold text-white bg-green-700 hover:bg-green-600 px-3 py-1 rounded transition flex items-center gap-1 focus:outline-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Salin Gambar
                    </button>
                    <button type="button" data-copy="table" data-target="#tabel-mutu" data-no-capture="true"
                            class="text-xs font-bold text-[#12544F] bg-white hover:bg-gray-100 px-3 py-1 rounded transition flex items-center gap-1 focus:outline-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        Salin Tabel
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table id="tabel-mutu" class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr class="bg-[#12544F] text-white">
                            <th rowspan="2" class="px-3 py-2.5 text-center font-bold uppercase tracking-wider border-r border-[#1a6b65] sticky left-0 bg-[#12544F] z-10">Tgl</th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">TBS Proses<br><span class="text-[10px] font-normal text-white/80">(Ton)</span></th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">Prod CPO<br><span class="text-[10px] font-normal text-white/80">(Ton)</span></th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">Prod PK<br><span class="text-[10px] font-normal text-white/80">(Ton)</span></th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">OER<br><span class="text-[10px] font-normal text-white/80">(%)</span></th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">KER<br><span class="text-[10px] font-normal text-white/80">(%)</span></th>
                            <th rowspan="2" class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65]">Kalsium<br><span class="text-[10px] font-normal text-white/80">(Kg)</span></th>
                            <th colspan="3" class="px-3 py-1.5 text-center font-bold uppercase tracking-wider border-r border-[#1a6b65] bg-[#0e433f]">Mutu CPO</th>
                            <th colspan="4" class="px-3 py-1.5 text-center font-bold uppercase tracking-wider bg-[#0b3633]">Mutu Kernel (PK)</th>
                        </tr>
                        <tr class="bg-[#12544F] text-white text-[11px]">
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0e433f]/90">FFA (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0e433f]/90">Moist (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0e433f]/90">Dirt (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0b3633]/90">FFA (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0b3633]/90">Moist (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold border-r border-[#1a6b65] bg-[#0b3633]/90">Dirt (%)</th>
                            <th class="px-2.5 py-1.5 text-right font-semibold bg-[#0b3633]/90">Broken (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($dailyRecords as $idx => $r)
                            <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-green-50/30' }} hover:bg-green-100/60 transition-colors">
                                <td class="px-3 py-2 text-center font-bold sticky left-0 {{ $idx % 2 == 0 ? 'bg-white' : 'bg-[#f6faf8]' }} border-r border-gray-200 z-10 text-gray-900">
                                    {{ $r->hari }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->tbs_proses !== null ? number_format($r->tbs_proses, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->cpo_produksi !== null ? number_format($r->cpo_produksi, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->kernel_produksi !== null ? number_format($r->kernel_produksi, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->oer !== null ? number_format($r->oer, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->ker !== null ? number_format($r->ker, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100">
                                    {{ $r->kalsium !== null ? number_format($r->kalsium, 0, ',', '.') : '-' }}
                                </td>

                                <!-- Mutu CPO -->
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->cpo_ffa !== null && $r->cpo_ffa > ($r->standar_cpo_ffa ?? 3.5)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->cpo_ffa !== null ? number_format($r->cpo_ffa, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->cpo_moisture !== null && $r->cpo_moisture > ($r->standar_cpo_moisture ?? 0.35)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->cpo_moisture !== null ? number_format($r->cpo_moisture, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->cpo_dirt !== null && $r->cpo_dirt > ($r->standar_cpo_dirt ?? 0.05)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->cpo_dirt !== null ? number_format($r->cpo_dirt, 3, ',', '.') : '-' }}
                                </td>

                                <!-- Mutu Kernel -->
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->kernel_ffa !== null && $r->kernel_ffa > ($r->standar_kernel_ffa ?? 1.0)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->kernel_ffa !== null ? number_format($r->kernel_ffa, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->kernel_moisture !== null && $r->kernel_moisture > ($r->standar_kernel_moisture ?? 6.5)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->kernel_moisture !== null ? number_format($r->kernel_moisture, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold border-r border-gray-100 {{ ($r->kernel_dirt !== null && $r->kernel_dirt > ($r->standar_kernel_dirt ?? 6.5)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->kernel_dirt !== null ? number_format($r->kernel_dirt, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold {{ ($r->kernel_broken !== null && $r->kernel_broken > ($r->standar_kernel_broken ?? 15.0)) ? 'text-rose-600 bg-rose-50/40' : 'text-gray-900' }}">
                                    {{ $r->kernel_broken !== null ? number_format($r->kernel_broken, 2, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if($summaryRecord)
                        <tfoot>
                            <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-300">
                                <td class="px-3 py-2.5 text-center uppercase sticky left-0 bg-gray-100 border-r border-gray-200 z-10">
                                    TOTAL
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200">
                                    {{ $summaryRecord->tbs_proses !== null ? number_format($summaryRecord->tbs_proses, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200">
                                    {{ $summaryRecord->cpo_produksi !== null ? number_format($summaryRecord->cpo_produksi, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200">
                                    {{ $summaryRecord->kernel_produksi !== null ? number_format($summaryRecord->kernel_produksi, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200 text-[#12544F]">
                                    {{ $summaryRecord->oer !== null ? number_format($summaryRecord->oer, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200 text-[#12544F]">
                                    {{ $summaryRecord->ker !== null ? number_format($summaryRecord->ker, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-gray-200">
                                    {{ $summaryRecord->kalsium !== null ? number_format($summaryRecord->kalsium, 0, ',', '.') : '-' }}
                                </td>

                                <!-- Mutu CPO Tertimbang -->
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->cpo_ffa !== null ? number_format($summaryRecord->cpo_ffa, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->cpo_moisture !== null ? number_format($summaryRecord->cpo_moisture, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->cpo_dirt !== null ? number_format($summaryRecord->cpo_dirt, 3, ',', '.') : '-' }}
                                </td>

                                <!-- Mutu Kernel Tertimbang -->
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->kernel_ffa !== null ? number_format($summaryRecord->kernel_ffa, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->kernel_moisture !== null ? number_format($summaryRecord->kernel_moisture, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-right border-r border-gray-200 font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->kernel_dirt !== null ? number_format($summaryRecord->kernel_dirt, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-right font-extrabold text-[#12544F]">
                                    {{ $summaryRecord->kernel_broken !== null ? number_format($summaryRecord->kernel_broken, 2, ',', '.') : '-' }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        @endif
    </div>

    <script>
        const chartDataStore = @json($chartData);
        const chartInstances = {};

        function createMutuChart(canvasId, title, paramData, colorHex, decimals = 2) {
            const ctx = document.getElementById(canvasId);
            if (!ctx || !paramData) return;

            if (chartInstances[canvasId]) {
                chartInstances[canvasId].destroy();
            }

            const labels = chartDataStore.labels || [];
            const values = paramData.values || [];
            const std = typeof paramData.standar === 'number' ? paramData.standar : parseFloat(paramData.standar || 0);

            // Tentukan min-max otomatis dengan margin agar garis tidak mepet
            const validVals = values.filter(v => v !== null && !isNaN(v));
            let minVal = validVals.length ? Math.min(...validVals, std) : 0;
            let maxVal = validVals.length ? Math.max(...validVals, std) : std;
            let padding = (maxVal - minVal) * 0.25 || 0.1;
            let calculatedMin = Math.max(0, minVal - padding);
            let calculatedMax = maxVal + padding;

            chartInstances[canvasId] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Realisasi ' + title,
                            data: values,
                            borderColor: colorHex,
                            backgroundColor: colorHex + '18', // 10% opacity fill
                            borderWidth: 2.2,
                            pointBackgroundColor: colorHex,
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 1.5,
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.25,
                            spanGaps: true
                        },
                        {
                            label: 'Standar (Maks ' + std.toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + '%)',
                            data: Array(labels.length).fill(std),
                            borderColor: '#ef4444',
                            borderWidth: 1.8,
                            borderDash: [5, 5],
                            pointRadius: 0,
                            pointHoverRadius: 0,
                            fill: false,
                            tension: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                usePointStyle: false,
                                font: { size: 10, weight: '600' },
                                padding: 8
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(18, 84, 79, 0.95)',
                            titleFont: { size: 11, weight: 'bold' },
                            bodyFont: { size: 11 },
                            padding: 8,
                            callbacks: {
                                label: function(c) {
                                    const v = c.parsed.y;
                                    if (v === null || isNaN(v)) return ' ' + c.dataset.label + ': -';
                                    return ' ' + c.dataset.label + ': ' + v.toLocaleString('id-ID', {
                                        minimumFractionDigits: decimals,
                                        maximumFractionDigits: decimals
                                    }) + '%';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(0,0,0,0.03)' },
                            ticks: {
                                font: { size: 9 },
                                maxRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 12
                            }
                        },
                        y: {
                            min: Number(calculatedMin.toFixed(decimals)),
                            max: Number(calculatedMax.toFixed(decimals)),
                            ticks: {
                                font: { size: 9 },
                                callback: function(v) {
                                    return v.toLocaleString('id-ID', {
                                        minimumFractionDigits: decimals <= 2 ? decimals : 2,
                                        maximumFractionDigits: decimals
                                    }) + '%';
                                }
                            },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    }
                }
            });
        }

        function renderAllMutuCharts() {
            try {
                const cpo = chartDataStore.cpo || {};
                const kernel = chartDataStore.kernel || {};

                // 3 Grafik CPO
                createMutuChart('chartFfaCpo', 'FFA CPO', cpo.ffa, '#12544F', 2);
                createMutuChart('chartMoistCpo', 'Moisture CPO', cpo.moisture, '#0284c7', 2);
                createMutuChart('chartDirtCpo', 'Dirt CPO', cpo.dirt, '#d97706', 3);

                // 4 Grafik Kernel
                createMutuChart('chartFfaKernel', 'FFA Kernel', kernel.ffa, '#12544F', 2);
                createMutuChart('chartMoistKernel', 'Moisture Kernel', kernel.moisture, '#0284c7', 2);
                createMutuChart('chartDirtKernel', 'Dirt Kernel', kernel.dirt, '#d97706', 2);
                createMutuChart('chartBrokenKernel', 'Broken Kernel', kernel.broken, '#8b5cf6', 2);
            } catch (e) {
                console.error('Gagal render mutu charts:', e);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderAllMutuCharts);
        } else {
            renderAllMutuCharts();
        }

        window.addEventListener('resize', () => {
            Object.values(chartInstances).forEach(inst => {
                if (inst && typeof inst.resize === 'function') inst.resize();
            });
        });
    </script>

    <!-- Toast Notification -->
    <div id="copy-toast" class="fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl transition-all duration-300 opacity-0 translate-y-4 pointer-events-none z-50">
        Tersalin
    </div>
</x-app-layout>
