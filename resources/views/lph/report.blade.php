<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Laporan Pengolahan Harian (LPH)
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Format LPH Asli Pabrik Kelapa Sawit (Sumber: Sheet LPH)</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('lph.index') }}" class="flex items-center gap-2">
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

    <div class="space-y-6" id="lph-report-container" x-data="{
        search: ''
    }">

        <!-- Toolbar: Pencarian Cepat + Tombol Cetak -->
        <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3 bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm" data-no-capture="true">
            <div class="flex-1 max-w-md relative">
                <input type="text" x-model="search" placeholder="Cari uraian / nama baris..." 
                       class="w-full text-xs pl-9 pr-4 py-2 border-gray-300 rounded-lg focus:border-[#12544F] focus:ring-[#12544F] shadow-sm">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button onclick="window.print()" data-no-capture="true" class="text-xs font-bold text-gray-700 bg-white hover:bg-gray-100 border border-gray-300 px-3.5 py-2 rounded-lg transition flex items-center gap-1.5 shadow-sm focus:outline-none">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak
                </button>
            </div>
        </div>

        @if(!$upload)
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                @if(empty($availableDates))
                    Belum ada data Laporan LPH yang di-upload ke sistem. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @else
                    Data Laporan LPH belum tersedia untuk tanggal <strong>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</strong>. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @endif
            </div>
        @else

        <!-- Content Area yang Bisa Disalin / Dicetak -->
        <div id="lph-report-content" class="space-y-4 bg-[#F4F7F6]">

            @php
                // Helper format angka sesuai satuan & seksi
                $formatVal = function($val, $satuan, $isSeksiLosses = false) {
                    if ($val === null) return '-';
                    $sat = strtoupper(trim((string)$satuan));
                    
                    if ($isSeksiLosses) {
                        return number_format($val, 3, ',', '.');
                    }

                    if (in_array($sat, ['KG', 'ORANG', 'UNIT', 'TRIP', 'LORI', 'KW'])) {
                        return number_format($val, 0, ',', '.');
                    } elseif (in_array($sat, ['TON', 'JAM', 'TON/JAM', 'JAM/HARI', 'KG/TON', 'LITER'])) {
                        return number_format($val, 2, ',', '.');
                    } elseif (str_contains($sat, '%') || str_contains($sat, 'RASIO')) {
                        return number_format($val, 2, ',', '.');
                    } else {
                        // default
                        return number_format($val, 2, ',', '.');
                    }
                };
            @endphp

            @foreach($seksiList as $seksiKey => $seksiTitle)
                @php
                    $barisList = $barisPerSeksi[$seksiKey] ?? collect();
                    $isLosses = ($seksiKey === 'VI');
                    $isGenset = ($seksiKey === 'VII');
                @endphp

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden lph-seksi-card"
                     x-show="search === '' || $el.querySelectorAll('.lph-row-item:not([style*=\'display: none\'])').length > 0">
                    
                    <!-- Header Seksi -->
                    <div class="px-5 py-3.5 bg-[#12544F] text-white flex items-center select-none">
                        <h3 class="text-xs font-bold uppercase tracking-wider">{{ $seksiTitle }}</h3>
                    </div>

                    <!-- Body Seksi -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead>
                                <tr class="bg-gray-100 text-gray-700">
                                    <th class="px-4 py-2.5 text-left font-bold uppercase tracking-wider w-1/3">Uraian</th>
                                    <th class="px-2 py-2.5 text-center font-bold uppercase tracking-wider w-16">Sat</th>
                                    @if($isGenset)
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Konsumsi BBM H.I</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">BBM s.d. H.I</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">BBM s.d. B.I</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Rasio s.d. H.I (Lt/HM)</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Rasio s.d. B.I (Lt/HM)</th>
                                    @elseif($isLosses)
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Hari Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">s.d. Hari Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">STD</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">s.d. Bulan Ini</th>
                                    @else
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Hari Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">s.d. Hari Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Ang. Bulan Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Real s.d. Bulan Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Ang. s.d. Bulan Ini</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase tracking-wider">Ang. Setahun</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($barisList as $idx => $b)
                                    @php
                                        $isInduk = ($b->tingkat === 'induk');
                                        $hasIndicator = !empty($b->kode_indikator);
                                        $allEmpty = ($b->hari_ini === null && $b->sd_hari_ini === null && $b->ang_bulan_ini === null && $b->real_sd_bulan_ini === null && $b->ang_sd_bulan_ini === null && $b->ang_setahun === null);
                                    @endphp
                                    <tr class="lph-row-item {{ $isInduk ? 'bg-gray-50/70 font-bold text-gray-900' : 'bg-white text-gray-800' }} hover:bg-green-50 transition-colors {{ $hasIndicator ? 'cursor-pointer hover:bg-emerald-50' : '' }}"
                                        x-show="search === '' || '{{ strtolower(addslashes($b->label . ' ' . $b->nomor)) }}'.includes(search.toLowerCase())"
                                        @if($hasIndicator) onclick="window.location='{{ route('dashboard.detail', ['kode' => $b->kode_indikator, 'tanggal' => $selectedDate]) }}'" @endif>
                                        
                                        <!-- Uraian -->
                                        <td class="px-4 py-2 whitespace-nowrap {{ $isInduk ? 'font-bold' : 'pl-8 font-normal text-gray-700' }}">
                                            <div class="flex items-center gap-1.5">
                                                @if($b->nomor)
                                                    <span class="text-gray-500 font-semibold">{{ $b->nomor }}</span>
                                                @endif
                                                <span>{{ $b->label }}</span>
                                                @if($hasIndicator)
                                                    <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-[#12544F] text-white shadow-xs" title="Indikator Dashboard - Klik untuk detail">
                                                        KPI
                                                    </span>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Satuan -->
                                        <td class="px-2 py-2 text-center text-gray-500 whitespace-nowrap">
                                            {{ $b->satuan ?: '-' }}
                                        </td>

                                        @if($isGenset)
                                            <!-- Konsumsi BBM H.I -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $b->hari_ini !== null ? ($b->hari_ini > 0 ? number_format($b->hari_ini, 0, ',', '.') : '-') : '-' }}
                                            </td>

                                            <!-- BBM s.d. H.I -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $b->sd_hari_ini !== null ? ($b->sd_hari_ini > 0 ? number_format($b->sd_hari_ini, 0, ',', '.') : '-') : '-' }}
                                            </td>

                                            <!-- BBM s.d. B.I -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-bold {{ $isInduk ? 'text-[#12544F]' : '' }}">
                                                {{ $b->real_sd_bulan_ini !== null ? ($b->real_sd_bulan_ini > 0 ? number_format($b->real_sd_bulan_ini, 0, ',', '.') : '-') : '-' }}
                                            </td>

                                            <!-- Rasio s.d. H.I -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $b->ang_sd_bulan_ini !== null ? ($b->ang_sd_bulan_ini > 0 ? number_format($b->ang_sd_bulan_ini, 2, ',', '.') : '-') : '-' }}
                                            </td>

                                            <!-- Rasio s.d. B.I -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $b->ang_setahun !== null ? ($b->ang_setahun > 0 ? number_format($b->ang_setahun, 2, ',', '.') : '-') : '-' }}
                                            </td>
                                        @else
                                            <!-- Hari Ini -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $formatVal($b->hari_ini, $b->satuan, $isLosses) }}
                                            </td>

                                            <!-- s.d. Hari Ini -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $formatVal($b->sd_hari_ini, $b->satuan, $isLosses) }}
                                            </td>

                                            <!-- Ang. Bulan Ini / STD -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-medium">
                                                {{ $formatVal($b->ang_bulan_ini, $b->satuan, $isLosses) }}
                                            </td>

                                            <!-- Real s.d. Bulan Ini -->
                                            <td class="px-3 py-2 text-right whitespace-nowrap font-bold {{ $isInduk ? 'text-[#12544F]' : '' }}">
                                                {{ $formatVal($b->real_sd_bulan_ini, $b->satuan, $isLosses) }}
                                            </td>

                                            @if(!$isLosses)
                                                <!-- Ang. s.d. Bulan Ini -->
                                                <td class="px-3 py-2 text-right whitespace-nowrap text-gray-600 font-medium">
                                                    {{ $formatVal($b->ang_sd_bulan_ini, $b->satuan, false) }}
                                                </td>

                                                <!-- Ang. Setahun -->
                                                <td class="px-3 py-2 text-right whitespace-nowrap text-gray-600 font-medium">
                                                    {{ $formatVal($b->ang_setahun, $b->satuan, false) }}
                                                </td>
                                            @endif
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $isLosses ? 6 : ($isGenset ? 7 : 8) }}" class="px-4 py-3 text-center text-gray-400 italic">
                                            Tidak ada data untuk seksi ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

        </div>

        @endif
    </div>

    <!-- Stylesheet Cetak (Print) Rapi A4 Landscape -->
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 9pt !important;
            }
            header, aside, [data-no-capture="true"], .fixed, button, input {
                display: none !important;
            }
            .lph-seksi-card {
                box-shadow: none !important;
                border: 1px solid #94a3b8 !important;
                page-break-inside: avoid;
                margin-bottom: 12px !important;
            }
            table {
                font-size: 8pt !important;
            }
            th, td {
                padding: 3px 6px !important;
            }
            .bg-\[\#12544F\] {
                background-color: #12544F !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</x-app-layout>
