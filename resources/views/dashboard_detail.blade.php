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
                    <input type="date" name="tanggal" value="{{ $selectedDate }}" class="text-xs sm:text-sm border-gray-300 rounded shadow-xs py-1.5 px-2.5" onchange="this.form.submit()">
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-2 sm:py-4">
        <div class="w-full space-y-6">
            
            <!-- Summary Header -->
            @php
                $sum = $data['summary'];
                $r = $sum['realisasi'];
                $a = $sum['anggaran'];
                $ach = $sum['achievement'];
                $dec = ($kode === 'tbs_proses') ? 0 : (in_array($kode, ['oil_losses', 'kernel_losses']) ? 3 : 2);
                
                $selisih = null;
                if ($r !== null && $a !== null) {
                    $selisih = round(round($r, $dec) - round($a, $dec), $dec);
                }
                
                $isReversed = in_array($kode, ['alb', 'oil_losses', 'kernel_losses', 'biaya']);
                $selisihColor = 'text-gray-900';
                if ($selisih !== null) {
                    if ($selisih > 0) $selisihColor = $isReversed ? 'text-red-600' : 'text-green-600';
                    elseif ($selisih < 0) $selisihColor = $isReversed ? 'text-green-600' : 'text-red-600';
                }
            @endphp
            <!-- 4 KPI Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 text-center">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Realisasi</div>
                    <div class="text-2xl sm:text-3xl font-black text-gray-900 tabular-nums">
                        {{ $r !== null ? number_format($r, $dec, ',', '.') : '-' }}
                    </div>
                    <div class="text-[11px] text-gray-400 font-medium mt-1">{{ $data['meta']['satuan'] }}</div>
                </div>
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 text-center">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Anggaran</div>
                    <div class="text-2xl sm:text-3xl font-black text-gray-900 tabular-nums">
                        {{ $a !== null ? number_format($a, $dec, ',', '.') : '-' }}
                    </div>
                    <div class="text-[11px] text-gray-400 font-medium mt-1">{{ $data['meta']['satuan'] }}</div>
                </div>
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 text-center">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Selisih</div>
                    <div class="text-2xl sm:text-3xl font-black {{ $selisihColor }} tabular-nums">
                        {{ $selisih !== null ? ($selisih > 0 ? '+' : '') . number_format($selisih, $dec, ',', '.') : '-' }}
                    </div>
                    <div class="text-[11px] text-gray-400 font-medium mt-1">{{ $data['meta']['satuan'] }}</div>
                </div>
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 text-center">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Achievement</div>
                    <div class="text-2xl sm:text-3xl font-black text-gray-900 tabular-nums">
                        {{ $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-' }}
                    </div>
                    <div class="text-[11px] text-gray-400 font-medium mt-1">Target: 100%</div>
                </div>
            </div>

            @if ($kode !== 'biaya')
            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full max-w-full">
                <!-- Tren Harian -->
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 sm:p-5 min-w-0 w-full overflow-hidden">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3 flex-wrap gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-emerald-600 inline-block"></span>
                                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Tren Harian {{ $data['meta']['label'] }}</h3>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Realisasi per tgl olah vs Target ({{ $kode === 'kapasitas' ? '90,00' : ($a !== null ? number_format($a, $dec, ',', '.') : '-') }} {{ $data['meta']['satuan'] }})
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-gray-500">
                            Bulan Berjalan
                        </span>
                    </div>

                    <!-- Legend Chips -->
                    <div class="flex items-center justify-between flex-wrap gap-2 text-[11px] text-gray-600 mb-3 bg-gray-50 p-2 border border-gray-100 rounded">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-gray-700">
                                <span class="w-3.5 h-1 bg-[#12544F]"></span> Realisasi
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-semibold text-amber-700">
                                <span class="w-3.5 h-0.5 border-b-2 border-dashed border-amber-600"></span> Target ({{ $kode === 'kapasitas' ? '90,00' : ($a !== null ? number_format($a, $dec, ',', '.') : '-') }})
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#16a34a]" style="background-color: #16a34a;"></span> ≥100%</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#eab308]" style="background-color: #eab308;"></span> 90-99%</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#ef4444]" style="background-color: #ef4444;"></span> &lt;90%</span>
                        </div>
                    </div>

                    <div class="relative w-full max-w-full h-[320px] sm:h-[350px] overflow-hidden">
                        @if (count($data['tren_harian']) > 0)
                            <canvas id="dailyChart" class="w-full h-full block"></canvas>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-gray-400 italic">Data tren harian belum tersedia</div>
                        @endif
                    </div>
                </div>

                <!-- Tren Bulanan -->
                <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-4 sm:p-5 min-w-0 w-full overflow-hidden">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3 flex-wrap gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-teal-600 inline-block"></span>
                                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Tren Bulanan {{ $data['meta']['label'] }}</h3>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Kinerja bulanan kumulatif Tahun {{ \Carbon\Carbon::parse($selectedDate)->year }} vs Target
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-gray-500">
                            Jan - {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('M Y') }}
                        </span>
                    </div>

                    <!-- Legend Chips -->
                    <div class="flex items-center justify-between flex-wrap gap-2 text-[11px] text-gray-600 mb-3 bg-gray-50 p-2 border border-gray-100 rounded">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-gray-700">
                                <span class="w-3.5 h-1 bg-[#12544F]"></span> Realisasi
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-semibold text-amber-700">
                                <span class="w-3.5 h-0.5 border-b-2 border-dashed border-amber-600"></span> Target ({{ $kode === 'kapasitas' ? '90,00' : ($a !== null ? number_format($a, $dec, ',', '.') : '-') }})
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#16a34a]" style="background-color: #16a34a;"></span> ≥100%</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#eab308]" style="background-color: #eab308;"></span> 90-99%</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 inline-block rounded-xs bg-[#ef4444]" style="background-color: #ef4444;"></span> &lt;90%</span>
                        </div>
                    </div>

                    <div class="relative w-full max-w-full h-[320px] sm:h-[350px] overflow-hidden">
                        @if (count($data['tren_bulanan']) > 0)
                            <canvas id="monthlyChart" class="w-full h-full block"></canvas>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-gray-400 italic">Data tren bulanan belum tersedia</div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            @if (in_array($kode, ['kapasitas', 'uf_commercial']))
            <!-- Faktor Terkait & Komponen Operasional -->
            <div class="bg-white rounded-md shadow-2xs border border-gray-200 p-5 sm:p-6">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-5 flex-wrap gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="text-[#12544F]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Faktor Terkait & Komponen Operasional</h3>
                            <p class="text-xs text-gray-500">Komponen utama pembentuk kalkulasi {{ $data['meta']['label'] }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-medium text-gray-500">
                        Periode: <strong class="text-gray-800">s.d. {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}</strong>
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                    @foreach ($data['rincians'] as $rin)
                    @php
                        $rVal = $rin->realisasi;
                        $aVal = $rin->anggaran;
                        $sat = $rin->satuan ?? '';
                        $ket = $rin->keterangan ?? '';
                        $ach = null;
                        if ($rVal !== null && $aVal !== null && $aVal > 0) {
                            $ach = ($rVal / $aVal) * 100;
                        }
                        $achColor = 'text-gray-500 font-semibold';
                        if ($ach !== null) {
                            if ($ach >= 100) $achColor = 'text-emerald-600 font-bold';
                            elseif ($ach >= 90) $achColor = 'text-amber-600 font-bold';
                            else $achColor = 'text-rose-600 font-bold';
                        }
                        $decRin = in_array($sat, ['Ton', 'Hari']) ? 0 : 2;
                    @endphp
                    <div class="bg-white rounded-md p-4 border border-gray-200 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-1 mb-2">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider truncate" title="{{ $rin->label }}">{{ $rin->label }}</span>
                                @if ($ach !== null)
                                    <span class="text-xs {{ $achColor }} tabular-nums shrink-0">
                                        {{ number_format($ach, 1, ',', '.') }}%
                                    </span>
                                @endif
                            </div>
                            <div class="text-xl sm:text-2xl font-black text-[#12544F] tracking-tight mb-1">
                                {{ $rVal !== null ? number_format($rVal, $decRin, ',', '.') : '-' }}
                                <span class="text-xs font-semibold text-gray-500 ml-0.5">{{ $sat }}</span>
                            </div>
                            @if ($ket)
                                <p class="text-[11px] text-gray-500 line-clamp-1 mb-3" title="{{ $ket }}">{{ $ket }}</p>
                            @endif
                        </div>
                        <div class="pt-2.5 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">Anggaran:</span>
                                <span class="font-semibold text-gray-800">
                                    {{ $aVal !== null ? number_format($aVal, $decRin, ',', '.') . ' ' . $sat : '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @elseif (!in_array($kode, ['oer', 'ker', 'alb']))
            @if ($kode === 'biaya' && isset($data['biaya_data']))
            <!-- Ringkasan Komponen Biaya Pabrik & Tombol ke Menu Biaya -->
            @php
                $bData = $data['biaya_data'];
            @endphp
            <div class="bg-white rounded-md shadow-2xs border border-gray-200 overflow-hidden">
                <!-- Header Card with CTA to Menu Biaya -->
                <div class="px-6 py-4 bg-[#12544F] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-white">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-white">Ringkasan Beban Biaya Pabrik (MRP)</h3>
                        <p class="text-xs text-emerald-100/80">Periode Data: <span class="font-bold text-white">{{ $bData['periode_label'] }}</span></p>
                    </div>
                    <div>
                        <a href="{{ route('biaya.index', ['tahun' => $bData['target_tahun'], 'bulan' => $bData['target_bulan']]) }}" 
                           class="inline-flex items-center gap-2 bg-white text-[#12544F] hover:bg-emerald-50 px-3.5 py-2 rounded text-xs font-bold transition">
                            <span>Lihat Rincian Lengkap di Menu Biaya</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Komponen Biaya</th>
                                <th class="px-4 py-3.5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Realisasi (Rp/Kg)</th>
                                <th class="px-4 py-3.5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Anggaran (Rp/Kg)</th>
                                <th class="px-4 py-3.5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Selisih (Rp/Kg)</th>
                                <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Achievement</th>
                                <th class="px-4 py-3.5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Real. (Rp '000)</th>
                                <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Angg. (Rp '000)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($bData['rekapitulasi']['rows'] as $rRow)
                            @php
                                $selColor = ($rRow->selisih < 0) ? 'text-emerald-600' : (($rRow->selisih > 0) ? 'text-rose-600' : 'text-gray-600');
                                $achColor = ($rRow->achievement >= 100) ? 'text-emerald-600' : 'text-amber-600';
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors border-b border-gray-200 font-bold">
                                <td class="py-4 px-6 text-xs font-bold text-gray-900 whitespace-nowrap">
                                    {{ $rRow->label }}
                                </td>
                                <td class="py-4 px-4 text-sm font-black text-gray-900 text-right whitespace-nowrap tabular-nums">
                                    {{ number_format($rRow->realisasi, 2, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-xs font-semibold text-gray-600 text-right whitespace-nowrap tabular-nums">
                                    {{ number_format($rRow->anggaran, 2, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-xs font-bold {{ $selColor }} text-right whitespace-nowrap tabular-nums">
                                    {{ $rRow->selisih !== null ? ($rRow->selisih > 0 ? '+' : '') . number_format($rRow->selisih, 2, ',', '.') : '-' }}
                                </td>
                                <td class="py-4 px-4 text-xs font-bold {{ $achColor }} text-center whitespace-nowrap tabular-nums">
                                    {{ $rRow->achievement !== null ? number_format($rRow->achievement, 2, ',', '.') . '%' : '-' }}
                                </td>
                                <td class="py-4 px-4 text-xs font-medium text-gray-900 text-right whitespace-nowrap tabular-nums">
                                    {{ number_format($rRow->realisasi_rp, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-500 text-right whitespace-nowrap tabular-nums">
                                    {{ number_format($rRow->anggaran_rp, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
            @else
            <!-- Standard Table Rincian for other KPIs -->
            <div class="bg-white rounded-md shadow-2xs border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 bg-[#12544F]">
                    <h3 class="text-sm font-bold text-white uppercase tracking-widest">Tabel Rincian {{ $data['meta']['label'] }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase">Uraian</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-800 uppercase">Realisasi</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-800 uppercase">Anggaran</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-800 uppercase">Selisih</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($data['rincians'] as $rin)
                            @php
                                $rVal = $rin->realisasi;
                                $aVal = $rin->anggaran;
                                
                                $isJumlah = (stripos($rin->label, 'jumlah') !== false || stripos($rin->label, 'total') !== false);
                                
                                if ($rVal == 0 && $aVal == 0 && !$isJumlah) {
                                    continue;
                                }
                                
                                $isRasio = in_array($kode, ['oer', 'ker', 'alb', 'oil_losses', 'kernel_losses']);
                                $isEmpty = $isRasio && ($rVal === null || $rVal == 0);
                                
                                $rinSelisih = null;
                                if (!$isEmpty && $rVal !== null && $aVal !== null) {
                                    $rinSelisih = round(round($rVal, $dec) - round($aVal, $dec), $dec);
                                }
                                
                                $isReversed = in_array($kode, ['alb', 'oil_losses', 'kernel_losses', 'biaya']);
                                $rinSelisihColor = 'text-gray-900';
                                if ($rinSelisih !== null) {
                                    if ($rinSelisih > 0) $rinSelisihColor = $isReversed ? 'text-red-600' : 'text-green-600';
                                    elseif ($rinSelisih < 0) $rinSelisihColor = $isReversed ? 'text-green-600' : 'text-red-600';
                                }
                            @endphp
                            <tr class="odd:bg-white even:bg-green-50 hover:bg-green-100 transition-colors {{ $isJumlah ? 'font-bold' : '' }}">
                                <td class="px-6 py-3 whitespace-nowrap text-xs text-gray-700">{{ $rin->label }}</td>
                                <td class="px-6 py-3 whitespace-nowrap text-xs text-right font-medium text-gray-900">
                                    {{ (!$isEmpty && $rVal !== null) ? number_format($rVal, $dec, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-3 whitespace-nowrap text-xs text-right font-medium text-gray-900">
                                    {{ $aVal !== null ? number_format($aVal, $dec, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-3 whitespace-nowrap text-xs text-right font-bold {{ $rinSelisihColor }}">
                                    {{ $rinSelisih !== null ? number_format($rinSelisih, $dec, ',', '.') : '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
            @endif

        </div>
    </div>

    @if ($kode !== 'biaya')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dailyData = @json($data['tren_harian']);
            const monthlyData = @json($data['tren_bulanan']);
            const kode = "{{ $kode }}";
            const currentAng = {{ $a ?? 'null' }};
            const satuan = "{{ $data['meta']['satuan'] }}";
            const dec = {{ $dec }};
            const isReversed = {{ $isReversed ? 'true' : 'false' }};

            function getPointColors(realValues, angValues) {
                return realValues.map((r, i) => {
                    const an = angValues[i];
                    if (!an || an === 0) return '#6b7280';
                    let ach;
                    if (['tbs_proses', 'kapasitas', 'uf_commercial', 'oer', 'ker'].includes(kode)) {
                        ach = (r / an) * 100;
                    } else {
                        ach = (r > 0) ? (an / r) * 100 : 100;
                    }
                    if (ach >= 100) return '#16a34a';
                    if (ach >= 90) return '#eab308';
                    return '#ef4444';
                });
            }

            // Fungsi kalkulasi skala Y dinamis & proporsional
            // Menjaga agar Realisasi dan Target tidak terlihat berbeda terlalu jauh secara visual
            function getScaleBounds(realVals, targetVals) {
                const combined = [...realVals, ...targetVals].filter(v => v !== null && v !== undefined && !isNaN(v) && v > 0);
                if (combined.length === 0) return { min: 0, max: 100, step: 20 };

                const minVal = Math.min(...combined);
                const maxVal = Math.max(...combined);
                const center = (minVal + maxVal) / 2;
                let diff = maxVal - minVal;

                // 1. OER: Realisasi & Target umumnya di kisaran 18% - 22%
                // Rentang 14 - 24 menjaga jarak visual Realisasi vs Target berdekatan & proporsional
                if (kode === 'oer') {
                    const min = Math.max(0, Math.min(14, Math.floor(minVal - 1.5)));
                    const max = Math.max(24, Math.ceil(maxVal + 1.5));
                    return { min, max, step: 2 };
                }

                // 2. KER: Umumnya di kisaran 4% - 6%
                if (kode === 'ker') {
                    const min = Math.max(0, Math.min(2, Math.floor(minVal - 1)));
                    const max = Math.max(8, Math.ceil(maxVal + 1));
                    return { min, max, step: 1 };
                }

                // 3. Kapasitas: Target 90 Ton/Jam, Realisasi 75-95 Ton/Jam
                if (kode === 'kapasitas') {
                    const min = Math.max(0, Math.min(50, Math.floor((minVal - 8) / 10) * 10));
                    const max = Math.max(110, Math.ceil((maxVal + 8) / 10) * 10);
                    return { min, max, step: 10 };
                }

                // 4. UF Commercial: Umumnya 60% - 95%
                if (kode === 'uf_commercial') {
                    const min = Math.max(0, Math.min(50, Math.floor((minVal - 8) / 10) * 10));
                    const max = Math.max(110, Math.ceil((maxVal + 8) / 10) * 10);
                    return { min, max, step: 10 };
                }

                // 5. ALB: Umumnya 2.5% - 4.5%
                if (kode === 'alb') {
                    const min = 0;
                    const max = Math.max(6, Math.ceil(maxVal + 1.5));
                    return { min, max, step: 1 };
                }

                // 6. Oil Losses: Target ~1.25%
                if (kode === 'oil_losses') {
                    const min = 0;
                    const max = Math.max(2.5, Math.ceil((maxVal + 0.3) * 2) / 2);
                    return { min, max, step: 0.5 };
                }

                // 7. Kernel Losses: Target ~0.5%
                if (kode === 'kernel_losses') {
                    const min = 0;
                    const max = Math.max(1.2, Math.ceil((maxVal + 0.15) * 5) / 5);
                    return { min, max, step: 0.2 };
                }

                // 8. TBS Proses (Ton)
                if (kode === 'tbs_proses') {
                    const min = 0;
                    const magnitude = Math.pow(10, Math.floor(Math.log10(maxVal || 1)));
                    const step = magnitude >= 10000 ? 5000 : (magnitude >= 1000 ? 500 : 100);
                    const max = Math.ceil((maxVal * 1.2) / step) * step;
                    return { min, max, step };
                }

                // Fallback umum: pastikan rentang skala setidaknya 40% dari nilai tengah
                // agar selisih kecil tidak terlihat seperti jurang yang curam
                const minSpan = center * 0.4;
                if (diff < minSpan) diff = minSpan;
                const pad = diff * 0.2;
                let rawMin = Math.max(0, minVal - pad);
                let rawMax = maxVal + pad;
                let step = diff >= 50 ? 10 : (diff >= 10 ? 2 : (diff >= 2 ? 0.5 : 0.1));

                return {
                    min: Math.floor(rawMin / step) * step,
                    max: Math.ceil(rawMax / step) * step,
                    step: step
                };
            }

            // Setup Daily Chart
            const dailyLabels = dailyData.map(d => d.periode);
            const dailyValues = dailyData.map(d => parseFloat(d.nilai || 0));
            
            let dailyTarget = [];
            const hasDailyAnggaran = dailyData.some(d => d.anggaran !== null);
            if (kode === 'kapasitas') {
                dailyTarget = dailyData.map(d => 90);
            } else if (hasDailyAnggaran) {
                dailyTarget = dailyData.map(d => parseFloat(d.anggaran || 0));
            } else if (currentAng !== null) {
                dailyTarget = dailyData.map(d => currentAng);
            }
            
            const dailyPointColors = getPointColors(dailyValues, dailyTarget.length > 0 ? dailyTarget : dailyValues.map(() => 0));
            const isLine = ['kapasitas', 'uf_commercial', 'oer', 'ker', 'alb', 'oil_losses', 'kernel_losses'].includes(kode);
            const dailyScale = getScaleBounds(dailyValues, dailyTarget);
            
            const dailyDatasets = [{
                label: 'Realisasi',
                data: dailyValues,
                backgroundColor: isLine ? 'rgba(18, 84, 79, 0.08)' : dailyPointColors,
                borderColor: '#12544F',
                borderWidth: 2.5,
                tension: 0.25,
                pointBackgroundColor: dailyPointColors,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: isLine ? 5.5 : 0,
                pointHoverRadius: isLine ? 8 : 0,
                pointHitRadius: 35,
                type: isLine ? 'line' : 'bar',
                fill: false
            }];

            if (dailyTarget.length > 0) {
                dailyDatasets.push({
                    label: 'Target',
                    data: dailyTarget,
                    borderColor: '#D97706',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    type: 'line',
                    fill: false,
                    pointRadius: 0,
                    pointHoverRadius: 0,
                    pointHitRadius: 0
                });
            }

            const dailyEl = document.getElementById('dailyChart');
            if (dailyEl) {
                new Chart(dailyEl, {
                    type: isLine ? 'line' : 'bar',
                    data: {
                        labels: dailyLabels,
                        datasets: dailyDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        resizeDelay: 50,
                        onHover: function(event, activeElements) {
                            const target = event.native ? event.native.target : (event.chart ? event.chart.canvas : null);
                            if (target) {
                                target.style.cursor = (activeElements && activeElements.length) ? 'pointer' : 'default';
                            }
                        },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        scales: {
                            y: {
                                min: dailyScale.min,
                                max: dailyScale.max,
                                title: {
                                    display: true,
                                    text: satuan,
                                    color: '#6b7280',
                                    font: { size: 11, weight: 'bold' }
                                },
                                ticks: {
                                    stepSize: dailyScale.step,
                                    callback: function(value) {
                                        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: dec }).format(value);
                                    }
                                },
                                grid: {
                                    color: 'rgba(243, 244, 246, 1)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Hari (Tanggal Olah)',
                                    color: '#9ca3af',
                                    font: { size: 10 }
                                },
                                ticks: {
                                    maxRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 20,
                                    font: { size: 10 }
                                },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false,
                                position: 'nearest',
                                backgroundColor: 'rgba(15, 23, 42, 0.94)',
                                titleColor: '#ffffff',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyColor: '#f1f5f9',
                                bodyFont: { size: 12 },
                                borderColor: 'rgba(255, 255, 255, 0.15)',
                                borderWidth: 1,
                                padding: 10,
                                cornerRadius: 6,
                                displayColors: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                usePointStyle: true,
                                callbacks: {
                                    title: function(items) {
                                        if (!items || items.length === 0) return '';
                                        return 'Hari ke-' + items[0].label + ' ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('F Y') }})';
                                    },
                                    label: function(ctx) {
                                        const val = (ctx.parsed && ctx.parsed.y !== null && ctx.parsed.y !== undefined) ? ctx.parsed.y : ctx.raw;
                                        if (val === null || val === undefined || isNaN(val)) return '';
                                        const ds = ctx.dataset.label || '';
                                        return ' ' + ds + ': ' + new Intl.NumberFormat('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }).format(val) + ' ' + satuan;
                                    },
                                    afterBody: function(items) {
                                        if (items && items.length > 0) {
                                            const idx = items[0].dataIndex;
                                            const r = dailyValues[idx];
                                            const an = dailyTarget[idx];
                                            if (r !== undefined && r !== null && an !== undefined && an !== null && an > 0) {
                                                const ach = isReversed ? (r > 0 ? (an / r) * 100 : 100) : (r / an) * 100;
                                                const status = ach >= 100 ? '✅ Tercapai' : (ach >= 90 ? '⚠️ Waspada' : '❌ Di Bawah Target');
                                                return '🎯 Ach: ' + ach.toFixed(2) + '% (' + status + ')';
                                            }
                                        }
                                        return '';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Setup Monthly Chart
            const monthlyLabels = monthlyData.map(d => d.periode);
            const monthlyValues = monthlyData.map(d => parseFloat(d.nilai || 0));
            let monthlyTarget = [];

            if (kode === 'kapasitas') {
                monthlyTarget = monthlyData.map(d => 90);
            } else if (kode === 'uf_commercial') {
                monthlyTarget = monthlyData.map(d => parseFloat(d.anggaran || 0));
            } else if (['oer', 'ker', 'alb', 'oil_losses', 'kernel_losses'].includes(kode) && currentAng !== null) {
                monthlyTarget = monthlyData.map(d => currentAng);
            }

            const monthlyPointColors = getPointColors(monthlyValues, monthlyTarget.length > 0 ? monthlyTarget : monthlyValues.map(() => 0));
            const monthlyScale = getScaleBounds(monthlyValues, monthlyTarget);

            const monthlyDatasets = [{
                label: 'Realisasi',
                data: monthlyValues,
                backgroundColor: isLine ? 'rgba(18, 84, 79, 0.08)' : monthlyPointColors,
                borderColor: '#12544F',
                borderWidth: 2.5,
                tension: 0.25,
                pointBackgroundColor: monthlyPointColors,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: isLine ? 5.5 : 0,
                pointHoverRadius: isLine ? 8 : 0,
                pointHitRadius: 35,
                type: isLine ? 'line' : 'bar',
                fill: false
            }];

            if (monthlyTarget.length > 0) {
                monthlyDatasets.push({
                    label: 'Target',
                    data: monthlyTarget,
                    borderColor: '#D97706',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    type: 'line',
                    fill: false,
                    pointRadius: 0,
                    pointHoverRadius: 0,
                    pointHitRadius: 0
                });
            }

            const monthlyEl = document.getElementById('monthlyChart');
            if (monthlyEl) {
                new Chart(monthlyEl, {
                    type: isLine ? 'line' : 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: monthlyDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        resizeDelay: 50,
                        onHover: function(event, activeElements) {
                            const target = event.native ? event.native.target : (event.chart ? event.chart.canvas : null);
                            if (target) {
                                target.style.cursor = (activeElements && activeElements.length) ? 'pointer' : 'default';
                            }
                        },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        scales: {
                            y: {
                                min: monthlyScale.min,
                                max: monthlyScale.max,
                                title: {
                                    display: true,
                                    text: satuan,
                                    color: '#6b7280',
                                    font: { size: 11, weight: 'bold' }
                                },
                                ticks: {
                                    stepSize: monthlyScale.step,
                                    callback: function(value) {
                                        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: dec }).format(value);
                                    }
                                },
                                grid: {
                                    color: 'rgba(243, 244, 246, 1)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Periode Bulan',
                                    color: '#9ca3af',
                                    font: { size: 10 }
                                },
                                ticks: {
                                    maxRotation: 45,
                                    autoSkip: false,
                                    font: { size: 10 }
                                },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false,
                                position: 'nearest',
                                backgroundColor: 'rgba(15, 23, 42, 0.94)',
                                titleColor: '#ffffff',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyColor: '#f1f5f9',
                                bodyFont: { size: 12 },
                                borderColor: 'rgba(255, 255, 255, 0.15)',
                                borderWidth: 1,
                                padding: 10,
                                cornerRadius: 6,
                                displayColors: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                usePointStyle: true,
                                callbacks: {
                                    title: function(items) {
                                        if (!items || items.length === 0) return '';
                                        return 'Periode: ' + items[0].label;
                                    },
                                    label: function(ctx) {
                                        const val = (ctx.parsed && ctx.parsed.y !== null && ctx.parsed.y !== undefined) ? ctx.parsed.y : ctx.raw;
                                        if (val === null || val === undefined || isNaN(val)) return '';
                                        const ds = ctx.dataset.label || '';
                                        return ' ' + ds + ': ' + new Intl.NumberFormat('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }).format(val) + ' ' + satuan;
                                    },
                                    afterBody: function(items) {
                                        if (items && items.length > 0) {
                                            const idx = items[0].dataIndex;
                                            const r = monthlyValues[idx];
                                            const an = monthlyTarget[idx];
                                            if (r !== undefined && r !== null && an !== undefined && an !== null && an > 0) {
                                                const ach = isReversed ? (r > 0 ? (an / r) * 100 : 100) : (r / an) * 100;
                                                const status = ach >= 100 ? '✅ Tercapai' : (ach >= 90 ? '⚠️ Waspada' : '❌ Di Bawah Target');
                                                return '🎯 Ach: ' + ach.toFixed(2) + '% (' + status + ')';
                                            }
                                        }
                                        return '';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endif
</x-app-layout>