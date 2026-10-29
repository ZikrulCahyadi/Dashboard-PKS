<x-app-layout>
<div class="px-6 py-6" x-data="sebaran()">
    <!-- Header & Filters -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Sebaran Bulanan</h1>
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
        <!-- Grafik Besar TBS Olah -->
        <div class="bg-white rounded-lg shadow p-4 mb-6" id="card-tbs_olah">
            <h2 class="text-lg font-bold text-gray-800 mb-2">TBS Olah (Ton)</h2>
            <div class="h-64">
                <canvas id="chart-main"></canvas>
            </div>
            
            <button @click="showTable['tbs_olah'] = !showTable['tbs_olah']" class="mt-4 text-xs font-semibold text-[#12544F] hover:underline flex items-center">
                Lihat Tabel <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="showTable['tbs_olah']" class="mt-3 overflow-x-auto" style="display: none;">
                <table class="min-w-full text-xs border">
                    <thead class="bg-[#12544F] text-white">
                        <tr>
                            <th class="py-1 px-2 border border-white/20 text-left">Tahun/Tipe</th>
                            <template x-for="m in 12">
                                <th class="py-1 px-2 border border-white/20 text-right" x-text="m"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody id="table-tbs_olah">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Grid 2 Kolom untuk Metrik Lainnya -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="grid-metrics">
            <!-- Diisi lewat Alpine.js -->
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sebaran', () => ({
        tahun: {{ $tahunUtama }},
        loading: false,
        data: [],
        charts: {},
        showTable: {},

        init() {
            this.fetchData();
        },

        async fetchData() {
            this.loading = true;
            try {
                const res = await fetch(`/analisis/sebaran?json=1&tahun=${this.tahun}`);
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

        renderCharts() {
            // Urutan sesuai instruksi
            const order = ['kapasitas_pabrik', 'cpo_produksi', 'kernel_produksi', 'pemakaian_solar', 'pemakaian_calsium', 'utility_factor', 'tbs_olah', 'ffa_cpo', 'ffa_kernel', 'rasio_calsium'];
            
            // Sort data based on order
            const sortedData = [];
            order.forEach(k => {
                const m = this.data.find(x => x.kode === k);
                if (m) sortedData.push(m);
            });
            // Append rest
            this.data.forEach(m => {
                if (!order.includes(m.kode)) sortedData.push(m);
            });

            const grid = document.getElementById('grid-metrics');
            grid.innerHTML = '';
            
            const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

            sortedData.forEach(m => {
                // Prepare series colors
                const c_real_0 = 'rgba(200, 200, 200, 0.7)'; // t-3
                const c_real_1 = 'rgba(167, 243, 208, 0.8)'; // t-2 (emerald-200)
                const c_real_2 = 'rgba(125, 211, 252, 0.8)'; // t-1 (sky-300)
                const c_real_3 = '#12544F'; // t-0
                const c_ang = '#f97316'; // orange-500
                
                const y0 = this.tahun;
                const d_real_3 = m.series[`real_${y0}`] || [];
                const d_real_2 = m.series[`real_${y0-1}`] || [];
                const d_real_1 = m.series[`real_${y0-2}`] || [];
                const d_real_0 = m.series[`real_${y0-3}`] || [];
                const d_ang = m.series[`anggaran_${y0}`] || [];
                
                // Cek apakah data kosong semua
                const isAllNull = (arr) => arr.every(v => v === null);
                const hasData = !isAllNull(d_real_3) || !isAllNull(d_real_2) || !isAllNull(d_real_1) || !isAllNull(d_real_0) || !isAllNull(d_ang);

                if (m.kode === 'tbs_olah') {
                    // Render Main Chart
                    const ctx = document.getElementById('chart-main').getContext('2d');
                    if (this.charts['main']) this.charts['main'].destroy();
                    
                    if (!hasData) {
                        ctx.canvas.parentNode.innerHTML = '<div class="flex items-center justify-center h-full text-gray-500">Belum ada data</div>';
                    } else {
                        this.charts['main'] = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: months,
                                datasets: [
                                    { label: `Real ${y0-3}`, data: d_real_0, borderColor: c_real_0, spanGaps: true, borderWidth: 2, pointRadius: 0 },
                                    { label: `Real ${y0-2}`, data: d_real_1, borderColor: c_real_1, spanGaps: true, borderWidth: 2, pointRadius: 0 },
                                    { label: `Real ${y0-1}`, data: d_real_2, borderColor: c_real_2, spanGaps: true, borderWidth: 2, pointRadius: 0 },
                                    { label: `Real ${y0}`, data: d_real_3, borderColor: c_real_3, spanGaps: true, borderWidth: 3, pointRadius: 4, pointBackgroundColor: c_real_3 },
                                    { label: `Anggaran ${y0}`, data: d_ang, borderColor: c_ang, borderDash: [5, 5], spanGaps: true, borderWidth: 2, pointRadius: 0 }
                                ]
                            },
                            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' }, tooltip: { mode: 'index', intersect: false } }, interaction: { mode: 'index', intersect: false } }
                        });
                    }
                    this.renderTableBody('table-tbs_olah', m);
                    return;
                }

                // Render Other Cards
                this.showTable[m.kode] = false;
                
                // Hitung ringkasan
                const valThisYear = d_real_3.filter(v => v !== null);
                const avgThisYear = valThisYear.length ? valThisYear.reduce((a,b)=>a+b,0)/valThisYear.length : null;
                const lastVal = valThisYear.length ? valThisYear[valThisYear.length-1] : null;
                const lastIdx = d_real_3.findLastIndex(v => v !== null);
                const lastYearVal = (lastIdx >= 0 && d_real_2[lastIdx] !== null) ? d_real_2[lastIdx] : null;
                
                let diffText = '-';
                if (lastVal !== null && lastYearVal !== null && lastYearVal !== 0) {
                    const diff = ((lastVal - lastYearVal) / lastYearVal) * 100;
                    diffText = `${diff > 0 ? '↑' : '↓'} ${Math.abs(diff).toFixed(1)}%`;
                }

                const cardHtml = `
                <div class="bg-white rounded-lg shadow p-4 flex flex-col h-full" id="card-${m.kode}">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-gray-800 text-sm">${m.nama} <span class="text-xs text-gray-500 font-normal">(${m.satuan || '-'})</span></h3>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mb-4 text-xs">
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500">Rata-rata ${y0}</div>
                            <div class="font-bold">${this.formatNumber(avgThisYear, m.desimal)}</div>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500">Terakhir (${lastIdx >= 0 ? months[lastIdx] : '-'})</div>
                            <div class="font-bold">${this.formatNumber(lastVal, m.desimal)}</div>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500">vs Thn Lalu</div>
                            <div class="font-bold text-gray-600">${diffText}</div>
                        </div>
                    </div>
                    
                    <div class="h-[220px] w-full relative mb-3">
                        ${!hasData ? '<div class="absolute inset-0 flex items-center justify-center text-gray-500">Belum ada data</div>' : `<canvas id="canvas-${m.kode}"></canvas>`}
                    </div>

                    <button @click="showTable['${m.kode}'] = !showTable['${m.kode}']" class="mt-auto text-xs font-semibold text-[#12544F] hover:underline flex items-center">
                        Lihat Tabel <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    
                    <div x-show="showTable['${m.kode}']" class="mt-3 overflow-x-auto" style="display: none;">
                        <table class="min-w-full text-xs border">
                            <thead class="bg-[#12544F] text-white">
                                <tr>
                                    <th class="py-1 px-2 border border-white/20 text-left">Thn/Tipe</th>
                                    ${months.map(mon => `<th class="py-1 px-2 border border-white/20 text-right">${mon}</th>`).join('')}
                                </tr>
                            </thead>
                            <tbody id="tbody-${m.kode}">
                            </tbody>
                        </table>
                    </div>
                </div>
                `;
                
                grid.insertAdjacentHTML('beforeend', cardHtml);
                
                if (hasData) {
                    const cCtx = document.getElementById(`canvas-${m.kode}`).getContext('2d');
                    if (this.charts[m.kode]) {
                        try { this.charts[m.kode].destroy(); } catch(e){}
                    }
                    this.charts[m.kode] = new Chart(cCtx, {
                        type: 'line',
                        data: {
                            labels: months,
                            datasets: [
                                { label: `Real ${y0-3}`, data: d_real_0, borderColor: c_real_0, spanGaps: true, borderWidth: 1, pointRadius: 0 },
                                { label: `Real ${y0-2}`, data: d_real_1, borderColor: c_real_1, spanGaps: true, borderWidth: 1, pointRadius: 0 },
                                { label: `Real ${y0-1}`, data: d_real_2, borderColor: c_real_2, spanGaps: true, borderWidth: 1, pointRadius: 0 },
                                { label: `Real ${y0}`, data: d_real_3, borderColor: c_real_3, spanGaps: true, borderWidth: 2, pointRadius: 3, pointBackgroundColor: c_real_3 },
                                { label: `Ang ${y0}`, data: d_ang, borderColor: c_ang, borderDash: [4, 4], spanGaps: true, borderWidth: 1.5, pointRadius: 0 }
                            ]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } }, interaction: { mode: 'index', intersect: false } }
                    });
                }
                
                this.renderTableBody(`tbody-${m.kode}`, m);
            });
        },
        
        renderTableBody(tbodyId, m) {
            const tbody = document.getElementById(tbodyId);
            if (!tbody) return;
            
            const y0 = this.tahun;
            const rows = [
                { label: `Real ${y0-3}`, data: m.series[`real_${y0-3}`] },
                { label: `Real ${y0-2}`, data: m.series[`real_${y0-2}`] },
                { label: `Real ${y0-1}`, data: m.series[`real_${y0-1}`] },
                { label: `Real ${y0}`, data: m.series[`real_${y0}`] },
                { label: `Anggaran ${y0}`, data: m.series[`anggaran_${y0}`] }
            ];
            
            let html = '';
            rows.forEach((r, i) => {
                const bg = i % 2 === 0 ? 'bg-white' : 'bg-emerald-50';
                html += `<tr class="${bg} border-b">
                    <td class="py-1 px-2 border-r font-medium">${r.label}</td>
                    ${r.data.map(v => `<td class="py-1 px-2 border-r text-right whitespace-nowrap">${this.formatNumber(v, m.desimal)}</td>`).join('')}
                </tr>`;
            });
            tbody.innerHTML = html;
        }
    }));
});
</script>
</x-app-layout>
