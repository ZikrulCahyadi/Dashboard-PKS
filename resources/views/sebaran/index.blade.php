<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Sebaran Bulanan
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Perbandingan kinerja antar tahun 2023 - 2026 (Sumber: File LHP Sheet Prod_M)</p>
            </div>

        </div>
    </x-slot>

    <div class="space-y-6" id="sebaran-section">
        <!-- 10 Blok Tab / Dropdown Selector -->
        <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm" data-no-capture="true">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Pilih Indikator (10 Blok):</span>
                <!-- Dropdown on small screens -->
                <div class="block sm:hidden">
                    <select onchange="window.location.href='{{ route('sebaran.index') }}?blok=' + this.value" class="w-full text-xs border-gray-300 rounded-lg py-2 bg-white">
                        @foreach($indikatorList as $k => $label)
                            <option value="{{ $k }}" {{ $selectedKey === $k ? 'selected' : '' }}>{{ $loop->iteration }}. {{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Scrollable Tabs on Desktop -->
            <div class="hidden sm:flex flex-wrap gap-1.5 mt-3 pt-3 border-t border-gray-100">
                @foreach($indikatorList as $k => $label)
                    <a href="{{ route('sebaran.index', ['blok' => $k]) }}" 
                       class="px-3 py-1.5 text-xs rounded-lg transition-all {{ $selectedKey === $k ? 'bg-[#12544F] text-white font-bold shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium' }}">
                        {{ $loop->iteration }}. {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        @if($rows->isEmpty())
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                Data Sebaran Bulanan belum tersedia. Silakan upload file LHP pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
            </div>
        @else

        @php
            $rawLabel = $indikatorList[$selectedKey] ?? '';
            preg_match('/\((.*?)\)/', $rawLabel, $matches);
            $satuan = $matches[1] ?? 'Nilai';

            $row2026 = $rows->firstWhere('tahun_label', '2026');
            $rowAng = $rows->first(fn($r) => $r->is_anggaran || str_contains($r->tahun_label, 'Anggaran'));
            $row2025 = $rows->firstWhere('tahun_label', '2025');

            $calcAvg = function($row) {
                if (!$row) return null;
                $vals = [];
                for ($m = 1; $m <= 12; $m++) {
                    $v = $row->{"m{$m}"};
                    if ($v !== null && $v !== '') {
                        $vals[] = (float)$v;
                    }
                }
                return count($vals) > 0 ? (array_sum($vals) / count($vals)) : null;
            };

            $avg2026 = $calcAvg($row2026);
            $avgAng = $calcAvg($rowAng);
            $avg2025 = $calcAvg($row2025);

            $ach2026 = ($avg2026 !== null && $avgAng !== null && $avgAng > 0) ? (($avg2026 / $avgAng) * 100) : null;
            $yoyGrowth = ($selectedKey !== 'solar' && $avg2026 !== null && $avg2025 !== null && $avg2025 > 0) ? ((($avg2026 - $avg2025) / $avg2025) * 100) : null;
        @endphp

        @if($selectedKey === 'solar')
        <!-- Alert Catatan Khusus Pemakaian Solar (Solusi 1 Aktif) -->
        <div class="bg-emerald-50/90 border border-emerald-200/90 rounded-xl p-4 flex items-start gap-3 text-emerald-950 shadow-2xs">
            <div class="p-1.5 bg-emerald-100 rounded-lg text-emerald-800 shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="text-xs space-y-1">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-emerald-950 text-sm">Mode Fokus Realisasi 2026 Aktif</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-200 text-emerald-900">Solusi Proporsional</span>
                </div>
                <p class="leading-relaxed text-emerald-900">
                    Grafik otomatis difokuskan pada <strong>Realisasi 2026 (Liter)</strong> agar skala visual batang proporsional dan tidak terdistorsi oleh data historis 2023–2025 (yang di file Excel aslinya masih tercatat dalam HM Genset).
                </p>
                <p class="leading-relaxed text-emerald-800">
                    Data historis lengkap tetap dapat Anda lihat pada tabel di bawah, atau tekan tombol <span class="font-semibold text-gray-800 bg-white px-1.5 py-0.5 rounded border border-emerald-300">Semua Tahun</span> di atas grafik jika ingin menampilkan semua batang.
                </p>
            </div>
        </div>
        @endif

        <!-- Ringkasan Kinerja Utama 2026 vs Target & YoY -->
        @if($avg2026 !== null || $avgAng !== null)
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- Rata-rata 2026 YTD -->
            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-emerald-100 shadow-2xs flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider block">Rata-rata 2026 (YTD)</span>
                    <div class="mt-1 flex items-baseline gap-1.5 flex-wrap">
                        <span class="text-xl sm:text-2xl font-extrabold text-[#12544F]">
                            {{ $avg2026 !== null ? number_format($avg2026, 2, ',', '.') : '-' }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500">{{ $satuan }}</span>
                    </div>
                </div>
                <span class="text-[10px] text-gray-400 mt-1 block">Realisasi tahun berjalan</span>
            </div>

            <!-- Target 2026 -->
            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-gray-200/80 shadow-2xs flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider block">Target 2026</span>
                    <div class="mt-1 flex items-baseline gap-1.5 flex-wrap">
                        <span class="text-xl sm:text-2xl font-extrabold text-rose-600">
                            {{ $avgAng !== null ? number_format($avgAng, 2, ',', '.') : '-' }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500">{{ $satuan }}</span>
                    </div>
                </div>
                <span class="text-[10px] text-gray-400 mt-1 block leading-tight">{{ $avgAng !== null ? 'Anggaran tahun 2026' : 'Belum dianggarkan di file Excel' }}</span>
            </div>

            <!-- Pencapaian vs Target -->
            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-gray-200/80 shadow-2xs flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider block">Pencapaian vs Target</span>
                    <div class="mt-1 flex items-center gap-2 flex-wrap">
                        <span class="text-xl sm:text-2xl font-extrabold {{ $ach2026 >= 100 ? 'text-emerald-600' : ($ach2026 >= 90 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $ach2026 !== null ? number_format($ach2026, 2, ',', '.') . '%' : '-' }}
                        </span>
                        @if($ach2026 !== null)
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $ach2026 >= 100 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($ach2026 >= 90 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ $ach2026 >= 100 ? 'Tercapai' : ($ach2026 >= 90 ? 'Waspada' : 'Di Bawah') }}
                            </span>
                        @endif
                    </div>
                </div>
                <span class="text-[10px] text-gray-400 mt-1 block">YTD vs Anggaran</span>
            </div>

            <!-- Pertumbuhan YoY vs 2025 -->
            <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-gray-200/80 shadow-2xs flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider block">Pertumbuhan YoY vs 2025</span>
                    <div class="mt-1 flex items-center gap-2 flex-wrap">
                        @if($yoyGrowth !== null)
                            <span class="text-xl sm:text-2xl font-extrabold {{ $yoyGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ ($yoyGrowth >= 0 ? '+' : '') . number_format($yoyGrowth, 2, ',', '.') }}%
                            </span>
                        @else
                            <span class="text-xl sm:text-2xl font-extrabold text-gray-400 font-mono">-</span>
                        @endif

                        @if($selectedKey === 'solar')
                            <span class="text-[10px] font-bold text-slate-700 bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded whitespace-nowrap" title="Data 2025 di Excel berupa HM Genset, belum setara liter">
                                Tidak Diperbandingkan
                            </span>
                        @endif
                    </div>
                </div>
                <span class="text-[10px] text-gray-400 mt-1 block leading-tight">
                    @if($selectedKey === 'solar')
                        Data liter 2025 belum ada di file (tercatat HM)
                    @else
                        {{ $avg2025 !== null ? 'Avg 2025: ' . number_format($avg2025, 2, ',', '.') . ' ' . $satuan : 'Dibandingkan tahun lalu' }}
                    @endif
                </span>
            </div>
        </div>
        @endif

        <!-- Grafik Batang Komparasi Bulanan + Garis Target -->
        <div class="bg-white p-4 sm:p-6 rounded-xl border border-gray-200/80 shadow-sm relative group w-full max-w-full min-w-0 overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between pb-3 border-b border-gray-100 gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-[#12544F] inline-block"></span>
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">
                            Grafik Batang Komparasi Bulanan: {{ $indikatorList[$selectedKey] }}
                        </h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Batang tahun 2023–2026 berdampingan per bulan vs Garis Target Anggaran 2026 (putus-putus merah).
                    </p>
                </div>

                <div class="flex items-center flex-wrap gap-2">
                    <!-- Preset Filter Buttons (2 Opsi: Semua Tahun & Fokus 2026 vs Target) -->
                    <div class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-0.5 text-xs">
                        <button type="button" id="btnPresetAll" onclick="setChartPreset('all')" 
                            class="px-3 py-1.5 rounded-md transition {{ $selectedKey === 'solar' ? 'font-medium text-gray-600 hover:text-gray-900' : 'font-semibold text-white bg-[#12544F] shadow-xs' }}">
                            Semua Tahun
                        </button>
                        <button type="button" id="btnPresetCurrent" onclick="setChartPreset('current')" 
                            class="px-3 py-1.5 rounded-md transition {{ $selectedKey === 'solar' ? 'font-semibold text-white bg-[#12544F] shadow-xs' : 'font-medium text-gray-600 hover:text-gray-900' }}">
                            Fokus 2026 vs Target
                        </button>
                    </div>

                    <!-- Copy Chart Button -->
                    <button data-copy="chart" data-target="#chartSebaran" data-chart-title="{{ $indikatorList[$selectedKey] }}" data-no-capture="true" class="p-1.5 rounded-lg border border-gray-200 text-gray-500 hover:text-[#12544F] hover:bg-gray-50 transition" title="Salin Grafik">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Custom Interactive Legend Pills -->
            <div id="chartLegendContainer" class="flex items-center flex-wrap gap-2 my-3 py-2 px-3 bg-gray-50/70 rounded-lg border border-gray-100 text-xs">
                <!-- Dynamically generated clickable legend chips -->
            </div>

            <!-- Chart Canvas Container -->
            <div id="chartSebaranContainer" class="relative w-full h-[380px] sm:h-[420px] min-w-0" style="width: 100%; min-width: 0; max-width: 100%;">
                <canvas id="chartSebaran" style="display: block; width: 100%; height: 100%;"></canvas>
            </div>

            <!-- Footnote -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between text-[11px] text-gray-400 italic mt-3 pt-2 border-t border-gray-100 gap-1">
                <span>* Satuan: <strong class="font-semibold text-gray-600 not-italic">{{ $satuan }}</strong></span>
                <span>* Data historis sesuai file Excel; periksa konsistensi satuan antar tahun.</span>
            </div>
        </div>

        <!-- Tabel di bawah grafik: 5 Baris Tahun x 12 Bulan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-3 bg-[#12544F] flex justify-between items-center">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">
                    Tabel Historis Bulanan: {{ $indikatorList[$selectedKey] }}
                </h3>
            </div>
            @if($selectedKey === 'solar')
                <div class="px-4 py-2.5 bg-amber-50 border-b border-amber-200/80 text-xs text-amber-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Keterangan Satuan:</strong> Baris tahun 2023–2025 pada file Excel sumber tercatat dalam <em>Hour Meter (HM Genset)</em>, sedangkan baris 2026 tercatat dalam <em>Liter Konsumsi BBM</em>.</span>
                </div>
            @endif
            <div class="overflow-x-auto">
                <table id="tabel-sebaran" class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left font-bold text-white uppercase tracking-wider sticky left-0 bg-[#12544F] z-10 w-44">Tahun</th>
                            @for($m = 1; $m <= 12; $m++)
                                <th class="px-3 py-3 text-right font-bold text-white uppercase tracking-wider">{{ $bulanNames[$m] }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rows as $idx => $r)
                            @php
                                $isAng = $r->is_anggaran;
                            @endphp
                            <tr class="{{ $isAng ? 'bg-amber-50/70 font-semibold text-amber-900' : ($idx % 2 == 0 ? 'bg-white' : 'bg-green-50/40') }} hover:bg-green-100/70 transition-colors">
                                <td class="px-4 py-2.5 font-bold whitespace-nowrap sticky left-0 {{ $isAng ? 'bg-amber-100/80 text-amber-900' : ($idx % 2 == 0 ? 'bg-white text-gray-900' : 'bg-[#f4f8f6] text-gray-900') }} z-10">
                                    {{ $r->tahun_label }}
                                    @if($selectedKey === 'solar')
                                        @if(in_array($r->tahun_label, ['2023', '2024', '2025']))
                                            <span class="ml-1.5 text-[10px] font-semibold text-amber-800 bg-amber-100 border border-amber-200 px-1 py-0.5 rounded">HM</span>
                                        @elseif($r->tahun_label === '2026')
                                            <span class="ml-1.5 text-[10px] font-semibold text-emerald-800 bg-emerald-100 border border-emerald-200 px-1 py-0.5 rounded">Liter</span>
                                        @endif
                                    @endif
                                </td>
                                @for($m = 1; $m <= 12; $m++)
                                    @php
                                        $val = $r->{"m{$m}"};
                                    @endphp
                                    <td class="px-3 py-2.5 text-right font-medium whitespace-nowrap {{ $val === null ? 'text-gray-400' : 'text-gray-900' }}">
                                        {{ $val !== null ? number_format($val, 2, ',', '.') : '-' }}
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @endif
    </div>

    <!-- Script Chart.js Sebaran (Combo: Grouped Bar + Target Line) -->
    <script>
        let sebaranChartInstance = null;
        let masterSebaranDatasets = [];

        window.setChartPreset = function(preset) {
            if (!sebaranChartInstance || !masterSebaranDatasets || masterSebaranDatasets.length === 0) return;

            const btnAll = document.getElementById('btnPresetAll');
            const btnCurrent = document.getElementById('btnPresetCurrent');

            const resetBtn = (btn) => {
                if (!btn) return;
                btn.className = 'px-3 py-1.5 rounded-md font-medium text-gray-600 hover:text-gray-900 transition';
            };
            const activeBtn = (btn) => {
                if (!btn) return;
                btn.className = 'px-3 py-1.5 rounded-md font-semibold text-white bg-[#12544F] shadow-xs transition';
            };

            resetBtn(btnAll);
            resetBtn(btnCurrent);

            if (preset === 'current') {
                activeBtn(btnCurrent);
                // Hanya tampilkan dataset 2026 dan 2026 Anggaran
                sebaranChartInstance.data.datasets = masterSebaranDatasets.filter(ds => {
                    const l = String(ds.label || '');
                    return l.indexOf('2026') !== -1;
                });
            } else {
                activeBtn(btnAll);
                // Tampilkan semua dataset (2023, 2024, 2025, 2026, 2026 Anggaran)
                sebaranChartInstance.data.datasets = [...masterSebaranDatasets];
            }

            sebaranChartInstance.update();
            if (typeof window.updateLegendButtons === 'function') {
                window.updateLegendButtons();
            }
        };

        window.updateLegendButtons = function() {
            if (!sebaranChartInstance) return;
            const container = document.getElementById('chartLegendContainer');
            if (!container) return;

            const currentLabels = sebaranChartInstance.data.datasets.map(ds => String(ds.label || ''));
            const buttons = container.querySelectorAll('button[data-dataset-label]');
            buttons.forEach(btn => {
                const label = btn.dataset.datasetLabel;
                const isVisible = currentLabels.includes(label);
                if (isVisible) {
                    btn.classList.remove('opacity-30', 'line-through', 'grayscale');
                    btn.classList.add('opacity-100');
                } else {
                    btn.classList.remove('opacity-100');
                    btn.classList.add('opacity-30', 'line-through', 'grayscale');
                }
            });
        };

        function initSebaranChart() {
            try {
                const rowsData = @json($rows);
                const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const ctx = document.getElementById('chartSebaran');
                if (!ctx || rowsData.length === 0) return;

                const satuan = @json($satuan ?? "Nilai");

                // Konfigurasi Grouped Bar + Line Target:
                // 2026: Batang Hijau Pabrik Utama (#12544F)
                // 2025: Batang Amber (#F59E0B)
                // 2024: Batang Biru (#60A5FA)
                // 2023: Batang Abu-abu Slate (#94A3B8)
                // 2026 Anggaran: Garis Putus-putus Merah/Rose (#E11D48) di atas batang
                const configMap = {
                    '2026': {
                        type: 'bar',
                        color: '#12544F',
                        borderColor: '#0B3834',
                        borderWidth: 1.5,
                        borderRadius: 4,
                        order: 2
                    },
                    '2026 Anggaran': {
                        type: 'line',
                        color: '#E11D48',
                        borderColor: '#E11D48',
                        borderWidth: 2.5,
                        borderDash: [6, 4],
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#E11D48',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        order: 1 // garis target digambar di lapisan paling atas
                    },
                    '2025': {
                        type: 'bar',
                        color: '#F59E0B',
                        borderColor: '#D97706',
                        borderWidth: 1,
                        borderRadius: 4,
                        order: 3
                    },
                    '2024': {
                        type: 'bar',
                        color: '#60A5FA',
                        borderColor: '#3B82F6',
                        borderWidth: 1,
                        borderRadius: 4,
                        order: 4
                    },
                    '2023': {
                        type: 'bar',
                        color: '#94A3B8',
                        borderColor: '#64748B',
                        borderWidth: 1,
                        borderRadius: 4,
                        order: 5
                    }
                };

                const datasets = rowsData.map((r) => {
                    const dataPoints = [];
                    for(let m = 1; m <= 12; m++) {
                        const v = r['m' + m];
                        dataPoints.push(v !== null && v !== undefined && v !== '' ? parseFloat(v) : null);
                    }

                    const isAnggaran = r.is_anggaran || r.tahun_label.includes('Anggaran');
                    const conf = configMap[r.tahun_label] || {
                        type: isAnggaran ? 'line' : 'bar',
                        color: isAnggaran ? '#E11D48' : '#64748B',
                        borderColor: isAnggaran ? '#E11D48' : '#475569',
                        borderWidth: isAnggaran ? 2.5 : 1,
                        borderRadius: isAnggaran ? 0 : 4,
                        borderDash: isAnggaran ? [6, 4] : [],
                        pointRadius: isAnggaran ? 4 : 0,
                        order: isAnggaran ? 1 : 6
                    };

                    const ds = {
                        type: conf.type,
                        label: r.tahun_label,
                        data: dataPoints,
                        backgroundColor: conf.color,
                        borderColor: conf.borderColor,
                        borderWidth: conf.borderWidth,
                        borderRadius: conf.borderRadius || 0,
                        order: conf.order
                    };

                    if (conf.type === 'line') {
                        ds.borderDash = conf.borderDash;
                        ds.pointRadius = conf.pointRadius;
                        ds.pointHoverRadius = conf.pointHoverRadius;
                        ds.pointBackgroundColor = conf.pointBackgroundColor;
                        ds.pointBorderColor = conf.pointBorderColor;
                        ds.pointBorderWidth = conf.pointBorderWidth;
                        ds.fill = false;
                        ds.tension = 0.2;
                    }

                    return ds;
                });

                masterSebaranDatasets = datasets;

                sebaranChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: bulanLabels,
                        datasets: [...masterSebaranDatasets]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        resizeDelay: 0,
                        categoryPercentage: 0.8,
                        barPercentage: 0.85,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false,
                                backgroundColor: 'rgba(15, 23, 42, 0.94)',
                                titleColor: '#ffffff',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyColor: '#f1f5f9',
                                bodyFont: { size: 12 },
                                borderColor: 'rgba(255, 255, 255, 0.15)',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                usePointStyle: true,
                                callbacks: {
                                    title: function(items) {
                                        if (!items || items.length === 0) return '';
                                        return 'Bulan: ' + items[0].label;
                                    },
                                    label: function(ctx) {
                                        const val = (ctx.parsed && ctx.parsed.y !== null && ctx.parsed.y !== undefined) ? ctx.parsed.y : ctx.raw;
                                        if (val === null || val === undefined || isNaN(val)) return '';
                                        const ds = ctx.dataset.label || '';
                                        const is2026 = ds === '2026';
                                        const prefix = is2026 ? ' 🟢 ' : (ds.includes('Anggaran') ? ' 🎯 ' : ' ◽ ');
                                        const fmtVal = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                                        return prefix + ds + ': ' + fmtVal + ' ' + satuan;
                                    },
                                    afterBody: function(items) {
                                        if (!items || items.length === 0) return '';
                                        let r2026 = null;
                                        let rAng = null;
                                        items.forEach(it => {
                                             const label = it.dataset.label;
                                             const v = it.parsed.y;
                                             if (label === '2026') r2026 = v;
                                             if (label.includes('Anggaran')) rAng = v;
                                         });

                                         if (r2026 !== null && rAng !== null && rAng > 0) {
                                             const ach = (r2026 / rAng) * 100;
                                             const status = ach >= 100 ? '✅ Tercapai' : (ach >= 90 ? '⚠️ Waspada' : '❌ Di Bawah');
                                             return '\n🎯 Pencapaian 2026: ' + ach.toFixed(2) + '% (' + status + ')';
                                         }
                                         return '';
                                     }
                                }
                            }
                        },
                        scales: {
                            y: {
                                grid: {
                                    color: 'rgba(241, 245, 249, 1)',
                                    drawBorder: false
                                },
                                title: {
                                    display: true,
                                    text: satuan,
                                    color: '#475569',
                                    font: { weight: 'bold', size: 11 }
                                },
                                ticks: {
                                    color: '#64748b',
                                    font: { size: 11 },
                                    callback: function(value) {
                                        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(value);
                                    }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#475569',
                                    font: { weight: '600', size: 11 }
                                }
                            }
                        }
                    }
                });

                // Render Custom Interactive Legend Chips
                const legendContainer = document.getElementById('chartLegendContainer');
                if (legendContainer) {
                    legendContainer.innerHTML = '<span class="text-gray-500 font-semibold mr-1">Filter Tahun:</span>';
                    masterSebaranDatasets.forEach((ds) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.dataset.datasetLabel = ds.label;
                        btn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border transition-all cursor-pointer bg-white shadow-2xs hover:shadow-xs';
                        
                        const isLineTarget = ds.type === 'line';
                        const swatch = isLineTarget 
                            ? `<span class="w-3.5 h-0.5 border-b-2 border-dashed inline-block" style="border-color:${ds.borderColor}"></span>`
                            : `<span class="w-2.5 h-2.5 rounded-xs inline-block" style="background-color:${ds.backgroundColor}"></span>`;

                        btn.innerHTML = `${swatch} <span style="color:#1e293b">${ds.label}</span>`;
                        btn.style.borderColor = (isLineTarget ? ds.borderColor : ds.backgroundColor) + '60';

                        btn.addEventListener('click', function() {
                            const currentLabels = sebaranChartInstance.data.datasets.map(d => String(d.label || ''));
                            if (currentLabels.includes(ds.label)) {
                                sebaranChartInstance.data.datasets = sebaranChartInstance.data.datasets.filter(d => d.label !== ds.label);
                            } else {
                                sebaranChartInstance.data.datasets.push(ds);
                                // Urutkan sesuai master
                                sebaranChartInstance.data.datasets.sort((a, b) => {
                                    return masterSebaranDatasets.indexOf(a) - masterSebaranDatasets.indexOf(b);
                                });
                            }
                            sebaranChartInstance.update();
                            updateLegendButtons();
                        });

                        legendContainer.appendChild(btn);
                    });
                }

                // Jika indikator solar, otomatis aktifkan preset 2026 agar skala grafik proporsional
                if (@json($selectedKey) === 'solar') {
                    window.setChartPreset('current');
                } else {
                    if (typeof window.updateLegendButtons === 'function') {
                        window.updateLegendButtons();
                    }
                }

                // Fungsi resize yang kuat dan responsif langsung saat layar diubah ukuran (setengah layar <-> layar penuh)
                function triggerResponsiveResize() {
                    if (!sebaranChartInstance) return;
                    const chartBox = document.getElementById('chartSebaranContainer');
                    if (chartBox) {
                        const targetWidth = chartBox.clientWidth || chartBox.getBoundingClientRect().width;
                        const targetHeight = chartBox.clientHeight || 400;
                        if (targetWidth > 50) {
                            ctx.style.width = targetWidth + 'px';
                            sebaranChartInstance.resize(targetWidth, targetHeight);
                            sebaranChartInstance.update('none');
                        }
                    } else {
                        sebaranChartInstance.resize();
                    }
                }

                // ResizeObserver pada chart container & window & main element
                const chartBox = document.getElementById('chartSebaranContainer');
                if (window.ResizeObserver && chartBox) {
                    const ro = new ResizeObserver((entries) => {
                        for (let entry of entries) {
                            if (entry.contentRect && entry.contentRect.width > 50) {
                                if (sebaranChartInstance) {
                                    sebaranChartInstance.resize(entry.contentRect.width, chartBox.clientHeight || 400);
                                    sebaranChartInstance.update('none');
                                }
                            }
                        }
                    });
                    ro.observe(chartBox);
                    
                    const mainElem = document.querySelector('main');
                    if (mainElem) ro.observe(mainElem);
                }

                // Window resize & orientation change & fullscreenchange
                window.addEventListener('resize', triggerResponsiveResize);
                window.addEventListener('orientationchange', () => setTimeout(triggerResponsiveResize, 100));
                document.addEventListener('fullscreenchange', () => setTimeout(triggerResponsiveResize, 50));

                // Polling safety check: jika lebar canvas tidak sama dengan lebar container, sinkronkan otomatis
                let lastObservedWidth = 0;
                setInterval(() => {
                    if (!sebaranChartInstance) return;
                    const cBox = document.getElementById('chartSebaranContainer');
                    if (cBox) {
                        const curW = cBox.clientWidth;
                        if (curW > 50 && Math.abs(curW - lastObservedWidth) > 5) {
                            lastObservedWidth = curW;
                            triggerResponsiveResize();
                        }
                    }
                }, 200);

                // Auto-fit initial load pass
                requestAnimationFrame(triggerResponsiveResize);
                setTimeout(triggerResponsiveResize, 100);
                setTimeout(triggerResponsiveResize, 300);
                setTimeout(triggerResponsiveResize, 600);
            } catch (err) {
                console.error('Error rendering chartSebaran:', err);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSebaranChart);
        } else {
            initSebaranChart();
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
            const filename = (node.id ? node.id.replace(/^chart-?|^sebaran-?/, 'sebaran-') : 'gambar-sebaran') + '.png';

            const blobPromise = (async () => {
                return await renderTargetToBlob(node);
            })();

            copyImageBlob(blobPromise, filename, 'Gambar Tersalin');
        }

        function copyChart(canvas, title) {
            if (!canvas) return;

            const slug = (title ? title.toLowerCase().replace(/[^a-z0-9]+/g, '-') : 'grafik-sebaran').replace(/^-+|-+$/g, '');
            const filename = (slug || 'grafik-sebaran') + '.png';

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
