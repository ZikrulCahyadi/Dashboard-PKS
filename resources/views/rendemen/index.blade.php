<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Analisa Rendemen
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Analisa parameter rendemen, losses, dan mutu buah (Sumber: File LHP)</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('rendemen.index') }}" class="flex items-center gap-2">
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

    <div class="space-y-6" x-data="{
        tab: 'bulanan',
        mutuParam: 'MENTAH',
        setTab(t) {
            this.tab = t;
            this.$nextTick(() => {
                if (typeof window.switchAndRenderTab === 'function') {
                    window.switchAndRenderTab(t);
                }
            });
        }
    }">
        <!-- Sub Header & Tabs & Copy Action -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm">
            <div class="flex gap-2 p-1 bg-gray-100 rounded-lg">
                <button type="button" @click="setTab('bulanan')" :class="tab === 'bulanan' ? 'bg-[#12544F] text-white shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-medium'" class="px-5 py-2 text-xs rounded-md transition-all cursor-pointer">
                    Tab Bulanan (Rend_M)
                </button>
                <button type="button" @click="setTab('harian')" :class="tab === 'harian' ? 'bg-[#12544F] text-white shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-medium'" class="px-5 py-2 text-xs rounded-md transition-all cursor-pointer">
                    Tab Harian (Rend_D)
                </button>
            </div>
        </div>

        @if($dataBulanan->isEmpty() && $dataHarian->isEmpty())
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                @if(empty($availableDates))
                    Belum ada data Analisa Rendemen yang di-upload ke sistem. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @else
                    Data Analisa Rendemen belum tersedia untuk tanggal <strong>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</strong>. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @endif
            </div>
        @else

        <!-- ================= TAB BULANAN ================= -->
        <div x-show="tab === 'bulanan'" class="space-y-6" id="rendemen-bulanan-section">
            <!-- 3 Grafik Bulanan -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Grafik A: OER vs Oil Losses -->
                <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                    <button data-copy="chart" data-target="#chartOerOilM" data-chart-title="OER vs Oil Losses (Bulanan)" data-no-capture="true" class="absolute top-3 right-3 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition z-10 focus:outline-none p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4">(a) Tren OER vs Oil Losses (%)</h3>
                    <div class="relative w-full h-64 min-w-0">
                        <canvas id="chartOerOilM"></canvas>
                    </div>
                </div>

                <!-- Grafik B: KER vs Kernel Losses -->
                <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                    <button data-copy="chart" data-target="#chartKerKernelM" data-chart-title="KER vs Kernel Losses (Bulanan)" data-no-capture="true" class="absolute top-3 right-3 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition z-10 focus:outline-none p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4">(b) Tren KER vs Kernel Losses (%)</h3>
                    <div class="relative w-full h-64 min-w-0">
                        <canvas id="chartKerKernelM"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik C: Stacked Bar Mutu Buah + Dropdown Parameter Tambahan -->
            <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-4">
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">(c) Komposisi Mutu Buah per Bulan</h3>
                    <div class="flex items-center gap-2" data-no-capture="true">
                        <label class="text-[11px] font-semibold text-gray-500">Parameter Tambahan:</label>
                        <select id="mutuExtraSelectM" class="text-xs border-gray-300 rounded-md py-1 pl-2.5 pr-8 bg-white focus:border-[#12544F] focus:ring-[#12544F]">
                            <option value="">-- Tanpa Parameter Tambahan --</option>
                            @foreach($dataBulanan as $row)
                                @if(!in_array(strtoupper(trim($row->uraian)), ['OER', 'KER', 'OIL LOSSES', 'KERNEL LOSSES', 'MENTAH', 'MATANG', 'JANJANG KOSONG', 'JUMLAH']))
                                    <option value="{{ $row->uraian }}">{{ $row->uraian }}</option>
                                @endif
                            @endforeach
                        </select>
                        <button data-copy="chart" data-target="#chartMutuM" data-chart-title="Komposisi Mutu Buah per Bulan" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </div>
                <div class="relative w-full h-72 min-w-0">
                    <canvas id="chartMutuM"></canvas>
                </div>
            </div>

            <!-- Tabel di bawah grafik: Semua baris dengan kolom bulan berjalan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 bg-[#12544F] flex justify-between items-center">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">Tabel Analisa Rendemen Bulanan (Jan - {{ $bulanNames[$activeMonth] }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="tabel-rendemen-bulanan" class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead>
                            <tr>
                                <th class="px-4 py-2.5 text-left font-bold text-white uppercase tracking-wider">Uraian</th>
                                <th class="px-3 py-2.5 text-center font-bold text-white uppercase tracking-wider">Satuan</th>
                                @for($m = 1; $m <= $activeMonth; $m++)
                                    <th class="px-3 py-2.5 text-right font-bold text-white uppercase tracking-wider">{{ $bulanNames[$m] }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($dataBulanan as $idx => $r)
                                @php
                                    $isHeader = in_array(strtoupper(trim($r->uraian)), ['JUMLAH']);
                                @endphp
                                <tr class="{{ $isHeader ? 'bg-green-100 font-bold' : ($idx % 2 == 0 ? 'bg-white' : 'bg-green-50/50') }} hover:bg-green-100 transition-colors">
                                    <td class="px-4 py-2 text-gray-900 whitespace-nowrap">{{ $r->uraian }}</td>
                                    <td class="px-3 py-2 text-center text-gray-600 whitespace-nowrap">{{ $r->satuan ?: '%' }}</td>
                                    @for($m = 1; $m <= $activeMonth; $m++)
                                        @php
                                            $val = $r->{"m{$m}"};
                                        @endphp
                                        <td class="px-3 py-2 text-right text-gray-900 font-medium whitespace-nowrap">
                                            {{ $val !== null ? number_format($val, 2, ',', '.') : '-' }}
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- ================= TAB HARIAN ================= -->
        <div x-show="tab === 'harian'" class="space-y-6" id="rendemen-harian-section">
            <!-- 3 Grafik Harian -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Grafik A: OER vs Oil Losses Harian -->
                <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                    <button data-copy="chart" data-target="#chartOerOilD" data-chart-title="OER vs Oil Losses (Harian)" data-no-capture="true" class="absolute top-3 right-3 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition z-10 focus:outline-none p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4">(a) Tren Harian OER vs Oil Losses (%)</h3>
                    <div class="relative w-full h-64 min-w-0">
                        <canvas id="chartOerOilD"></canvas>
                    </div>
                </div>

                <!-- Grafik B: KER vs Kernel Losses Harian -->
                <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                    <button data-copy="chart" data-target="#chartKerKernelD" data-chart-title="KER vs Kernel Losses (Harian)" data-no-capture="true" class="absolute top-3 right-3 text-gray-400 hover:text-[#12544F] opacity-0 group-hover:opacity-100 transition z-10 focus:outline-none p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4">(b) Tren Harian KER vs Kernel Losses (%)</h3>
                    <div class="relative w-full h-64 min-w-0">
                        <canvas id="chartKerKernelD"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik C: Stacked Bar Mutu Buah Harian + Dropdown Parameter Tambahan -->
            <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm relative group">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-4">
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">(c) Komposisi Mutu Buah Harian (Tanggal 1 - {{ $activeDay }})</h3>
                    <div class="flex items-center gap-2" data-no-capture="true">
                        <label class="text-[11px] font-semibold text-gray-500">Parameter Tambahan:</label>
                        <select id="mutuExtraSelectD" class="text-xs border-gray-300 rounded-md py-1 pl-2.5 pr-8 bg-white focus:border-[#12544F] focus:ring-[#12544F]">
                            <option value="">-- Tanpa Parameter Tambahan --</option>
                            @foreach($dataHarian as $row)
                                @if(!in_array(strtoupper(trim($row->uraian)), ['OER', 'KER', 'OIL LOSSES', 'KERNEL LOSSES', 'MENTAH', 'MATANG', 'JANJANG KOSONG', 'JUMLAH']))
                                    <option value="{{ $row->uraian }}">{{ $row->uraian }}</option>
                                @endif
                            @endforeach
                        </select>
                        <button data-copy="chart" data-target="#chartMutuD" data-chart-title="Komposisi Mutu Buah per Tanggal" data-no-capture="true" class="text-gray-400 hover:text-[#12544F] p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </div>
                <div class="relative w-full h-72 min-w-0">
                    <canvas id="chartMutuD"></canvas>
                </div>
            </div>

            <!-- Tabel Harian di bawah grafik: Kolom tanggal 1..activeDay -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 bg-[#12544F] flex justify-between items-center">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">Tabel Analisa Rendemen Harian (Tanggal 1 s.d. {{ $activeDay }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="tabel-rendemen-harian" class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead>
                            <tr>
                                <th class="px-4 py-2.5 text-left font-bold text-white uppercase tracking-wider sticky left-0 bg-[#12544F] z-10">Uraian</th>
                                <th class="px-3 py-2.5 text-center font-bold text-white uppercase tracking-wider">Satuan</th>
                                @for($d = 1; $d <= $activeDay; $d++)
                                    <th class="px-2.5 py-2.5 text-right font-bold text-white uppercase tracking-wider">Tgl {{ $d }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($dataHarian as $idx => $r)
                                @php
                                    $isHeader = in_array(strtoupper(trim($r->uraian)), ['JUMLAH']);
                                @endphp
                                <tr class="{{ $isHeader ? 'bg-green-100 font-bold' : ($idx % 2 == 0 ? 'bg-white' : 'bg-green-50/50') }} hover:bg-green-100 transition-colors">
                                    <td class="px-4 py-2 text-gray-900 whitespace-nowrap sticky left-0 {{ $isHeader ? 'bg-green-100' : ($idx % 2 == 0 ? 'bg-white' : 'bg-[#f4f8f6]') }} z-10">{{ $r->uraian }}</td>
                                    <td class="px-3 py-2 text-center text-gray-600 whitespace-nowrap">{{ $r->satuan ?: '%' }}</td>
                                    @for($d = 1; $d <= $activeDay; $d++)
                                        @php
                                            $val = $r->{"d{$d}"};
                                        @endphp
                                        <td class="px-2.5 py-2 text-right text-gray-900 font-medium whitespace-nowrap">
                                            {{ $val !== null ? number_format($val, 2, ',', '.') : '-' }}
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @endif
    </div>

    <!-- Script Chart.js & Copy Handler -->
    <script>
        // Global chart instances for rendemen page
        window._rendemenCharts = {};

        // Data JSON dari backend
        const activeMonth = {{ $activeMonth }};
        const activeDay = {{ $activeDay }};
        const dataBulanan = @json($dataBulanan);
        const dataHarian = @json($dataHarian);
        const bulanLabels = [];
        const bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        for(let i=1; i<=activeMonth; i++) bulanLabels.push(bulanNames[i-1]);

        const dayLabels = [];
        for(let i=1; i<=activeDay; i++) dayLabels.push('Tgl ' + i);

        function findRow(arr, name) {
            return arr.find(r => r.uraian && r.uraian.toUpperCase().trim() === name.toUpperCase().trim());
        }

        function extractM(row) {
            if (!row) return Array(activeMonth).fill(null);
            const res = [];
            for(let i=1; i<=activeMonth; i++) {
                const v = row['m' + i];
                res.push(v !== null && v !== undefined ? parseFloat(v) : null);
            }
            return res;
        }

        function extractD(row) {
            if (!row) return Array(activeDay).fill(null);
            const res = [];
            for(let i=1; i<=activeDay; i++) {
                const v = row['d' + i];
                res.push(v !== null && v !== undefined ? parseFloat(v) : null);
            }
            return res;
        }

        function renderBulananCharts() {
            // 1. Chart OER vs Oil Losses (Bulanan)
            try {
                const ctxOerOilM = document.getElementById('chartOerOilM');
                if (ctxOerOilM) {
                    if (window._rendemenCharts['chartOerOilM']) {
                        window._rendemenCharts['chartOerOilM'].destroy();
                    }
                    const oerRow = findRow(dataBulanan, 'OER');
                    const oilRow = findRow(dataBulanan, 'OIL LOSSES');
                    window._rendemenCharts['chartOerOilM'] = new Chart(ctxOerOilM, {
                        type: 'line',
                        data: {
                            labels: bulanLabels,
                            datasets: [
                                {
                                    label: 'OER (%)',
                                    data: extractM(oerRow),
                                    borderColor: '#12544F',
                                    backgroundColor: '#12544F',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 4,
                                    yAxisID: 'y'
                                },
                                {
                                    label: 'Oil Losses (%)',
                                    data: extractM(oilRow),
                                    borderColor: '#e11d48',
                                    backgroundColor: '#e11d48',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 4,
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            scales: {
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    title: { display: true, text: 'OER (%)', color: '#12544F', font: { weight: 'bold', size: 11 } }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    title: { display: true, text: 'Oil Losses (%)', color: '#e11d48', font: { weight: 'bold', size: 11 } },
                                    grid: { drawOnChartArea: false }
                                }
                            }
                        }
                    });
                }
            } catch (err) { console.error('Error chartOerOilM:', err); }

            // 2. Chart KER vs Kernel Losses (Bulanan)
            try {
                const ctxKerKernelM = document.getElementById('chartKerKernelM');
                if (ctxKerKernelM) {
                    if (window._rendemenCharts['chartKerKernelM']) {
                        window._rendemenCharts['chartKerKernelM'].destroy();
                    }
                    const kerRow = findRow(dataBulanan, 'KER');
                    const kernelRow = findRow(dataBulanan, 'KERNEL LOSSES');
                    window._rendemenCharts['chartKerKernelM'] = new Chart(ctxKerKernelM, {
                        type: 'line',
                        data: {
                            labels: bulanLabels,
                            datasets: [
                                {
                                    label: 'KER (%)',
                                    data: extractM(kerRow),
                                    borderColor: '#2563eb',
                                    backgroundColor: '#2563eb',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 4,
                                    yAxisID: 'y'
                                },
                                {
                                    label: 'Kernel Losses (%)',
                                    data: extractM(kernelRow),
                                    borderColor: '#d97706',
                                    backgroundColor: '#d97706',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 4,
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            scales: {
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    title: { display: true, text: 'KER (%)', color: '#2563eb', font: { weight: 'bold', size: 11 } }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    title: { display: true, text: 'Kernel Losses (%)', color: '#d97706', font: { weight: 'bold', size: 11 } },
                                    grid: { drawOnChartArea: false }
                                }
                            }
                        }
                    });
                }
            } catch (err) { console.error('Error chartKerKernelM:', err); }

            // 3. Chart Mutu Buah Stacked Bar (Bulanan)
            try {
                const ctxMutuM = document.getElementById('chartMutuM');
                if (ctxMutuM) {
                    if (window._rendemenCharts['chartMutuM']) {
                        window._rendemenCharts['chartMutuM'].destroy();
                    }
                    const mentahRow = findRow(dataBulanan, 'MENTAH');
                    const matangRow = findRow(dataBulanan, 'MATANG');
                    const janjangRow = findRow(dataBulanan, 'JANJANG KOSONG');

                    const buildMutuDatasets = (extraRowName) => {
                        const datasets = [
                            {
                                label: 'Mentah (%)',
                                data: extractM(mentahRow),
                                backgroundColor: '#f59e0b',
                                stack: 'mutu'
                            },
                            {
                                label: 'Matang (%)',
                                data: extractM(matangRow),
                                backgroundColor: '#10b981',
                                stack: 'mutu'
                            },
                            {
                                label: 'Janjang Kosong (%)',
                                data: extractM(janjangRow),
                                backgroundColor: '#6b7280',
                                stack: 'mutu'
                            }
                        ];

                        if (extraRowName) {
                            const extraRow = findRow(dataBulanan, extraRowName);
                            if (extraRow) {
                                datasets.push({
                                    type: 'line',
                                    label: extraRowName + ' (%)',
                                    data: extractM(extraRow),
                                    borderColor: '#dc2626',
                                    backgroundColor: '#dc2626',
                                    borderWidth: 2,
                                    tension: 0,
                                    pointRadius: 4,
                                    yAxisID: 'y'
                                });
                            }
                        }
                        return datasets;
                    };

                    const extraSelect = document.getElementById('mutuExtraSelectM');
                    const currentExtra = extraSelect ? extraSelect.value : '';

                    window._rendemenCharts['chartMutuM'] = new Chart(ctxMutuM, {
                        type: 'bar',
                        data: {
                            labels: bulanLabels,
                            datasets: buildMutuDatasets(currentExtra)
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { stacked: true },
                                y: { stacked: true, title: { display: true, text: 'Persentase (%)' } }
                            }
                        }
                    });

                    if (extraSelect && !extraSelect.dataset.listenerAttached) {
                        extraSelect.dataset.listenerAttached = 'true';
                        extraSelect.addEventListener('change', function(e) {
                            if (window._rendemenCharts['chartMutuM']) {
                                window._rendemenCharts['chartMutuM'].data.datasets = buildMutuDatasets(e.target.value);
                                window._rendemenCharts['chartMutuM'].update();
                            }
                        });
                    }
                }
            } catch (err) { console.error('Error chartMutuM:', err); }
        }

        function renderHarianCharts() {
            // 4. Chart OER vs Oil Losses (Harian)
            try {
                const ctxOerOilD = document.getElementById('chartOerOilD');
                if (ctxOerOilD) {
                    if (window._rendemenCharts['chartOerOilD']) {
                        window._rendemenCharts['chartOerOilD'].destroy();
                    }
                    const oerRowD = findRow(dataHarian, 'OER');
                    const oilRowD = findRow(dataHarian, 'OIL LOSSES');
                    window._rendemenCharts['chartOerOilD'] = new Chart(ctxOerOilD, {
                        type: 'line',
                        data: {
                            labels: dayLabels,
                            datasets: [
                                {
                                    label: 'OER (%)',
                                    data: extractD(oerRowD),
                                    borderColor: '#12544F',
                                    backgroundColor: '#12544F',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 3,
                                    yAxisID: 'y'
                                },
                                {
                                    label: 'Oil Losses (%)',
                                    data: extractD(oilRowD),
                                    borderColor: '#e11d48',
                                    backgroundColor: '#e11d48',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 3,
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            scales: {
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    title: { display: true, text: 'OER (%)', color: '#12544F', font: { weight: 'bold', size: 11 } }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    title: { display: true, text: 'Oil Losses (%)', color: '#e11d48', font: { weight: 'bold', size: 11 } },
                                    grid: { drawOnChartArea: false }
                                }
                            }
                        }
                    });
                }
            } catch (err) { console.error('Error chartOerOilD:', err); }

            // 5. Chart KER vs Kernel Losses (Harian)
            try {
                const ctxKerKernelD = document.getElementById('chartKerKernelD');
                if (ctxKerKernelD) {
                    if (window._rendemenCharts['chartKerKernelD']) {
                        window._rendemenCharts['chartKerKernelD'].destroy();
                    }
                    const kerRowD = findRow(dataHarian, 'KER');
                    const kernelRowD = findRow(dataHarian, 'KERNEL LOSSES');
                    window._rendemenCharts['chartKerKernelD'] = new Chart(ctxKerKernelD, {
                        type: 'line',
                        data: {
                            labels: dayLabels,
                            datasets: [
                                {
                                    label: 'KER (%)',
                                    data: extractD(kerRowD),
                                    borderColor: '#2563eb',
                                    backgroundColor: '#2563eb',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 3,
                                    yAxisID: 'y'
                                },
                                {
                                    label: 'Kernel Losses (%)',
                                    data: extractD(kernelRowD),
                                    borderColor: '#d97706',
                                    backgroundColor: '#d97706',
                                    borderWidth: 2.5,
                                    tension: 0,
                                    pointRadius: 3,
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            scales: {
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    title: { display: true, text: 'KER (%)', color: '#2563eb', font: { weight: 'bold', size: 11 } }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    title: { display: true, text: 'Kernel Losses (%)', color: '#d97706', font: { weight: 'bold', size: 11 } },
                                    grid: { drawOnChartArea: false }
                                }
                            }
                        }
                    });
                }
            } catch (err) { console.error('Error chartKerKernelD:', err); }

            // 6. Chart Mutu Buah Stacked Bar (Harian)
            try {
                const ctxMutuD = document.getElementById('chartMutuD');
                if (ctxMutuD) {
                    if (window._rendemenCharts['chartMutuD']) {
                        window._rendemenCharts['chartMutuD'].destroy();
                    }
                    const mentahRowD = findRow(dataHarian, 'MENTAH');
                    const matangRowD = findRow(dataHarian, 'MATANG');
                    const janjangRowD = findRow(dataHarian, 'JANJANG KOSONG');

                    const buildMutuDatasetsD = (extraRowName) => {
                        const datasets = [
                            {
                                label: 'Mentah (%)',
                                data: extractD(mentahRowD),
                                backgroundColor: '#f59e0b',
                                stack: 'mutu'
                            },
                            {
                                label: 'Matang (%)',
                                data: extractD(matangRowD),
                                backgroundColor: '#10b981',
                                stack: 'mutu'
                            },
                            {
                                label: 'Janjang Kosong (%)',
                                data: extractD(janjangRowD),
                                backgroundColor: '#6b7280',
                                stack: 'mutu'
                            }
                        ];

                        if (extraRowName) {
                            const extraRowD = findRow(dataHarian, extraRowName);
                            if (extraRowD) {
                                datasets.push({
                                    type: 'line',
                                    label: extraRowName + ' (%)',
                                    data: extractD(extraRowD),
                                    borderColor: '#dc2626',
                                    backgroundColor: '#dc2626',
                                    borderWidth: 2,
                                    tension: 0,
                                    pointRadius: 3,
                                    yAxisID: 'y'
                                });
                            }
                        }
                        return datasets;
                    };

                    const extraSelectD = document.getElementById('mutuExtraSelectD');
                    const currentExtraD = extraSelectD ? extraSelectD.value : '';

                    window._rendemenCharts['chartMutuD'] = new Chart(ctxMutuD, {
                        type: 'bar',
                        data: {
                            labels: dayLabels,
                            datasets: buildMutuDatasetsD(currentExtraD)
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { stacked: true },
                                y: { stacked: true, title: { display: true, text: 'Persentase (%)' } }
                            }
                        }
                    });

                    if (extraSelectD && !extraSelectD.dataset.listenerAttached) {
                        extraSelectD.dataset.listenerAttached = 'true';
                        extraSelectD.addEventListener('change', function(e) {
                            if (window._rendemenCharts['chartMutuD']) {
                                window._rendemenCharts['chartMutuD'].data.datasets = buildMutuDatasetsD(e.target.value);
                                window._rendemenCharts['chartMutuD'].update();
                            }
                        });
                    }
                }
            } catch (err) { console.error('Error chartMutuD:', err); }
        }

        /**
         * Tunggu sampai canvas element (atau parent-nya) benar-benar punya lebar (> 0),
         * lalu jalankan callback. Ini menghindari chart dibuat saat display:none.
         */
        function waitUntilVisible(canvasId, callback, maxMs = 2000) {
            const start = Date.now();
            function check() {
                const el = document.getElementById(canvasId);
                // Cek lebar parent (div.h-64) bukan canvas-nya langsung
                const checkEl = (el && el.parentElement) ? el.parentElement : el;
                if (checkEl && checkEl.offsetWidth > 0) {
                    callback();
                } else if (Date.now() - start < maxMs) {
                    requestAnimationFrame(check);
                } else {
                    // Fallback: tetap render walaupun dimensi belum terdeteksi
                    if (el) callback();
                }
            }
            requestAnimationFrame(check);
        }

        // Active tab rendering helper
        window.switchAndRenderTab = function(tabName) {
            if (tabName === 'harian') {
                // Tunggu harian section benar-benar visible, baru buat chart
                waitUntilVisible('chartOerOilD', function() {
                    renderHarianCharts();
                    // Resize sekali lagi setelah paint untuk memastikan ukuran benar
                    requestAnimationFrame(function() {
                        ['chartOerOilD', 'chartKerKernelD', 'chartMutuD'].forEach(function(id) {
                            var c = window._rendemenCharts[id];
                            if (c) { try { c.resize(); } catch(e){} }
                        });
                    });
                });
            } else {
                waitUntilVisible('chartOerOilM', function() {
                    renderBulananCharts();
                    requestAnimationFrame(function() {
                        ['chartOerOilM', 'chartKerKernelM', 'chartMutuM'].forEach(function(id) {
                            var c = window._rendemenCharts[id];
                            if (c) { try { c.resize(); } catch(e){} }
                        });
                    });
                });
            }
        };

        // Initialize default tab charts once loaded
        function tryInitCharts() {
            if (typeof Chart === 'undefined') {
                setTimeout(tryInitCharts, 50);
                return;
            }
            // Tunggu canvas bulanan benar-benar visible sebelum render
            waitUntilVisible('chartOerOilM', function() {
                renderBulananCharts();
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', tryInitCharts);
        } else {
            tryInitCharts();
        }
    </script>

    <!-- Global Copy Handler Script -->
    <script>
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
            const filename = (node.id ? node.id.replace(/^chart-?|^rendemen-?/, 'rendemen-') : 'gambar-rendemen') + '.png';

            const blobPromise = (async () => {
                return await renderTargetToBlob(node);
            })();

            copyImageBlob(blobPromise, filename, 'Gambar Tersalin');
        }

        function copyChart(canvas, title) {
            if (!canvas) return;

            const slug = (title ? title.toLowerCase().replace(/[^a-z0-9]+/g, '-') : 'grafik-rendemen').replace(/^-+|-+$/g, '');
            const filename = (slug || 'grafik-rendemen') + '.png';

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
