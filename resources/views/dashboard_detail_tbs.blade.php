<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap sm:flex-nowrap">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('dashboard', ['tanggal' => $selectedDate]) }}" 
                   @click="if (localStorage.getItem('app_fullscreen') === 'true' && !document.fullscreenElement) { document.documentElement.requestFullscreen?.().catch(()=>{}); }"
                   class="text-gray-500 hover:text-gray-700 transition shrink-0" title="Kembali">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="font-bold text-lg sm:text-xl text-gray-800 leading-tight truncate">
                    {{ $data['title'] }}
                </h2>
            </div>
            <div class="shrink-0">
                <form method="GET" action="{{ route('dashboard.detail', ['kode' => $kode]) }}" class="flex items-center gap-2">
                    <input type="date" name="tanggal" value="{{ $selectedDate }}" class="text-xs sm:text-sm border-gray-300 rounded-lg shadow-sm py-1.5 px-2.5" onchange="this.form.submit()">
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-2 sm:py-4" x-data="tbsDashboard()">
        <div class="w-full space-y-6">
            
            <!-- Summary Header -->
            @php
                $sum = $data['summary'];
                $r = $sum['realisasi'];
                $a = $sum['anggaran'];
                $ach = $sum['achievement'];
                $selisih = ($r !== null && $a !== null) ? ($r - $a) : null;
            @endphp
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border p-4 text-center transition hover:shadow-md hover:-translate-y-1 duration-200">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Realisasi</div>
                    <div class="text-2xl font-black text-gray-900">{{ $r !== null ? number_format($r, 0, ',', '.') : '-' }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4 text-center transition hover:shadow-md hover:-translate-y-1 duration-200">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Anggaran</div>
                    <div class="text-2xl font-black text-gray-900">{{ $a !== null ? number_format($a, 0, ',', '.') : '-' }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4 text-center transition hover:shadow-md hover:-translate-y-1 duration-200">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Selisih</div>
                    <div class="text-2xl font-black {{ $selisih > 0 ? 'text-green-600' : ($selisih < 0 ? 'text-red-600' : 'text-gray-900') }}">
                        {{ $selisih !== null ? number_format($selisih, 0, ',', '.') : '-' }}
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4 text-center transition hover:shadow-md hover:-translate-y-1 duration-200">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Achievement</div>
                    <div class="text-2xl font-black text-gray-900">{{ $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-' }}</div>
                </div>
            </div>

            <!-- Alur TBS (Strip 4 Kotak) -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-md font-bold text-gray-800 uppercase">Alur TBS (Ton)</h3>
                    <!-- Toggle Alpine -->
                    <div class="flex bg-gray-100 rounded-lg p-1 border">
                        <button @click="mode = 'bulan_ini'" :class="mode === 'bulan_ini' ? 'bg-white shadow text-green-800' : 'text-gray-500'" class="px-4 py-1 text-sm font-semibold rounded-md transition">Bulan Ini</button>
                        <button @click="mode = 'sd_bulan_ini'" :class="mode === 'sd_bulan_ini' ? 'bg-white shadow text-green-800' : 'text-gray-500'" class="px-4 py-1 text-sm font-semibold rounded-md transition">s.d. Bulan Ini</button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 relative">
                    <!-- Lines connecting boxes (hidden on mobile) -->
                    <div class="hidden md:block absolute top-1/2 left-[12.5%] right-[12.5%] h-1 bg-green-200 -z-10 -translate-y-1/2"></div>
                    
                    <div class="bg-white border-2 border-green-600 rounded-lg p-4 text-center shadow-sm relative z-10">
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Stock Awal</div>
                        <div class="text-2xl font-black text-[#12544F]" x-text="formatNumber(alur.stock_awal)"></div>
                    </div>
                    
                    <div class="bg-white border-2 border-green-600 rounded-lg p-4 text-center shadow-sm relative z-10">
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Diterima</div>
                        <div class="text-2xl font-black text-[#12544F]" x-text="formatNumber(alur.diterima)"></div>
                    </div>

                    <div class="bg-white border-2 border-green-600 rounded-lg p-4 text-center shadow-sm relative z-10">
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Diolah</div>
                        <div class="text-2xl font-black text-[#12544F]" x-text="formatNumber(alur.diolah)"></div>
                    </div>

                    <div class="bg-white border-2 border-green-600 rounded-lg p-4 text-center shadow-sm relative z-10">
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Stock Akhir</div>
                        <div class="text-2xl font-black text-[#12544F]" x-text="formatNumber(alur.stock_akhir)"></div>
                    </div>
                </div>
            </div>

            <!-- Charts (Donut & Horizontal Bar) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Donut: Komposisi Asal -->
                <div class="bg-white rounded-xl shadow-sm border p-5 lg:col-span-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider text-center">Komposisi Asal TBS</h3>
                        <p class="text-xs text-gray-500 text-center mt-0.5">Berdasarkan Realisasi Kumulatif s.d. Bulan Ini</p>
                    </div>
                    <div class="relative w-full h-80 min-w-0 mt-3 flex items-center justify-center">
                        <canvas id="donutChart"></canvas>
                    </div>
                </div>

                <!-- Bar: Realisasi vs Target Anggaran per Asal -->
                <div class="bg-white rounded-xl shadow-sm border p-5 lg:col-span-2 flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Realisasi vs Target Anggaran (Ton)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Penerimaan per Asal TBS Kumulatif s.d. Bulan Ini</p>
                        </div>
                    </div>
                    <div class="relative w-full h-80 min-w-0 mt-2">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Tabel Lengkap -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-6 py-3 bg-[#12544F]">
                    <h3 class="text-sm font-bold text-white uppercase tracking-widest">Rincian TBS Proses</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-800 uppercase">Uraian</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Bulan Ini</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Ang Bulan Ini</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Real s.d Bulan Ini</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Ang s.d Bulan Ini</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Real vs Target (%)</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-800 uppercase">Ang Setahun</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($data['rincians'] as $rin)
                            @php
                                $isTotal = strpos(strtolower($rin->label), 'jumlah') !== false || strpos(strtolower($rin->label), 'tbs diolah') !== false || strpos(strtolower($rin->label), 'stock') !== false;
                                $isSustain = strpos(strtolower($rin->label), 'sustain') !== false;
                                
                                $ach = null;
                                if ($rin->anggaran > 0 && !$isSustain) {
                                    $ach = ($rin->realisasi / $rin->anggaran) * 100;
                                }

                                $achColor = 'text-gray-900';
                                if ($ach !== null) {
                                    if ($ach >= 100) $achColor = 'text-emerald-700 font-bold';
                                    elseif ($ach >= 90) $achColor = 'text-amber-700 font-bold';
                                    else $achColor = 'text-rose-700 font-bold';
                                }
                            @endphp
                            <tr class="odd:bg-white even:bg-green-50/40 hover:bg-green-100/60 transition-colors {{ $isTotal ? 'font-bold bg-green-100/60' : '' }}">
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-800 {{ ($rin->tingkat ?? '') === 'anak' ? 'pl-8' : '' }}">{{ $rin->label }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right">{{ $rin->sd_hari_ini !== null ? number_format($rin->sd_hari_ini, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right">{{ $rin->ang_bulan_ini !== null ? number_format($rin->ang_bulan_ini, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right">{{ $rin->realisasi !== null ? number_format($rin->realisasi, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right">{{ $rin->anggaran !== null ? number_format($rin->anggaran, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right {{ $achColor }}">
                                    {{ $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-right">{{ $rin->ang_setahun !== null ? number_format($rin->ang_setahun, 0, ',', '.') : '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        const rincians = @json($data['rincians']);
        const alurData = @json($data['alur'] ?? null);
        
        // Setup Alpine component
        window.tbsDashboard = function() {
            return {
                mode: 'sd_bulan_ini',
                get alur() {
                    if (alurData && alurData[this.mode]) {
                        return alurData[this.mode];
                    }
                    const findVal = (labelMatch) => {
                        const r = rincians.find(x => x.label.toLowerCase().includes(labelMatch.toLowerCase()));
                        if (!r) return 0;
                        return this.mode === 'bulan_ini' ? (r.sd_hari_ini || 0) : (r.realisasi || 0);
                    };
                    return {
                        stock_awal: findVal('stock awal'),
                        diterima: findVal('jumlah tbs diterima'),
                        diolah: findVal('tbs diolah'),
                        stock_akhir: findVal('stock akhir')
                    };
                },
                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
                }
            };
        };

        if (window.Alpine) {
            Alpine.data('tbsDashboard', window.tbsDashboard);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data('tbsDashboard', window.tbsDashboard);
            });
        }

        const asalsData = @json($asals ?? []);

        // Setup Charts
        function initTbsCharts() {
            try {
                if (!asalsData || asalsData.length === 0 || typeof Chart === 'undefined') return;

                // 1. Donut Chart (Komposisi per Kategori - Realisasi s.d Bulan Ini)
                const kategoriMap = {};
                asalsData.forEach(a => {
                    const k = a.kelompok || 'Lainnya';
                    if (!kategoriMap[k]) kategoriMap[k] = 0;
                    kategoriMap[k] += parseFloat(a.realisasi || 0);
                });
                const donutLabels = Object.keys(kategoriMap);
                const donutData = Object.values(kategoriMap).map(v => Math.round(v));
                const totalDonut = donutData.reduce((acc, cur) => acc + cur, 0);

                const donutEl = document.getElementById('donutChart');
                if (donutEl) {
                    const existingDonut = Chart.getChart ? Chart.getChart(donutEl) : null;
                    if (existingDonut) existingDonut.destroy();

                    new Chart(donutEl, {
                        type: 'doughnut',
                        data: {
                            labels: donutLabels,
                            datasets: [{
                                data: donutData,
                                backgroundColor: ['#12544F', '#D97706', '#2A835F', '#3B82F6', '#EF4444'],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            animation: false,
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '60%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        font: { size: 11, weight: 'bold' },
                                        padding: 10,
                                        color: '#334155'
                                    }
                                },
                                tooltip: {
                                    enabled: true,
                                    animation: false,
                                    backgroundColor: '#0f172a',
                                    titleFont: { size: 12, weight: 'bold' },
                                    bodyFont: { size: 11 },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(ctx) {
                                            const v = ctx.parsed || 0;
                                            const pct = totalDonut > 0 ? ((v / totalDonut) * 100).toFixed(1) : 0;
                                            return ' ' + ctx.label + ': ' + v.toLocaleString('id-ID') + ' Ton (' + pct + '%)';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // 2. Horizontal Bar Chart (Realisasi vs Target Anggaran per Asal)
                const cleanSupplierName = (name) => {
                    return name
                        .replace('LS-1 (PLASMA)_PELANG SEJAHTERA (A)', 'Pelang Sejahtera (Plasma A)')
                        .replace('LS-2 (PLASMA)_MAJU BERSAMA (B)', 'Maju Bersama (Plasma B)')
                        .replace('LS-1 (PLASMA)_MAJU BERSAMA (C)', 'Maju Bersama (Plasma C)')
                        .replace('LINGGARJATI KETAPANG AGROPLANTATION', 'Linggarjati Ketapang')
                        .replace('CV. SAWIT LINTAS BORNEO', 'Sawit Lintas Borneo');
                };

                const barLabels = asalsData.map(a => cleanSupplierName(a.label));
                const barFullLabels = asalsData.map(a => a.label);
                const barReal = asalsData.map(a => parseFloat(a.realisasi || 0));
                const barAng = asalsData.map(a => parseFloat(a.anggaran || 0));

                const barEl = document.getElementById('barChart');
                if (barEl) {
                    const existingBar = Chart.getChart ? Chart.getChart(barEl) : null;
                    if (existingBar) existingBar.destroy();

                    new Chart(barEl, {
                        type: 'bar',
                        data: {
                            labels: barLabels,
                            datasets: [
                                {
                                    label: 'Realisasi (Ton)',
                                    data: barReal,
                                    backgroundColor: '#12544F',
                                    borderRadius: 4,
                                    barPercentage: 0.75,
                                    categoryPercentage: 0.75
                                },
                                {
                                    label: 'Target Anggaran (Ton)',
                                    data: barAng,
                                    backgroundColor: '#94A3B8',
                                    borderRadius: 4,
                                    barPercentage: 0.75,
                                    categoryPercentage: 0.75
                                }
                            ]
                        },
                        options: {
                            animation: false,
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            scales: {
                                x: { 
                                    beginAtZero: true,
                                    grid: { color: 'rgba(0,0,0,0.05)' },
                                    ticks: {
                                        font: { size: 10 },
                                        color: '#64748b',
                                        maxRotation: 0,
                                        callback: function(v) { return v.toLocaleString('id-ID') + ' Ton'; }
                                    }
                                },
                                y: {
                                    grid: { display: false },
                                    ticks: {
                                        font: { size: 10.5, weight: 'bold' },
                                        color: '#1e293b'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        boxWidth: 12,
                                        font: { size: 11, weight: 'bold' },
                                        color: '#1e293b'
                                    }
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
                                    callbacks: {
                                        title: function(items) {
                                            const idx = items[0]?.dataIndex ?? 0;
                                            return barFullLabels[idx] || items[0]?.label || '';
                                        },
                                        label: function(ctx) {
                                            const v = ctx.parsed.x || 0;
                                            return ' ' + ctx.dataset.label + ': ' + v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Ton';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            } catch (err) {
                console.error('Gagal memuat grafik TBS:', err);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTbsCharts);
        } else {
            initTbsCharts();
        }
    </script>
</x-app-layout>
