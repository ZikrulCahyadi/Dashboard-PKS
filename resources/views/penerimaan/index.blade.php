<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Penerimaan TBS
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Rekapitulasi penerimaan TBS per supplier dan per kategori (Sumber: File LHP Sheet TBS Blok 1)</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('penerimaan.index') }}" class="flex items-center gap-2">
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

    <div class="space-y-6" id="penerimaan-section">
        <!-- Sub Header & Lencana Cek Silang LPH & Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm">
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-1.5 text-xs font-bold text-gray-800">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-[#12544F]/10 text-[#12544F]">
                        Periode
                    </span>
                    <span>{{ $periodTitle }}</span>
                </div>

                <span class="text-gray-300">|</span>

                <!-- LENCANA CEK SILANG DENGAN LPH BARIS JUMLAH TBS DITERIMA KOLOM J -->
                @if($lphCheck['lph_kg'] !== null)
                    @if($lphCheck['is_cocok'])
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-2xs"
                             title="Sheet TBS: {{ number_format($lphCheck['tbs_ton'], 2, ',', '.') }} Ton | LPH J44: {{ number_format($lphCheck['lph_ton'], 2, ',', '.') }} Ton (Selisih: {{ number_format($lphCheck['selisih_kg'], 0, ',', '.') }} kg)">
                            <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Cocok dengan LPH</span>
                            <span class="text-[10px] font-normal text-emerald-700">({{ number_format($lphCheck['tbs_ton'], 2, ',', '.') }} Ton)</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 shadow-2xs"
                             title="Sheet TBS: {{ number_format($lphCheck['tbs_ton'], 2, ',', '.') }} Ton | LPH J44: {{ number_format($lphCheck['lph_ton'], 2, ',', '.') }} Ton (Selisih: {{ number_format($lphCheck['selisih_kg'], 0, ',', '.') }} kg)">
                            <svg class="w-3.5 h-3.5 text-amber-700 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <span>Beda dengan LPH</span>
                            <span class="text-[10px] font-normal text-amber-800">(Selisih: {{ number_format($lphCheck['selisih_kg'], 0, ',', '.') }} kg)</span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        @if(empty($tabelHarian) && !$rekapBulan)
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                Data Penerimaan TBS belum tersedia untuk periode <strong>{{ $periodTitle }}</strong>. Silakan upload file LHP pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
            </div>
        @else

        <!-- 1. KARTU RINGKASAN: TOTAL DITERIMA & PERSENTASE PER KATEGORI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="cards-tbs-grid">
            <!-- Kartu Total Diterima -->
            <div id="card-tbs-total" class="group bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-md transition relative">
                <button type="button" data-copy="node" data-target="#card-tbs-total" data-no-capture="true"
                        class="absolute top-2 right-2 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition p-1" title="Salin Kartu">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
                <div>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-1">Total TBS Diterima</span>
                    <span class="text-xs text-gray-400">s.d. {{ $periodTitle }}</span>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-black text-gray-900 tracking-tight leading-none">
                        {{ number_format($summary['total_ton'], 2, ',', '.') }} <span class="text-xs font-semibold text-gray-500">Ton</span>
                    </div>
                    <span class="text-[11px] text-gray-500 block mt-2 pt-2 border-t border-gray-100">
                        {{ number_format($summary['total_kg'], 0, ',', '.') }} kg
                    </span>
                </div>
            </div>

            <!-- Kartu Kebun Inti -->
            <div id="card-tbs-inti" class="group bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-md transition relative">
                <button type="button" data-copy="node" data-target="#card-tbs-inti" data-no-capture="true"
                        class="absolute top-2 right-2 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition p-1" title="Salin Kartu">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kebun Inti</span>
                    <span class="w-3 h-3 rounded-full bg-[#12544F]"></span>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-black text-[#12544F] tracking-tight leading-none">
                        {{ number_format($summary['inti_pct'], 2, ',', '.') }}%
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        <span>{{ number_format($summary['inti_ton'], 2, ',', '.') }} Ton</span>
                        <span class="text-[10px] bg-teal-50 text-teal-700 px-1.5 py-0.5 rounded font-semibold">Inti</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Plasma / KKPA -->
            <div id="card-tbs-plasma" class="group bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-md transition relative">
                <button type="button" data-copy="node" data-target="#card-tbs-plasma" data-no-capture="true"
                        class="absolute top-2 right-2 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition p-1" title="Salin Kartu">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">KKPA & Plasma</span>
                    <span class="w-3 h-3 rounded-full bg-[#2A835F]"></span>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-black text-[#2A835F] tracking-tight leading-none">
                        {{ number_format($summary['plasma_pct'], 2, ',', '.') }}%
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        <span>{{ number_format($summary['plasma_ton'], 2, ',', '.') }} Ton</span>
                        <span class="text-[10px] bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded font-semibold">Plasma</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Pihak Ketiga / Luar -->
            <div id="card-tbs-luar" class="group bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-md transition relative">
                <button type="button" data-copy="node" data-target="#card-tbs-luar" data-no-capture="true"
                        class="absolute top-2 right-2 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition p-1" title="Salin Kartu">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pihak Ketiga (Luar)</span>
                    <span class="w-3 h-3 rounded-full bg-[#F59E0B]"></span>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-black text-amber-600 tracking-tight leading-none">
                        {{ number_format($summary['luar_pct'], 2, ',', '.') }}%
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        <span>{{ number_format($summary['luar_ton'], 2, ',', '.') }} Ton</span>
                        <span class="text-[10px] bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded font-semibold">Luar</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. DUA GRAFIK: STACKED BAR PER KATEGORI & DONUT PER ASAL -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Grafik Batang Bertumpuk (Stacked Bar Chart) Harian per Kategori -->
            <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                <div class="flex justify-between items-center mb-4 pb-2 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <span>Penerimaan TBS Harian per Kategori (Ton)</span>
                    </h3>
                    <button data-copy="chart" data-target="#chartTbsStacked" data-chart-title="Penerimaan TBS Harian per Kategori" data-no-capture="true"
                            class="text-gray-400 hover:text-[#12544F] p-1 transition opacity-0 group-hover:opacity-100" title="Salin Grafik">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
                <div class="relative w-full h-72 min-w-0">
                    <canvas id="chartTbsStacked"></canvas>
                </div>
            </div>

            <!-- Donut Chart Komposisi per Asal TBS (dari baris 40) -->
            <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                <div class="flex justify-between items-center mb-4 pb-2 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">
                        Komposisi Asal TBS (%)
                    </h3>
                    <button data-copy="chart" data-target="#chartTbsDonut" data-chart-title="Komposisi Asal TBS" data-no-capture="true"
                            class="text-gray-400 hover:text-[#12544F] p-1 transition opacity-0 group-hover:opacity-100" title="Salin Donut">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
                <div class="relative w-full h-72 min-w-0 flex items-center justify-center">
                    <canvas id="chartTbsDonut"></canvas>
                </div>
            </div>
        </div>

        <!-- 3. TABEL HARIAN PER ASAL TBS LENGKAP -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" id="tabel-penerimaan-container">
            <div class="px-6 py-3 bg-[#12544F] flex justify-between items-center">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">
                    Tabel Penerimaan TBS Harian per Supplier (Ton) - {{ $monthTitle }}
                </h3>
                <div class="flex items-center gap-2" data-no-capture="true">
                    <button type="button" data-copy="node" data-target="#tabel-penerimaan-container" data-no-capture="true"
                            class="text-xs font-bold text-white bg-green-700 hover:bg-green-600 px-3 py-1 rounded transition flex items-center gap-1 focus:outline-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Salin Gambar
                    </button>
                    <button type="button" data-copy="table" data-target="#tabel-penerimaan" data-no-capture="true"
                            class="text-xs font-bold text-[#12544F] bg-white hover:bg-gray-100 px-3 py-1 rounded transition flex items-center gap-1 focus:outline-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        Salin Tabel
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table id="tabel-penerimaan" class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr class="bg-[#12544F] text-white">
                            <th class="px-3 py-2.5 text-center font-bold uppercase tracking-wider border-r border-[#1a6b65] sticky left-0 bg-[#12544F] z-10 w-16">Tgl</th>
                            @foreach($suppliers as $sup)
                                <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider border-r border-[#1a6b65] whitespace-nowrap">
                                    {{ $sup['nama'] }}
                                    <span class="block text-[10px] font-normal text-white/80">({{ $sup['kategori'] }})</span>
                                </th>
                            @endforeach
                            <th class="px-4 py-2.5 text-right font-black uppercase tracking-wider bg-[#0e433f] whitespace-nowrap">
                                TOTAL HARIAN<br><span class="text-[10px] font-normal text-white/80">(Ton)</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($tabelHarian as $idx => $r)
                            <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-green-50/30' }} hover:bg-green-100/60 transition-colors">
                                <td class="px-3 py-2 text-center font-bold sticky left-0 {{ $idx % 2 == 0 ? 'bg-white' : 'bg-[#f6faf8]' }} border-r border-gray-200 z-10 text-gray-900">
                                    {{ $r['hari'] }}
                                </td>
                                @foreach($suppliers as $sup)
                                    @php
                                        $kgVal = $r['suppliers'][$sup['nama']] ?? 0;
                                        $tonVal = $kgVal > 0 ? round($kgVal / 1000, 2) : 0;
                                    @endphp
                                    <td class="px-3 py-2 text-right font-medium text-gray-900 border-r border-gray-100 whitespace-nowrap {{ $tonVal > 0 ? '' : 'text-gray-300' }}">
                                        {{ $tonVal > 0 ? number_format($tonVal, 2, ',', '.') : '-' }}
                                    </td>
                                @endforeach
                                <td class="px-4 py-2 text-right font-bold text-gray-900 bg-gray-50/50 whitespace-nowrap">
                                    {{ $r['total_ton'] > 0 ? number_format($r['total_ton'], 2, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <!-- BARIS TOTAL (DARI BARIS 39 SHEET TBS) -->
                        <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-300">
                            <td class="px-3 py-2.5 text-center uppercase sticky left-0 bg-gray-100 border-r border-gray-200 z-10">
                                TOTAL (TON)
                            </td>
                            @foreach($suppliers as $sup)
                                @php
                                    $asal = $rekapAsals->firstWhere('supplier_nama', $sup['nama']);
                                    $totTon = $asal ? round($asal->total_kg / 1000, 2) : 0;
                                @endphp
                                <td class="px-3 py-2.5 text-right border-r border-gray-200 whitespace-nowrap">
                                    {{ $totTon > 0 ? number_format($totTon, 2, ',', '.') : '-' }}
                                </td>
                            @endforeach
                            <td class="px-4 py-2.5 text-right font-black text-[#12544F] bg-gray-200/80 whitespace-nowrap">
                                {{ number_format($summary['total_ton'], 2, ',', '.') }}
                            </td>
                        </tr>

                        <!-- BARIS PERSEN (%) (DARI BARIS 40 SHEET TBS) -->
                        <tr class="bg-[#12544F]/10 font-bold text-gray-900 border-t border-gray-200">
                            <td class="px-3 py-2 text-center uppercase sticky left-0 bg-[#e4efed] border-r border-gray-200 z-10 text-[11px]">
                                PERSEN (%)
                            </td>
                            @foreach($suppliers as $sup)
                                @php
                                    $asal = $rekapAsals->firstWhere('supplier_nama', $sup['nama']);
                                    $pctVal = $asal ? (float)$asal->persen : 0;
                                @endphp
                                <td class="px-3 py-2 text-right border-r border-gray-200 text-[#12544F] whitespace-nowrap text-[11px]">
                                    {{ $pctVal > 0 ? number_format($pctVal, 2, ',', '.') . '%' : '-' }}
                                </td>
                            @endforeach
                            <td class="px-4 py-2 text-right font-black text-[#12544F] bg-[#12544F]/20 whitespace-nowrap text-[11px]">
                                100,00%
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @endif
    </div>

    <!-- Script Chart & Copy Handler -->
    <script>
        const chartBarData = @json($chartBar);
        const chartDonutData = @json($chartDonut);

        function initPenerimaanCharts() {
            // Render Stacked Bar Chart
            try {
                const barCanvas = document.getElementById('chartTbsStacked');
                if (barCanvas && typeof Chart !== 'undefined') {
                    const existingBar = Chart.getChart ? Chart.getChart(barCanvas) : null;
                    if (existingBar) existingBar.destroy();

                    new Chart(barCanvas, {
                        type: 'bar',
                        data: {
                            labels: chartBarData.labels,
                            datasets: [
                                {
                                    label: 'Kebun Inti',
                                    data: chartBarData.inti,
                                    backgroundColor: '#12544F',
                                    borderRadius: 3
                                },
                                {
                                    label: 'KKPA & Plasma',
                                    data: chartBarData.plasma,
                                    backgroundColor: '#2A835F',
                                    borderRadius: 3
                                },
                                {
                                    label: 'Pihak Ketiga (Luar)',
                                    data: chartBarData.luar,
                                    backgroundColor: '#F59E0B',
                                    borderRadius: 3
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            scales: {
                                x: {
                                    stacked: true,
                                    grid: { color: 'rgba(0,0,0,0.04)' },
                                    ticks: { font: { size: 10, weight: 'bold' }, color: '#4b5563' }
                                },
                                y: {
                                    stacked: true,
                                    grid: { color: 'rgba(0,0,0,0.06)' },
                                    ticks: {
                                        font: { size: 10 },
                                        color: '#4b5563',
                                        callback: function(val) {
                                            return val.toLocaleString('id-ID') + ' Ton';
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: { boxWidth: 12, font: { size: 11, weight: 'bold' }, color: '#1f2937' }
                                },
                                tooltip: {
                                    enabled: true,
                                    animation: false,
                                    mode: 'index',
                                    intersect: false,
                                    backgroundColor: '#0f172a',
                                    titleColor: '#ffffff',
                                    titleFont: { size: 12, weight: 'bold' },
                                    bodyColor: '#e2e8f0',
                                    bodyFont: { size: 11 },
                                    borderColor: '#334155',
                                    borderWidth: 1,
                                    padding: 10,
                                    cornerRadius: 8,
                                    displayColors: true,
                                    boxWidth: 8,
                                    boxHeight: 8,
                                    callbacks: {
                                        title: function(items) {
                                            return items[0]?.label || '';
                                        },
                                        label: function(ctx) {
                                            const val = ctx.raw !== undefined ? Number(ctx.raw) : (Number(ctx.parsed?.y) || 0);
                                            return ' ' + ctx.dataset.label + ': ' + val.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Ton';
                                        },
                                        footer: function(items) {
                                            let sum = 0;
                                            items.forEach(function(item) {
                                                const val = item.raw !== undefined ? Number(item.raw) : (Number(item.parsed?.y) || 0);
                                                sum += val;
                                            });
                                            return 'Total: ' + sum.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Ton';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            } catch (err) {
                console.error('Error render chartTbsStacked:', err);
            }

            // Render Donut Chart
            try {
                const donutCanvas = document.getElementById('chartTbsDonut');
                if (donutCanvas && typeof Chart !== 'undefined') {
                    const existingDonut = Chart.getChart ? Chart.getChart(donutCanvas) : null;
                    if (existingDonut) existingDonut.destroy();

                    new Chart(donutCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: chartDonutData.labels,
                            datasets: [
                                {
                                    data: chartDonutData.values,
                                    backgroundColor: chartDonutData.colors,
                                    borderWidth: 2,
                                    borderColor: '#ffffff'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '58%',
                            interaction: {
                                mode: 'nearest',
                                intersect: true
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        font: { size: 9.5 },
                                        padding: 8,
                                        color: '#374151'
                                    }
                                },
                                tooltip: {
                                    enabled: true,
                                    animation: false,
                                    backgroundColor: '#0f172a',
                                    titleColor: '#ffffff',
                                    titleFont: { size: 12, weight: 'bold' },
                                    bodyColor: '#e2e8f0',
                                    bodyFont: { size: 11 },
                                    borderColor: '#334155',
                                    borderWidth: 1,
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(ctx) {
                                            const label = ctx.label || (ctx.chart.data.labels ? ctx.chart.data.labels[ctx.dataIndex] : '');
                                            const rawVal = ctx.raw !== undefined ? Number(ctx.raw) : (Number(ctx.parsed) || 0);
                                            return ' ' + label + ': ' + rawVal.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            } catch (err) {
                console.error('Error render chartTbsDonut:', err);
            }
        }

        function tryInitCharts(attempts = 0) {
            if (typeof Chart !== 'undefined') {
                initPenerimaanCharts();
            } else if (attempts < 20) {
                setTimeout(() => tryInitCharts(attempts + 1), 50);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => tryInitCharts(0));
        } else {
            tryInitCharts(0);
        }

        // ==========================================
        // COPY HANDLER UTILITY (3-TIER RETRY & ERROR SAFE)
        // ==========================================
        function downloadBlob(blob, filename) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function ensureHtml2Canvas() {
            if (window.html2canvas) return Promise.resolve(window.html2canvas);
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js';
                s.onload = () => resolve(window.html2canvas);
                s.onerror = (e) => reject(e);
                document.head.appendChild(s);
            });
        }

        async function renderTargetToBlob(targetNode) {
            if (document.fonts && document.fonts.ready) {
                try { await document.fonts.ready; } catch(e) {}
            }

            const baseOpts = {
                skipFonts: true,
                cacheBust: true,
                pixelRatio: 2,
                backgroundColor: '#ffffff',
                filter: n => !(n.dataset && n.dataset.noCapture !== undefined)
            };

            let lastErr = null;

            // (a) htmlToImage opsi di poin 1 (pixelRatio 2)
            if (window.htmlToImage && window.htmlToImage.toBlob) {
                try {
                    const blob = await window.htmlToImage.toBlob(targetNode, baseOpts);
                    if (blob) return blob;
                } catch (errA) {
                    lastErr = errA;
                    console.error('SALIN GAGAL (tier A):', errA, errA?.target?.src || errA?.target);
                }
            }

            // (b) Retry dengan pixelRatio 1
            if (window.htmlToImage && window.htmlToImage.toBlob) {
                try {
                    const blob = await window.htmlToImage.toBlob(targetNode, {
                        ...baseOpts,
                        pixelRatio: 1
                    });
                    if (blob) return blob;
                } catch (errB) {
                    lastErr = errB;
                    console.error('SALIN GAGAL (tier B):', errB, errB?.target?.src || errB?.target);
                }
            }

            // (c) Fallback html2canvas
            try {
                const h2c = window.html2canvas || await ensureHtml2Canvas();
                if (h2c) {
                    const canvas = await h2c(targetNode, {
                        scale: 2,
                        backgroundColor: '#ffffff',
                        ignoreElements: el => el.dataset && el.dataset.noCapture !== undefined,
                        useCORS: true,
                        logging: false
                    });
                    const blob = await new Promise((resolve, reject) => {
                        canvas.toBlob(b => b ? resolve(b) : reject(new Error('Canvas blob kosong')), 'image/png');
                    });
                    if (blob) return blob;
                }
            } catch (errC) {
                lastErr = errC;
                console.error('SALIN GAGAL (tier C):', errC, errC?.target?.src || errC?.target);
            }

            throw lastErr || new Error('Pembuatan gambar gagal');
        }

        function copyImageBlob(blobPromise, filename, successMsg = 'Tersalin. Tempel dengan Ctrl+V') {
            let capturedBlob = null;
            const trackedPromise = Promise.resolve(blobPromise).then(b => {
                capturedBlob = b;
                return b;
            });

            if (!navigator.clipboard || !window.ClipboardItem) {
                trackedPromise.then(blob => {
                    downloadBlob(blob, filename);
                    showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                }).catch(err => {
                    console.error('SALIN GAGAL', err, err?.target?.src || err?.target);
                    const errDetail = err?.message || err?.type || String(err);
                    showToastError(`Gagal membuat gambar: ${errDetail}`);
                });
                return;
            }

            try {
                navigator.clipboard.write([
                    new ClipboardItem({ 'image/png': trackedPromise })
                ]).then(() => {
                    showToastSuccess(successMsg);
                }).catch(err => {
                    console.error('SALIN GAGAL (clipboard write):', err, err?.target?.src || err?.target);
                    (capturedBlob ? Promise.resolve(capturedBlob) : trackedPromise)
                        .then(blob => {
                            downloadBlob(blob, filename);
                            showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                        })
                        .catch(renderErr => {
                            console.error('SALIN GAGAL', renderErr, renderErr?.target?.src || renderErr?.target);
                            const errDetail = renderErr?.message || renderErr?.type || String(renderErr);
                            showToastError(`Gagal membuat gambar: ${errDetail}`);
                        });
                });
            } catch (syncErr) {
                console.error('SALIN GAGAL (sync write):', syncErr, syncErr?.target?.src || syncErr?.target);
                trackedPromise.then(blob => {
                    downloadBlob(blob, filename);
                    showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                }).catch(renderErr => {
                    console.error('SALIN GAGAL', renderErr, renderErr?.target?.src || renderErr?.target);
                    const errDetail = renderErr?.message || renderErr?.type || String(renderErr);
                    showToastError(`Gagal membuat gambar: ${errDetail}`);
                });
            }
        }

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-copy]');
            if (!btn) return;
            e.preventDefault();

            const type = btn.dataset.copy;
            const targetSel = btn.dataset.target;
            const targetEl = document.querySelector(targetSel);

            if (!targetEl) {
                showToastError('Elemen tidak ditemukan');
                return;
            }

            if (type === 'node') {
                copyNode(targetEl);
            } else if (type === 'chart') {
                copyChart(targetEl, btn.dataset.chartTitle);
            } else if (type === 'table') {
                copyTable(targetEl);
            }
        });

        function copyNode(node) {
            if (!node) return;
            const filename = (node.id ? node.id.replace(/^chart-?|^penerimaan-?/, 'penerimaan-') : 'penerimaan-tbs') + '.png';

            const blobPromise = (async () => {
                return await renderTargetToBlob(node);
            })();

            copyImageBlob(blobPromise, filename, 'Gambar Tersalin');
        }

        function copyChart(canvas, title) {
            if (!canvas) return;

            const slug = (title ? title.toLowerCase().replace(/[^a-z0-9]+/g, '-') : 'grafik-penerimaan').replace(/^-+|-+$/g, '');
            const filename = (slug || 'grafik-penerimaan') + '.png';

            const blobPromise = new Promise((resolve, reject) => {
                try {
                    const offCanvas = document.createElement('canvas');
                    const ctx = offCanvas.getContext('2d');
                    const padX = 40;
                    const padY = 80;
                    offCanvas.width = canvas.width + (padX * 2);
                    offCanvas.height = canvas.height + padY + 20;

                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, offCanvas.width, offCanvas.height);

                    if (title) {
                        ctx.fillStyle = '#1f2937';
                        ctx.font = 'bold 22px Arial, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(title, offCanvas.width / 2, 45);
                    }

                    ctx.drawImage(canvas, padX, padY);

                    offCanvas.toBlob(b => {
                        if (b) resolve(b);
                        else reject(new Error('Gagal render grafik'));
                    }, 'image/png');
                } catch(e) { reject(e); }
            });

            copyImageBlob(blobPromise, filename, 'Grafik Tersalin');
        }

        async function copyTable(table) {
            const clone = table.cloneNode(true);
            const origCells = table.querySelectorAll('th, td');
            const cloneCells = clone.querySelectorAll('th, td');
            
            for (let i = 0; i < origCells.length; i++) {
                const origStyle = window.getComputedStyle(origCells[i]);
                cloneCells[i].style.backgroundColor = origStyle.backgroundColor;
                cloneCells[i].style.color = origStyle.color;
                cloneCells[i].style.fontWeight = origStyle.fontWeight;
                cloneCells[i].style.fontSize = origStyle.fontSize;
                cloneCells[i].style.textAlign = origStyle.textAlign;
                cloneCells[i].style.padding = origStyle.padding;
                cloneCells[i].style.borderBottom = origStyle.borderBottom;
                cloneCells[i].style.fontFamily = 'Arial, sans-serif';
            }

            clone.style.borderCollapse = 'collapse';
            clone.style.width = '100%';
            clone.style.fontFamily = 'Arial, sans-serif';

            const htmlString = clone.outerHTML;

            let tsv = '';
            table.querySelectorAll('tr').forEach(row => {
                const rowData = Array.from(row.querySelectorAll('th, td')).map(c => c.innerText.trim());
                tsv += rowData.join('\t') + '\n';
            });

            const htmlBlob = new Blob([htmlString], { type: 'text/html' });
            const textBlob = new Blob([tsv], { type: 'text/plain' });

            if (!navigator.clipboard || !window.ClipboardItem) {
                showToastError('Clipboard tidak didukung browser ini.');
                return;
            }

            try {
                await navigator.clipboard.write([
                    new ClipboardItem({
                        'text/html': htmlBlob,
                        'text/plain': textBlob
                    })
                ]);
                showToastSuccess('Tabel Tersalin');
            } catch (err) {
                console.error(err.name, err.message);
                showToastError('Gagal menyalin tabel: ' + (err.message || 'Izin ditolak'));
            }
        }

        let toastTimeout;
        function showToastSuccess(msg) {
            const toast = document.getElementById('copy-toast');
            if (!toast) return;
            toast.innerText = msg;
            toast.className = 'fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl transition-all duration-300 z-50 bg-[#12544F] text-white';
            toast.classList.remove('opacity-0', 'translate-y-4');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-4');
            }, 3000);
        }

        function showToastWarning(msg) {
            const toast = document.getElementById('copy-toast');
            if (!toast) return;
            toast.innerText = msg;
            toast.className = 'fixed bottom-6 right-6 max-w-md font-medium px-5 py-3 rounded-lg shadow-xl transition-all duration-300 z-50 bg-amber-600 text-white';
            toast.classList.remove('opacity-0', 'translate-y-4');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-4');
            }, 5000);
        }

        function showToastError(msg) {
            const toast = document.getElementById('copy-toast');
            if (!toast) return;
            toast.innerText = msg;
            toast.className = 'fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl transition-all duration-300 z-50 bg-red-600 text-white';
            toast.classList.remove('opacity-0', 'translate-y-4');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-4');
            }, 5000);
        }
    </script>

    <!-- Toast Notification -->
    <div id="copy-toast" class="fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl transition-all duration-300 opacity-0 translate-y-4 pointer-events-none z-50">
        Tersalin
    </div>
</x-app-layout>
