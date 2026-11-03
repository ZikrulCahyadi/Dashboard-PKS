<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    Detail Kirim
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Monitoring Pengiriman CPO, PK, dan Cangkang (Sumber: Sheet Detail_Kirim & LPH Seksi III)</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('pengiriman.index') }}" class="flex items-center gap-2">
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

    <div class="space-y-6" id="pengiriman-page-container">

        @if(!$upload)
            <div class="bg-amber-50 border border-amber-200 p-6 rounded-xl text-center text-amber-800 text-sm">
                @if(empty($availableDates))
                    Belum ada data Detail Kirim yang di-upload ke sistem. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @else
                    Data Detail Kirim belum tersedia untuk tanggal <strong>{{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') : '-' }}</strong>. Silakan upload file LPH pada menu <a href="{{ route('upload.index') }}" class="font-bold underline text-[#12544F]">Upload Laporan</a>.
                @endif
            </div>
        @else

        <div id="area-cetak-pengiriman" class="space-y-6">

            <!-- Top Action & Info Bar -->
            <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm" data-no-capture="true">
                <div class="text-xs text-gray-600">
                    Menampilkan data pengiriman: <span class="font-bold text-[#12544F]">{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</span>
                </div>
            </div>

            <!-- 2. KARTU RINGKASAN PER PRODUK (CPO, PK, Cangkang) + CEK SILANG LPH SEKSI III -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($ringkasan as $k => $item)
                    <div class="bg-white rounded-md border border-gray-200 p-5 shadow-2xs hover:border-gray-300 transition relative overflow-hidden flex flex-col justify-between">
                        <div class="absolute top-0 left-0 right-0 h-1.5" style="background-color: {{ $item['color'] }};"></div>
                        
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $item['label'] }}</span>
                                <span class="text-[11px] font-semibold text-gray-600 bg-gray-100 px-2 py-0.5 rounded-md">
                                    {{ number_format($item['jumlah_truk'], 0, ',', '.') }} Truk
                                </span>
                            </div>

                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-black text-gray-900 tracking-tight">
                                    {{ number_format($item['total_ton'], 2, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold text-gray-500">TON</span>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-0.5">
                                ({{ number_format($item['total_kg'], 0, ',', '.') }} kg s.d. tanggal laporan)
                            </p>
                        </div>

                        <!-- Lencana Cek Silang LPH Seksi III -->
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 text-[11px]">Ref LPH Seksi III:</span>
                                <span class="font-semibold text-gray-700 text-[11px]">{{ number_format($item['lph_ton'], 2, ',', '.') }} Ton</span>
                            </div>

                            @if($k === 'CANGKANG' && $item['boiler_kg'] > 0)
                                <div class="mt-1 flex items-center justify-between text-xs">
                                    <span class="text-gray-500 text-[11px]">Bahan Bakar Boiler:</span>
                                    <span class="font-semibold text-gray-700 text-[11px]">{{ number_format($item['boiler_ton'], 2, ',', '.') }} Ton</span>
                                </div>
                            @endif

                            <div class="mt-2">
                                @if($item['is_cocok'])
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        @if($k === 'CANGKANG' && $item['boiler_kg'] > 0)
                                            Cocok (Kirim {{ number_format($item['total_ton'], 2, ',', '.') }}T + Boiler {{ number_format($item['boiler_ton'], 2, ',', '.') }}T)
                                        @else
                                            Cocok dengan LPH
                                        @endif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        Selisih {{ number_format($item['selisih_kg'], 0, ',', '.') }} kg dari LPH
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 3. GRAFIK PENGIRIMAN HARIAN DENGAN TAB FILTER PRODUK (OPSI A) -->
            <div class="bg-white p-5 rounded-xl border border-gray-200/80 shadow-sm" id="container-grafik-kirim">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 mb-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                            <span id="dotProdukAktif" class="w-2.5 h-2.5 rounded-full bg-[#12544F]"></span>
                            <span id="judulGrafikKirim">Tren Pengiriman Harian: Semua Produk</span>
                        </h3>
                        <p id="subJudulGrafikKirim" class="text-[11px] text-gray-400 mt-0.5">Komposisi volume pengiriman per tanggal olah (Ton)</p>
                    </div>

                    <!-- Tab Filter Produk -->
                    <div class="flex items-center gap-1.5 p-1 bg-gray-100/90 rounded-lg self-start sm:self-auto border border-gray-200/60" data-no-capture="true">
                        <button type="button" onclick="switchKirimTab('SEMUA')" id="tab-kirim-SEMUA"
                                class="tab-kirim-btn px-3 py-1.5 text-xs font-bold rounded-md transition-all shadow-xs bg-[#12544F] text-white">
                            Semua Produk
                        </button>
                        <button type="button" onclick="switchKirimTab('CPO')" id="tab-kirim-CPO"
                                class="tab-kirim-btn px-3 py-1.5 text-xs font-semibold rounded-md transition-all text-gray-600 hover:text-gray-900 hover:bg-white/80">
                            CPO
                        </button>
                        <button type="button" onclick="switchKirimTab('PK')" id="tab-kirim-PK"
                                class="tab-kirim-btn px-3 py-1.5 text-xs font-semibold rounded-md transition-all text-gray-600 hover:text-gray-900 hover:bg-white/80">
                            Palm Kernel
                        </button>
                        <button type="button" onclick="switchKirimTab('CANGKANG')" id="tab-kirim-CANGKANG"
                                class="tab-kirim-btn px-3 py-1.5 text-xs font-semibold rounded-md transition-all text-gray-600 hover:text-gray-900 hover:bg-white/80">
                            Cangkang
                        </button>
                    </div>
                </div>

                <div class="relative w-full h-72 sm:h-80 min-w-0">
                    <canvas id="chartKirimSingle"></canvas>
                </div>
            </div>

            <!-- 4. TABEL REKAP PER KONTRAK -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" id="container-rekap-kontrak">
                <div class="px-6 py-3.5 bg-[#12544F] flex justify-between items-center">
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider">Rekapitulasi Pengiriman Per Kontrak</h3>
                        <p class="text-[11px] text-emerald-100 font-normal">Akumulasi pengiriman per nomor kontrak dan rata-rata mutu tertimbang</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table id="tabel-rekap-kontrak" class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-white uppercase tracking-wider">No. Kontrak</th>
                                <th class="px-3 py-3 text-center font-bold text-white uppercase tracking-wider">Produk</th>
                                <th class="px-3 py-3 text-right font-bold text-white uppercase tracking-wider">Jumlah Truk</th>
                                <th class="px-4 py-3 text-right font-bold text-white uppercase tracking-wider">Total (Ton)</th>
                                <th class="px-4 py-3 text-right font-bold text-white uppercase tracking-wider">Total (Kg)</th>
                                <th class="px-4 py-3 text-right font-bold text-white uppercase tracking-wider">Rata-rata ALB (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($rekapKontrak as $idx => $rk)
                                <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-green-50/25' }} hover:bg-green-100/40 transition-colors">
                                    <td class="px-4 py-2.5 font-bold text-gray-900 whitespace-nowrap">{{ $rk['kontrak'] }}</td>
                                    <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rk['produk'] === 'CPO' ? 'bg-emerald-100 text-emerald-800' : ($rk['produk'] === 'PK' ? 'bg-teal-100 text-teal-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $rk['produk'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-semibold text-gray-800 whitespace-nowrap">
                                        {{ number_format($rk['jumlah_truk'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-black text-[#12544F] whitespace-nowrap">
                                        {{ number_format($rk['total_ton'], 2, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-medium text-gray-600 whitespace-nowrap">
                                        {{ number_format($rk['total_kg'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-bold text-gray-800 whitespace-nowrap">
                                        @if($rk['avg_alb'] !== null)
                                            {{ number_format($rk['avg_alb'], 2, ',', '.') }}%
                                        @else
                                            <span class="text-gray-400 font-normal">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-6 text-center text-gray-500 italic">
                                        Tidak ada data pengiriman kontrak pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 5. TABEL DETAIL TRUK (Filter produk, tanggal, kontrak, pencarian no polisi / DO, urut tanggal, paginasi 50) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" id="container-detail-truk">
                <div class="px-6 py-3.5 bg-[#12544F] flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider">Detail Pengiriman Truk</h3>
                        <p class="text-[11px] text-emerald-100 font-normal">Data manifes DO & mutasi timbangan setiap kendaraan pengangkut</p>
                    </div>
                    <div class="text-xs text-white/80 font-medium">
                        Total {{ number_format($detailTruk->total(), 0, ',', '.') }} transaksi
                    </div>
                </div>

                <!-- Filter Box -->
                <div class="p-4 bg-gray-50 border-b border-gray-200/80" data-no-capture="true">
                    <form method="GET" action="{{ route('pengiriman.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <input type="hidden" name="tanggal" value="{{ $selectedDate }}">

                        <!-- Filter Produk -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Produk</label>
                            <select name="filter_produk" onchange="this.form.submit()" class="w-full text-xs border-gray-300 rounded-lg focus:border-[#12544F] focus:ring-[#12544F] py-1.5 bg-white">
                                <option value="">Semua Produk</option>
                                <option value="CPO" {{ request('filter_produk') === 'CPO' ? 'selected' : '' }}>CPO</option>
                                <option value="PK" {{ request('filter_produk') === 'PK' ? 'selected' : '' }}>PK</option>
                                <option value="CANGKANG" {{ request('filter_produk') === 'CANGKANG' ? 'selected' : '' }}>Cangkang</option>
                            </select>
                        </div>

                        <!-- Filter Tanggal Kirim -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Tgl Kirim</label>
                            <select name="filter_tanggal" onchange="this.form.submit()" class="w-full text-xs border-gray-300 rounded-lg focus:border-[#12544F] focus:ring-[#12544F] py-1.5 bg-white">
                                <option value="">Semua Tanggal</option>
                                @foreach($filterTanggalList as $tgl)
                                    <option value="{{ $tgl }}" {{ request('filter_tanggal') === $tgl ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::parse($tgl)->translatedFormat('d M Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Kontrak -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">No. Kontrak</label>
                            <select name="filter_kontrak" onchange="this.form.submit()" class="w-full text-xs border-gray-300 rounded-lg focus:border-[#12544F] focus:ring-[#12544F] py-1.5 bg-white">
                                <option value="">Semua Kontrak</option>
                                @foreach($filterKontrakList as $kNo)
                                    <option value="{{ $kNo }}" {{ request('filter_kontrak') === $kNo ? 'selected' : '' }}>
                                        {{ $kNo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pencarian Nopol / DO -->
                        <div class="lg:col-span-2">
                            <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Cari No. Polisi / DO</label>
                            <div class="flex gap-2">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: KB8941SI atau 1068..." 
                                       class="flex-1 text-xs border-gray-300 rounded-lg focus:border-[#12544F] focus:ring-[#12544F] py-1.5">
                                <button type="submit" class="px-3.5 py-1.5 bg-[#12544F] text-white text-xs font-bold rounded-lg hover:bg-[#0e433f] transition shadow-sm">
                                    Cari
                                </button>
                                @if(request('filter_produk') || request('filter_tanggal') || request('filter_kontrak') || request('search'))
                                    <a href="{{ route('pengiriman.index', ['tanggal' => $selectedDate]) }}" class="px-2.5 py-1.5 bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-300 transition flex items-center">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Tabel Data Truk -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead>
                            <tr>
                                <th class="px-3 py-3 text-center font-bold text-white uppercase tracking-wider">Tgl Kirim</th>
                                <th class="px-3 py-3 text-left font-bold text-white uppercase tracking-wider">No. DO</th>
                                <th class="px-2 py-3 text-center font-bold text-white uppercase tracking-wider">Produk</th>
                                <th class="px-3 py-3 text-left font-bold text-white uppercase tracking-wider">Kontrak</th>
                                <th class="px-3 py-3 text-center font-bold text-white uppercase tracking-wider">No. Polisi</th>
                                <th class="px-3 py-3 text-right font-bold text-white uppercase tracking-wider">Jumlah (Kg)</th>
                                <th class="px-3 py-3 text-center font-bold text-white uppercase tracking-wider">Tangki/Silo</th>
                                <th class="px-2 py-3 text-right font-bold text-white uppercase tracking-wider">ALB (%)</th>
                                <th class="px-2 py-3 text-right font-bold text-white uppercase tracking-wider">Air (%)</th>
                                <th class="px-2 py-3 text-right font-bold text-white uppercase tracking-wider">Kotoran (%)</th>
                                <th class="px-2 py-3 text-right font-bold text-white uppercase tracking-wider">Broken (%)</th>
                                <th class="px-2 py-3 text-right font-bold text-white uppercase tracking-wider">M&I (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($detailTruk as $idx => $row)
                                <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-green-50/25' }} hover:bg-green-100/40 transition-colors">
                                    <td class="px-3 py-2 text-center text-gray-700 whitespace-nowrap">
                                        {{ $row->tanggal_kirim ? \Carbon\Carbon::parse($row->tanggal_kirim)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-3 py-2 font-medium text-gray-900 whitespace-nowrap">{{ $row->no_do ?: '-' }}</td>
                                    <td class="px-2 py-2 text-center whitespace-nowrap">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $row->produk === 'CPO' ? 'bg-emerald-100 text-emerald-800' : ($row->produk === 'PK' ? 'bg-teal-100 text-teal-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $row->produk }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-gray-700 whitespace-nowrap">{{ $row->no_kontrak ?: '-' }}</td>
                                    <td class="px-3 py-2 text-center font-bold text-gray-900 whitespace-nowrap">{{ $row->no_polisi ?: '-' }}</td>
                                    <td class="px-3 py-2 text-right font-bold text-[#12544F] whitespace-nowrap">
                                        {{ number_format($row->jumlah_kg, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-2 text-center text-gray-600 whitespace-nowrap">{{ $row->tangki_silo ?: '-' }}</td>
                                    <td class="px-2 py-2 text-right text-gray-800 whitespace-nowrap">
                                        {{ $row->alb !== null ? number_format($row->alb, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-right text-gray-800 whitespace-nowrap">
                                        {{ $row->kadar_air !== null ? number_format($row->kadar_air, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-right text-gray-800 whitespace-nowrap">
                                        {{ $row->kadar_kotoran !== null ? number_format($row->kadar_kotoran, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-right text-gray-800 whitespace-nowrap">
                                        {{ $row->broken !== null ? number_format($row->broken, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-right text-gray-800 whitespace-nowrap">
                                        {{ $row->mni !== null ? number_format($row->mni, 2, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="px-6 py-6 text-center text-gray-500 italic">
                                        Tidak ada baris pengiriman truk yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginasi 50 Baris -->
                @if($detailTruk->hasPages())
                    <div class="px-6 py-3 border-t border-gray-200 bg-white" data-no-capture="true">
                        {{ $detailTruk->links() }}
                    </div>
                @endif
            </div>

        </div>

        @endif
    </div>

    <!-- Script Chart.js Pengiriman -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let chartKirimInstance = null;
        let activeKirimTab = 'SEMUA';
        const chartLabels = @json($chartLabels);
        const chartSeries = @json($chartSeries);

        const tabConfig = {
            'SEMUA': {
                title: 'Tren Pengiriman Harian: Semua Produk',
                subtitle: 'Komposisi volume pengiriman per tanggal olah (Ton)',
                dotColor: '#12544F',
                datasets: [
                    {
                        label: 'CPO',
                        data: chartSeries['CPO'] || [],
                        backgroundColor: '#12544F',
                        borderRadius: 3,
                        stack: 'kirim'
                    },
                    {
                        label: 'Palm Kernel',
                        data: chartSeries['PK'] || [],
                        backgroundColor: '#0284c7',
                        borderRadius: 3,
                        stack: 'kirim'
                    },
                    {
                        label: 'Cangkang',
                        data: chartSeries['CANGKANG'] || [],
                        backgroundColor: '#d97706',
                        borderRadius: 3,
                        stack: 'kirim'
                    }
                ],
                showLegend: true
            },
            'CPO': {
                title: 'Tren Pengiriman Harian: CPO (Ton)',
                subtitle: 'Volume pengiriman Crude Palm Oil (CPO) per tanggal olah',
                dotColor: '#12544F',
                datasets: [
                    {
                        label: 'CPO',
                        data: chartSeries['CPO'] || [],
                        backgroundColor: '#12544F',
                        borderRadius: 4,
                        maxBarThickness: 32
                    }
                ],
                showLegend: false
            },
            'PK': {
                title: 'Tren Pengiriman Harian: Palm Kernel (Ton)',
                subtitle: 'Volume pengiriman Palm Kernel (PK) per tanggal olah',
                dotColor: '#0284c7',
                datasets: [
                    {
                        label: 'Palm Kernel',
                        data: chartSeries['PK'] || [],
                        backgroundColor: '#0284c7',
                        borderRadius: 4,
                        maxBarThickness: 32
                    }
                ],
                showLegend: false
            },
            'CANGKANG': {
                title: 'Tren Pengiriman Harian: Cangkang (Ton)',
                subtitle: 'Volume pengiriman produk sampingan (by-product) cangkang per tanggal olah',
                dotColor: '#d97706',
                datasets: [
                    {
                        label: 'Cangkang',
                        data: chartSeries['CANGKANG'] || [],
                        backgroundColor: '#d97706',
                        borderRadius: 4,
                        maxBarThickness: 32
                    }
                ],
                showLegend: false
            }
        };

        function renderSingleKirimChart(tabKey) {
            const ctx = document.getElementById('chartKirimSingle');
            if (!ctx) return;

            const cfg = tabConfig[tabKey] || tabConfig['SEMUA'];

            // Update title, subtitle, and dot
            const titleEl = document.getElementById('judulGrafikKirim');
            const subTitleEl = document.getElementById('subJudulGrafikKirim');
            const dotEl = document.getElementById('dotProdukAktif');
            if (titleEl) titleEl.textContent = cfg.title;
            if (subTitleEl) subTitleEl.textContent = cfg.subtitle;
            if (dotEl) dotEl.style.backgroundColor = cfg.dotColor;

            if (chartKirimInstance) {
                chartKirimInstance.destroy();
            }

            chartKirimInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: cfg.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: cfg.showLegend,
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 11, weight: 'bold' }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const v = context.parsed.y || 0;
                                    return ' ' + context.dataset.label + ': ' + v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Ton';
                                },
                                footer: function(tooltipItems) {
                                    if (tabKey === 'SEMUA') {
                                        let total = 0;
                                        tooltipItems.forEach(item => {
                                            total += item.parsed.y || 0;
                                        });
                                        return 'Total: ' + total.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Ton';
                                    }
                                    return '';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            stacked: (tabKey === 'SEMUA'),
                            ticks: {
                                callback: function(v) { return v.toLocaleString('id-ID') + ' Ton'; },
                                font: { size: 10 }
                            },
                            grid: { color: '#f1f5f9' }
                        },
                        x: {
                            stacked: (tabKey === 'SEMUA'),
                            ticks: { font: { size: 10 }, maxRotation: 45, minRotation: 45 },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        function switchKirimTab(tabKey) {
            activeKirimTab = tabKey;
            
            // Update button styles
            document.querySelectorAll('.tab-kirim-btn').forEach(btn => {
                btn.className = 'tab-kirim-btn px-3 py-1.5 text-xs font-semibold rounded-md transition-all text-gray-600 hover:text-gray-900 hover:bg-white/80';
            });
            const activeBtn = document.getElementById('tab-kirim-' + tabKey);
            if (activeBtn) {
                activeBtn.className = 'tab-kirim-btn px-3 py-1.5 text-xs font-bold rounded-md transition-all shadow-xs bg-[#12544F] text-white';
            }

            renderSingleKirimChart(tabKey);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => renderSingleKirimChart(activeKirimTab));
        } else {
            renderSingleKirimChart(activeKirimTab);
        }

        window.addEventListener('resize', () => {
            if (chartKirimInstance) chartKirimInstance.resize();
        });
    </script>
</x-app-layout>
