<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Biaya Pengolahan PKS
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Analisa biaya langsung per stasiun dan per jenis biaya</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('biaya.index') }}" class="flex items-center gap-2">
                    <label class="text-xs font-semibold text-gray-600">Periode MRP:</label>
                    <select name="bulan_tahun" onchange="const [t, b] = this.value.split('-'); window.location.href='{{ route('biaya.index') }}?tahun=' + t + '&bulan=' + b;" class="text-xs border-gray-300 rounded-md shadow-2xs focus:border-[#12544F] focus:ring-[#12544F] py-1.5 pl-3 pr-8 bg-white font-medium">
                        @foreach($availablePeriods as $p)
                            <option value="{{ $p->tahun }}-{{ $p->bulan }}" {{ ($p->tahun == $selectedTahun && $p->bulan == $selectedBulan) ? 'selected' : '' }}>
                                {{ $bulanNames[$p->bulan] ?? $p->bulan }} {{ $p->tahun }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" id="biaya-section">
        <div class="bg-white p-4 rounded-md border border-gray-200 shadow-2xs">
            <div class="text-xs text-gray-600">
                Menampilkan data periode: <span class="font-bold text-[#12544F]">{{ $bulanNames[$selectedBulan] ?? $selectedBulan }} {{ $selectedTahun }}</span>
            </div>
        </div>

        @if($kartuItems->isEmpty() && $stasiunItems->isEmpty() && $jenisBiayaItems->isEmpty())
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-md text-center text-amber-800 text-sm">
                @if($availablePeriods->isEmpty())
                    Belum ada data Biaya (MRP) yang di-upload ke sistem. Silakan upload file MRP pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @else
                    Data Biaya MRP belum tersedia untuk periode <strong>{{ $bulanNames[$selectedBulan] ?? $selectedBulan }} {{ $selectedTahun }}</strong>. Silakan upload file MRP pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @endif
            </div>
        @else

        <!-- 3 KARTU RINGKASAN BIAYA LANGSUNG -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="kartu-biaya-grid">
            @foreach($kartuItems as $k)
                @php
                    $isRpKg = str_contains($k->nama, 'Rp/kg');
                    $isTotalNilai = str_contains($k->nama, 'Rp\'000');
                    $isEfisiensi = str_contains($k->nama, 'Efisiensi');
                    $ach = $k->achievement;
                @endphp
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-5 flex flex-col justify-between hover:border-gray-300 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-bold text-gray-600 uppercase tracking-wider truncate" title="{{ $k->nama }}">
                                {{ $k->nama }}
                            </span>
                            @if($ach !== null && !$isEfisiensi)
                                <span class="text-xs font-bold text-gray-500 shrink-0">
                                    Ach: <span class="{{ $ach >= 100 ? 'text-emerald-600 font-extrabold' : 'text-amber-600 font-extrabold' }}">{{ number_format($ach, 1, ',', '.') }}%</span>
                                </span>
                            @elseif($isEfisiensi)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold shrink-0 {{ $k->selisih <= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $k->selisih <= 0 ? 'DI BAWAH ANGGARAN' : 'OVER BUDGET' }}
                                </span>
                            @endif
                        </div>

                        @if($isEfisiensi)
                            <div class="mt-3 space-y-2">
                                <div>
                                    <span class="text-xs text-gray-400 font-semibold block uppercase">Penghematan Biaya (Rp'000)</span>
                                    <div class="text-xl sm:text-2xl font-black text-[#12544F] tracking-tight mt-0.5 break-all">
                                        Rp {{ number_format($k->realisasi, 2, ',', '.') }}
                                    </div>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs">
                                    <span class="text-gray-400 font-medium">Tingkat Efisiensi:</span>
                                    <span class="font-bold text-[#12544F]">
                                        {{ number_format($k->rp_kg_ang, 1, ',', '.') }}% Lebih Hemat
                                    </span>
                                </div>
                            </div>
                        @elseif($isTotalNilai)
                            <div class="mt-3 space-y-2">
                                <div>
                                    <span class="text-xs text-gray-400 font-semibold block uppercase">Realisasi (Rp'000)</span>
                                    <div class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight mt-0.5 break-all">
                                        {{ number_format($k->rp_kg_real, 2, ',', '.') }}
                                    </div>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs">
                                    <span class="text-gray-400 font-medium">Anggaran (Rp'000):</span>
                                    <span class="font-bold text-gray-700">
                                        {{ number_format($k->rp_kg_ang, 2, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="mt-3 space-y-2">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="text-xs text-gray-400 font-semibold block uppercase">Realisasi (Rp/kg)</span>
                                        <div class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight mt-0.5">
                                            {{ $k->rp_kg_real !== null ? number_format($k->rp_kg_real, 2, ',', '.') : '-' }}
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-gray-400 font-semibold block uppercase">Anggaran (Rp/kg)</span>
                                        <div class="text-base sm:text-lg font-bold text-gray-600 mt-0.5">
                                            {{ $k->rp_kg_ang !== null ? number_format($k->rp_kg_ang, 2, ',', '.') : '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="pt-2 border-t border-gray-50"></div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-xs">
                        <span class="text-gray-500">
                            {{ $isTotalNilai ? 'Selisih Total (Rp\'000):' : ($isEfisiensi ? 'Penghematan per kg TBS:' : 'Selisih Rp/kg TBS:') }}
                        </span>
                        <span class="font-bold text-gray-800">
                            {{ $k->selisih !== null ? number_format($k->selisih, 2, ',', '.') : '-' }}
                            {{ $isTotalNilai ? '' : 'Rp/kg' }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- TABEL 1: PER STASIUN DENGAN RINCIAN BIAYA LANGSUNG -->
        <div class="bg-white rounded-md shadow-2xs border border-gray-200 overflow-hidden" id="container-tabel-stasiun">
            <div class="px-6 py-4 bg-[#12544F] flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">
                        Rincian Biaya Per Stasiun (s.d. Bulan Ini)
                    </h3>
                    <p class="text-xs text-emerald-100/90 mt-0.5">
                        Klik pada baris stasiun untuk melihat / menutup rincian biaya
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <!-- Toggle Sembunyikan Nilai 0 -->
                    <label class="flex items-center gap-2 text-xs font-medium text-emerald-100 hover:text-white cursor-pointer bg-black/20 hover:bg-black/30 px-3 py-1.5 rounded transition select-none">
                        <input type="checkbox" id="toggleHideZero" onchange="toggleZeroRows(this.checked)" class="w-3.5 h-3.5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                        <span>Sembunyikan Nilai 0</span>
                    </label>

                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="expandAllStasiun(true)" class="px-3 py-1.5 text-xs font-semibold bg-white/20 hover:bg-white/30 text-white rounded transition cursor-pointer">
                            Buka Semua
                        </button>
                        <button type="button" onclick="expandAllStasiun(false)" class="px-3 py-1.5 text-xs font-semibold bg-white/20 hover:bg-white/30 text-white rounded transition cursor-pointer">
                            Tutup Semua
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="tabel-stasiun" class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="px-4 py-3 text-left font-bold text-gray-800 uppercase tracking-wider">Nama Stasiun / Rincian Biaya</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Realisasi (Rp'000)</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Anggaran (Rp'000)</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Rp/kg TBS Real</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Rp/kg TBS Ang</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Selisih (Rp/kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($stasiunItems as $idx => $r)
                            @php
                                $subItems = $stasiunSubItems[$r->baris_excel] ?? collect();
                                $hasSub = $subItems->isNotEmpty();
                                $stId = 'stasiun-sub-' . $r->baris_excel;
                                $sel = $r->selisih;
                            @endphp
                            <!-- BARIS INDUK STASIUN -->
                            <tr class="bg-slate-100/90 hover:bg-emerald-100/50 transition-colors border-t-2 border-slate-300 cursor-pointer select-none" onclick="toggleStasiun('{{ $stId }}', this)">
                                <td class="px-4 py-3 text-gray-900 font-bold whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        @if($hasSub)
                                            <button type="button" class="w-5 h-5 flex items-center justify-center rounded bg-[#12544F] text-white text-[10px] font-bold transition-transform shadow-2xs" data-btn-toggle>
                                                ▶
                                            </button>
                                        @else
                                            <span class="w-5 h-5 inline-block"></span>
                                        @endif
                                        <span class="text-xs text-white bg-[#12544F] px-2 py-0.5 rounded font-bold shadow-2xs">{{ $r->kode_akun ?: '-' }}</span>
                                        <span class="text-sm font-bold text-gray-900 tracking-tight">{{ $r->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-right text-gray-900 font-bold whitespace-nowrap text-xs">{{ number_format($r->realisasi, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-700 font-semibold whitespace-nowrap text-xs">{{ number_format($r->anggaran, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-900 font-bold whitespace-nowrap text-xs">{{ number_format($r->rp_kg_real, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-700 font-semibold whitespace-nowrap text-xs">{{ number_format($r->rp_kg_ang, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right whitespace-nowrap text-xs font-bold text-gray-900">
                                    {{ number_format($sel, 2, ',', '.') }}
                                </td>
                            </tr>

                            <!-- BARIS ANAK / RINCIAN ELEMEN BIAYA PER STASIUN (SHEET 6.2) -->
                            @if($hasSub)
                                @foreach($subItems as $subIdx => $sub)
                                    @php
                                        $subSel = $sub->selisih;
                                        $isZero = ($sub->realisasi == 0 && $sub->anggaran == 0);
                                    @endphp
                                    <tr class="stasiun-sub-row {{ $stId }} {{ $isZero ? 'sub-row-zero' : '' }} hidden {{ $subIdx % 2 == 0 ? 'bg-white' : 'bg-emerald-50/20' }} border-l-4 border-l-[#12544F] hover:bg-emerald-100/40 transition-colors border-b border-gray-100">
                                        <td class="pl-12 pr-4 py-2.5 text-gray-900 whitespace-nowrap">
                                            <div class="flex items-center gap-2.5">
                                                <span class="text-xs font-semibold text-gray-600 bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded">
                                                    {{ $sub->kode_akun ?: '-' }}
                                                </span>
                                                <span class="text-xs font-medium text-gray-900 tracking-tight">
                                                    {{ $sub->nama }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5 text-right whitespace-nowrap text-xs {{ $sub->realisasi > 0 ? 'text-gray-900 font-medium' : 'text-gray-400 font-normal' }}">
                                            {{ $sub->realisasi > 0 ? number_format($sub->realisasi, 2, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right whitespace-nowrap text-xs {{ $sub->anggaran > 0 ? 'text-gray-700 font-normal' : 'text-gray-400 font-normal' }}">
                                            {{ $sub->anggaran > 0 ? number_format($sub->anggaran, 2, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right whitespace-nowrap text-xs {{ $sub->rp_kg_real > 0 ? 'text-gray-900 font-medium' : 'text-gray-400 font-normal' }}">
                                            {{ $sub->rp_kg_real > 0 ? number_format($sub->rp_kg_real, 2, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right whitespace-nowrap text-xs {{ $sub->rp_kg_ang > 0 ? 'text-gray-700 font-normal' : 'text-gray-400 font-normal' }}">
                                            {{ $sub->rp_kg_ang > 0 ? number_format($sub->rp_kg_ang, 2, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right whitespace-nowrap text-xs {{ !$isZero ? 'text-gray-900 font-medium' : 'text-gray-400 font-normal' }}">
                                            {{ !$isZero ? number_format($subSel, 2, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 2: PER JENIS BIAYA (SHEET 6.2 BARIS 250-263) -->
        <div class="bg-white rounded-md shadow-2xs border border-gray-200 overflow-hidden" id="container-tabel-jenis">
            <div class="px-6 py-4 bg-[#12544F]">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">
                    Rincian Biaya Langsung Per Elemen Pengeluaran (s.d. Bulan Ini)
                </h3>
                <p class="text-xs text-emerald-100/90 mt-0.5">
                    Rekapitulasi total biaya langsung PKS berdasarkan kelompok pengeluaran
                </p>
            </div>
            <div class="overflow-x-auto">
                <table id="tabel-jenis" class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="px-4 py-3 text-left font-bold text-gray-800 uppercase tracking-wider">Elemen Biaya Langsung</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Realisasi (Rp'000)</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Anggaran (Rp'000)</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Rp/kg TBS Real</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Rp/kg TBS Ang</th>
                            <th class="px-3 py-3 text-right font-bold text-gray-800 uppercase tracking-wider">Selisih (Rp/kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($jenisBiayaItems as $idx => $r)
                            @php
                                $sel = $r->selisih;
                            @endphp
                            <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-emerald-50/20' }} hover:bg-emerald-100/40 transition-colors">
                                <td class="px-4 py-3 text-gray-900 font-bold whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-xs font-semibold text-gray-600 bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded">
                                            {{ $r->kode_akun ?: '-' }}
                                        </span>
                                        <span class="text-xs font-semibold text-gray-900">{{ $r->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-right text-gray-900 font-bold whitespace-nowrap text-xs">{{ number_format($r->realisasi, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-700 font-semibold whitespace-nowrap text-xs">{{ number_format($r->anggaran, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-900 font-bold whitespace-nowrap text-xs">{{ number_format($r->rp_kg_real, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-700 font-semibold whitespace-nowrap text-xs">{{ number_format($r->rp_kg_ang, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right whitespace-nowrap text-xs font-bold text-gray-900">
                                    {{ number_format($sel, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @endif
    </div>

    <!-- Script Accordion Stasiun Sheet 6.2 & Zero Filter -->
    <script>
        function toggleStasiun(rowClass, rowElement) {
            const rows = document.querySelectorAll('.' + rowClass);
            if (!rows.length) return;
            const btn = rowElement.querySelector('[data-btn-toggle]');
            const isHidden = rows[0].classList.contains('hidden');
            const hideZero = document.getElementById('toggleHideZero')?.checked;
            
            rows.forEach(r => {
                if (isHidden) {
                    if (hideZero && r.classList.contains('sub-row-zero')) {
                        r.classList.add('hidden');
                    } else {
                        r.classList.remove('hidden');
                    }
                } else {
                    r.classList.add('hidden');
                }
            });

            if (btn) {
                btn.textContent = isHidden ? '▼' : '▶';
            }
        }

        function expandAllStasiun(expand) {
            const hideZero = document.getElementById('toggleHideZero')?.checked;
            const allSubRows = document.querySelectorAll('.stasiun-sub-row');
            allSubRows.forEach(r => {
                if (expand) {
                    if (hideZero && r.classList.contains('sub-row-zero')) {
                        r.classList.add('hidden');
                    } else {
                        r.classList.remove('hidden');
                    }
                } else {
                    r.classList.add('hidden');
                }
            });

            const allBtns = document.querySelectorAll('[data-btn-toggle]');
            allBtns.forEach(btn => {
                btn.textContent = expand ? '▼' : '▶';
            });
        }

        function toggleZeroRows(hide) {
            const allZeroRows = document.querySelectorAll('.sub-row-zero');
            allZeroRows.forEach(r => {
                if (hide) {
                    r.classList.add('hidden');
                } else {
                    // Hanya tampilkan jika grup induknya sedang terbuka
                    const classes = Array.from(r.classList);
                    const groupClass = classes.find(c => c.startsWith('stasiun-sub-'));
                    if (groupClass) {
                        const parentBtn = document.querySelector(`[onclick*="${groupClass}"] [data-btn-toggle]`);
                        if (parentBtn && parentBtn.textContent === '▼') {
                            r.classList.remove('hidden');
                        }
                    }
                }
            });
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
            } else if (type === 'table') {
                copyTable(targetEl);
            }
        });

        function copyNode(node) {
            if (!node) return;
            const filename = (node.id ? node.id.replace(/^chart-?|^biaya-?/, 'biaya-') : 'gambar-biaya') + '.png';

            const blobPromise = (async () => {
                return await renderTargetToBlob(node);
            })();

            copyImageBlob(blobPromise, filename, 'Gambar Tersalin');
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
