<x-app-layout>
<div class="px-6 py-6" x-data="rendemen()">
    <!-- Header & Filters -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Analisa Rendemen Bulanan</h1>
        <div class="flex space-x-2">
            <select x-model="tahun" @change="fetchData" class="form-select border-gray-300 rounded shadow-sm text-sm">
                @for ($y = date('Y'); $y >= 2020; $y--)
                <option value="{{ $y }}" {{ $tahunUtama == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
    </div>

    <div x-show="loading" class="text-center py-10">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-[#12544F] border-t-transparent"></div>
        <div class="mt-2 text-sm text-gray-600">Memuat data...</div>
    </div>

    <div x-show="!loading" style="display: none;">
        <!-- Chart OER dan Oil Losses & KER dan Kernel Losses -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-lg font-bold text-gray-800 mb-2">OER dan Oil Losses (%)</h2>
                <div class="h-72"><canvas id="chart-oer"></canvas></div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-lg font-bold text-gray-800 mb-2">KER dan Kernel Losses (%)</h2>
                <div class="h-72"><canvas id="chart-ker"></canvas></div>
            </div>
        </div>

        <!-- Kematangan Buah & Scatter OER -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-lg font-bold text-gray-800 mb-2">Kematangan Buah (100% Stacked)</h2>
                <div class="h-72"><canvas id="chart-kematangan"></canvas></div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-lg font-bold text-gray-800 mb-2">Hubungan OER dan Buah Matang</h2>
                <div class="h-72"><canvas id="chart-scatter-oer"></canvas></div>
            </div>
        </div>

        <!-- Kondisi Buah -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Kondisi Buah (%)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="grid-kondisi">
                <!-- Diisi via Alpine -->
            </div>
        </div>

        <!-- Warna Buah -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Warna Buah (%)</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="grid-warna">
                <!-- Diisi via Alpine -->
            </div>
        </div>

        <!-- Tabel Lengkap -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold text-gray-800">Tabel Data Analisa</h2>
                <button @click="showTable = !showTable" class="text-sm text-[#12544F] font-semibold hover:underline">
                    <span x-text="showTable ? 'Sembunyikan' : 'Tampilkan'"></span>
                </button>
            </div>
            <div x-show="showTable" class="overflow-x-auto" style="display: none;">
                <table class="min-w-full text-xs border">
                    <thead class="bg-[#12544F] text-white">
                        <tr>
                            <th class="py-2 px-2 border border-white/20 text-left w-64">Metrik</th>
                            <template x-for="m in 12">
                                <th class="py-2 px-2 border border-white/20 text-right" x-text="m"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody id="table-full">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('rendemen', () => ({
        tahun: {{ $tahunUtama }},
        loading: false,
        data: [],
        charts: {},
        showTable: false,

        init() {
            this.fetchData();
        },

        async fetchData() {
            this.loading = true;
            try {
                const res = await fetch(`/analisis/rendemen?json=1&tahun=${this.tahun}`);
                this.data = await res.json();
                this.loading = false;
                this.$nextTick(() => {
                    this.renderCharts();
                    setTimeout(() => {
                        Object.values(this.charts).forEach(c => { if (c) c.resize(); });
                    }, 100);
                });
            } catch (err) {
                console.error(err);
                this.loading = false;
                alert('Gagal memuat data');
            }
        },

        formatNumber(val, dec) {
            if (val === null || val === undefined) return '-';
            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }).format(val);
        },

        getMetrik(kode) {
            return this.data.find(m => m.kode === kode) || { real: Array(12).fill(null), nama: kode };
        },

        renderCharts() {
            const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            
            // 1. OER & Oil Losses
            const oer = this.getMetrik('oer');
            const oilLoss = this.getMetrik('oil_losses');
            this.createChart('chart-oer', 'bar', {
                labels: months,
                datasets: [
                    { type: 'line', label: 'OER', data: oer.real, borderColor: '#12544F', backgroundColor: '#12544F', spanGaps: true, yAxisID: 'y', borderWidth: 2, pointRadius: 3 },
                    { type: 'bar', label: 'Oil Losses', data: oilLoss.real, backgroundColor: '#f97316', yAxisID: 'y1' }
                ]
            }, {
                scales: {
                    y: { type: 'linear', display: true, position: 'left' },
                    y1: { type: 'linear', display: true, position: 'right', grid: { drawOnChartArea: false } }
                }
            });

            // 2. KER & Kernel Losses
            const ker = this.getMetrik('ker');
            const kerLoss = this.getMetrik('kernel_losses');
            this.createChart('chart-ker', 'bar', {
                labels: months,
                datasets: [
                    { type: 'line', label: 'KER', data: ker.real, borderColor: '#12544F', backgroundColor: '#12544F', spanGaps: true, yAxisID: 'y', borderWidth: 2, pointRadius: 3 },
                    { type: 'bar', label: 'Kernel Losses', data: kerLoss.real, backgroundColor: '#f97316', yAxisID: 'y1' }
                ]
            }, {
                scales: {
                    y: { type: 'linear', display: true, position: 'left' },
                    y1: { type: 'linear', display: true, position: 'right', grid: { drawOnChartArea: false } }
                }
            });

            // 3. Kematangan Buah
            const m_mentah = this.getMetrik('kematangan_mentah');
            const m_kurang = this.getMetrik('kematangan_kurang_matang');
            const m_matang = this.getMetrik('kematangan_matang');
            const m_lewat = this.getMetrik('kematangan_lewat_matang');
            const m_jjk = this.getMetrik('kematangan_janjang_kosong');
            const m_busuk = this.getMetrik('kematangan_busuk');

            this.createChart('chart-kematangan', 'bar', {
                labels: months,
                datasets: [
                    { label: 'Mentah', data: m_mentah.real, backgroundColor: '#d1d5db' }, // abu muda
                    { label: 'Kurang Matang', data: m_kurang.real, backgroundColor: '#a7f3d0' }, // hijau muda
                    { label: 'Matang', data: m_matang.real, backgroundColor: '#12544F' }, // hijau tua
                    { label: 'Lewat Matang', data: m_lewat.real, backgroundColor: '#fef08a' }, // kuning tua
                    { label: 'Jjk', data: m_jjk.real, backgroundColor: '#fcd34d' }, // coklat muda
                    { label: 'Busuk', data: m_busuk.real, backgroundColor: '#4b5563' }, // abu tua
                ]
            }, {
                scales: {
                    x: { stacked: true },
                    y: { stacked: true, max: 100 }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + '%';
                            }
                        }
                    }
                }
            });

            // 4. Scatter OER vs Matang
            const scatterData = [];
            for (let i=0; i<12; i++) {
                if (m_matang.real[i] !== null && oer.real[i] !== null) {
                    scatterData.push({ x: m_matang.real[i], y: oer.real[i], month: months[i] });
                }
            }
            this.createChart('chart-scatter-oer', 'scatter', {
                datasets: [{
                    label: 'Bulan',
                    data: scatterData,
                    backgroundColor: '#12544F',
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            }, {
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const d = context.raw;
                                return `${d.month}: Matang ${d.x}%, OER ${d.y}%`;
                            }
                        }
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Buah Matang (%)' } },
                    y: { title: { display: true, text: 'OER (%)' } }
                }
            });

            // 5. Kondisi Buah
            const kondisi = this.data.filter(m => m.kelompok === 'mutu_kondisi');
            const gKondisi = document.getElementById('grid-kondisi');
            gKondisi.innerHTML = '';
            kondisi.forEach(m => {
                gKondisi.innerHTML += `<div class="border rounded p-2"><div class="text-xs font-bold mb-1 text-center">${m.nama}</div><div class="h-24"><canvas id="canvas-kondisi-${m.kode}"></canvas></div></div>`;
            });
            kondisi.forEach(m => {
                this.createChart(`canvas-kondisi-${m.kode}`, 'line', {
                    labels: months,
                    datasets: [{ data: m.real, borderColor: '#12544F', spanGaps: true, borderWidth: 1.5, pointRadius: 1 }]
                }, { plugins: { legend: { display: false } }, scales: { x: { display: false } } });
            });

            // 6. Warna Buah
            const warna = this.data.filter(m => m.kelompok === 'mutu_warna');
            const gWarna = document.getElementById('grid-warna');
            gWarna.innerHTML = '';
            warna.forEach(m => {
                gWarna.innerHTML += `<div class="border rounded p-2"><div class="text-xs font-bold mb-1 text-center">${m.nama}</div><div class="h-24"><canvas id="canvas-warna-${m.kode}"></canvas></div></div>`;
            });
            warna.forEach(m => {
                this.createChart(`canvas-warna-${m.kode}`, 'line', {
                    labels: months,
                    datasets: [{ data: m.real, borderColor: '#f97316', spanGaps: true, borderWidth: 1.5, pointRadius: 1 }]
                }, { plugins: { legend: { display: false } }, scales: { x: { display: false } } });
            });

            // 7. Tabel Lengkap
            this.renderTable();
        },

        createChart(id, type, data, extraOptions = {}) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (this.charts[id]) this.charts[id].destroy();
            const options = Object.assign({
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false }
            }, extraOptions);
            this.charts[id] = new Chart(ctx, { type, data, options });
        },

        renderTable() {
            const tbody = document.getElementById('table-full');
            if (!tbody) return;
            let html = '';
            
            const groups = [
                { key: 'rendemen', name: 'Rendemen & Losses' },
                { key: 'mutu_kematangan', name: 'Mutu Kematangan' },
                { key: 'mutu_kondisi', name: 'Mutu Kondisi' },
                { key: 'mutu_warna', name: 'Mutu Warna' }
            ];

            let rowIdx = 0;
            groups.forEach(g => {
                const metrikGrup = this.data.filter(m => m.kelompok === g.key);
                if (!metrikGrup.length) return;
                
                html += `<tr class="bg-gray-200"><td colspan="13" class="py-1 px-2 font-bold">${g.name}</td></tr>`;
                
                metrikGrup.forEach(m => {
                    const bg = rowIdx % 2 === 0 ? 'bg-white' : 'bg-emerald-50';
                    html += `<tr class="${bg} border-b hover:bg-gray-100">
                        <td class="py-1 px-2 border-r font-medium">${m.nama} ${m.satuan ? `(${m.satuan})` : ''}</td>
                        ${m.real.map(v => `<td class="py-1 px-2 border-r text-right">${this.formatNumber(v, m.desimal)}</td>`).join('')}
                    </tr>`;
                    rowIdx++;
                });
            });
            tbody.innerHTML = html;
        }
    }));
});
</script>
</x-app-layout>
