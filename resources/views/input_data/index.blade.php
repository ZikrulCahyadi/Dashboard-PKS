<x-app-layout>

    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            Input Data
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Kiri: Input Manual -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-slate-200/60 overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-gray-100 bg-white">
                        <h3 class="text-lg font-bold text-green-900">Input Manual</h3>
                        <p class="text-sm text-gray-500 mt-1">Pilih periode untuk mengisi form secara manual</p>
                    </div>
                    <div class="p-6 bg-gray-50 flex-1">
                        <form method="GET" action="{{ route('input.index') }}" class="flex flex-col sm:flex-row flex-wrap gap-4 items-end">
                            <div class="flex-1 min-w-[120px]">
                                <label for="tahun" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Tahun</label>
                                <select id="tahun" name="tahun" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm">
                                    @for($y = date('Y') + 1; $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="flex-1 min-w-[150px]">
                                <label for="bulan" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Bulan (S.D.)</label>
                                <select id="bulan" name="bulan" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm">
                                    @foreach($availableMonths as $num => $name)
                                        <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-full sm:w-auto">
                                <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2.5 bg-green-700 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors shadow-sm">
                                    Tampilkan Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Kanan: Import Excel -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-slate-200/60 overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-gray-100 bg-white">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-bold text-blue-900">Import Data Excel</h3>
                                <p class="text-sm text-gray-500 mt-1">Upload file Excel sesuai format</p>
                            </div>
                            <a href="{{ route('input.template') }}" class="text-xs text-blue-700 font-bold hover:underline bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-lg flex items-center gap-1 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh Template
                            </a>
                        </div>
                    </div>
                    <div class="p-6 bg-blue-50/20 flex-1 flex flex-col justify-center">
                        <form method="POST" action="{{ route('input.preview') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                            @csrf
                            <input type="file" name="excel_file" accept=".xlsx, .xls" required class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-blue-100 file:text-blue-800 hover:file:bg-blue-200 border border-gray-200 rounded-xl bg-white shadow-sm cursor-pointer transition-colors">
                            <button type="submit" class="w-full justify-center px-6 py-2.5 bg-blue-600 rounded-xl font-bold text-white hover:bg-blue-700 transition-colors shadow-sm mt-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Upload & Preview
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-slate-200/60 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-white">
                    <h3 class="text-lg font-bold text-gray-900">Form Input: S.D. {{ $availableMonths[$bulan] }} {{ $tahun }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Masukkan data realisasi dan anggaran. Kosongkan jika tidak ada data.</p>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('input.store') }}">
                        @csrf
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="bulan" value="{{ $bulan }}">

                        <div class="overflow-x-auto mb-6 rounded-xl border border-gray-200">
                            <table class="table-custom-striped">
                                <thead>
                                    <tr>
                                        <th class="w-1/3">Uraian / Indikator</th>
                                        <th class="w-1/3">Realisasi S.D. Bulan Ini</th>
                                        <th class="w-1/3">Anggaran S.D. Bulan Ini</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $fields = [
                                            ['key' => 'tbs_kg', 'label' => 'Total TBS Diolah (kg)'],
                                            ['key' => 'cpo_kg', 'label' => 'Total Produksi CPO (kg)'],
                                            ['key' => 'pk_kg', 'label' => 'Total Produksi PK (kg)'],
                                            ['key' => 'jam_olah', 'label' => 'Total Jam Olah (jam)'],
                                            ['key' => 'jam_komersial', 'label' => 'Total Jam Komersial (jam)'],
                                            ['key' => 'total_biaya_rp', 'label' => 'Total Biaya (Rp)'],
                                            ['key' => 'alb', 'label' => 'Rata-rata ALB (%)'],
                                            ['key' => 'oil_losses', 'label' => 'Rata-rata Oil Losses (%)'],
                                            ['key' => 'kernel_losses', 'label' => 'Rata-rata Kernel Losses (%)'],
                                        ];
                                    @endphp

                                    @foreach($fields as $field)
                                        @php
                                            $key = $field['key'];
                                            $valRealisasi = $realisasi ? $realisasi->$key : '';
                                            $valAnggaran = $anggaran ? $anggaran->$key : '';
                                        @endphp
                                        <tr>
                                            <td class="px-6 py-4 whitespace-normal">
                                                <div class="font-medium text-gray-900">{{ $field['label'] }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="text" name="realisasi_{{ $key }}" value="{{ old('realisasi_'.$key, $valRealisasi !== null ? str_replace('.', ',', (string)$valRealisasi) : '') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="text" name="anggaran_{{ $key }}" value="{{ old('anggaran_'.$key, $valAnggaran !== null ? str_replace('.', ',', (string)$valAnggaran) : '') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-3 bg-green-700 border border-transparent rounded-xl font-bold text-white hover:bg-green-800 focus:outline-none transition-colors shadow-md">
                                Simpan Data Manual
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>

