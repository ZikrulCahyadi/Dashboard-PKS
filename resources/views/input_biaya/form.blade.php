<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            Input Biaya
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded shadow-sm">
                    <div class="text-red-700 font-bold mb-2">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border-t-4 border-green-600 mb-8">
                <form method="POST" action="{{ route('input.biaya.store') }}" class="p-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                            <select id="tipe" name="tipe" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200" onchange="reloadForm()">
                                <option value="realisasi" {{ old('tipe', $tipe) == 'realisasi' ? 'selected' : '' }}>Realisasi</option>
                                <option value="anggaran" {{ old('tipe', $tipe) == 'anggaran' ? 'selected' : '' }}>Anggaran</option>
                            </select>
                        </div>
                        <div>
                            <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select id="tahun" name="tahun" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200" onchange="reloadForm()">
                                @foreach($availableYears as $y)
                                    <option value="{{ $y }}" {{ old('tahun', $tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                            <select id="bulan" name="bulan" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200" onchange="reloadForm()">
                                @foreach($availableMonths as $num => $name)
                                    <option value="{{ $num }}" {{ old('bulan', $bulan) == $num ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-green-800 mb-4 border-b pb-2">Nilai Biaya</h3>
                    
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total biaya (Rp'000)</label>
                            <input type="text" name="biaya_k" value="{{ old('biaya_k', $biayaK) }}" required
                                   class="w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200"
                                   placeholder="Contoh: 1500000.50">
                            <p class="text-xs text-gray-500 mt-1">* Sistem akan menyimpan dengan dikali 1.000.</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-8 rounded shadow transition duration-150 ease-in-out">
                            Simpan Biaya
                        </button>
                    </div>
                </form>
            </div>

            <!-- Table Section for Status -->
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border-t-4 border-blue-600">
                <div class="p-6 bg-blue-50 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-blue-900">Status Pengisian Biaya Tahun {{ $tahun }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-blue-900 text-white">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left font-bold tracking-wider border-r border-blue-800 uppercase">Bulan</th>
                                <th scope="col" class="px-6 py-4 text-center font-bold tracking-wider border-r border-blue-800 uppercase">Realisasi</th>
                                <th scope="col" class="px-6 py-4 text-center font-bold tracking-wider uppercase">Anggaran</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($statusList as $m => $status)
                                <tr class="hover:bg-blue-50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 font-medium">
                                        {{ $status['nama_bulan'] }}
                                    </td>
                                    
                                    <!-- Realisasi -->
                                    <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200 text-center">
                                        @if(!$status['realisasi']['exists'])
                                            <span class="text-gray-400 italic text-xs">Belum ada data produksi</span>
                                        @elseif($status['realisasi']['filled'])
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Sudah diisi</span>
                                                <a href="{{ route('input.biaya', ['tipe' => 'realisasi', 'tahun' => $tahun, 'bulan' => $m]) }}" class="text-blue-600 hover:text-blue-900 text-xs bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</a>
                                            </div>
                                        @else
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Belum diisi</span>
                                                <a href="{{ route('input.biaya', ['tipe' => 'realisasi', 'tahun' => $tahun, 'bulan' => $m]) }}" class="text-blue-600 hover:text-blue-900 text-xs bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Isi Sekarang</a>
                                            </div>
                                        @endif
                                    </td>
                                    
                                    <!-- Anggaran -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if(!$status['anggaran']['exists'])
                                            <span class="text-gray-400 italic text-xs">Belum ada data produksi</span>
                                        @elseif($status['anggaran']['filled'])
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Sudah diisi</span>
                                                <a href="{{ route('input.biaya', ['tipe' => 'anggaran', 'tahun' => $tahun, 'bulan' => $m]) }}" class="text-blue-600 hover:text-blue-900 text-xs bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</a>
                                            </div>
                                        @else
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">Belum diisi</span>
                                                <a href="{{ route('input.biaya', ['tipe' => 'anggaran', 'tahun' => $tahun, 'bulan' => $m]) }}" class="text-blue-600 hover:text-blue-900 text-xs bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Isi Sekarang</a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        function reloadForm() {
            const tipe = document.getElementById('tipe').value;
            const tahun = document.getElementById('tahun').value;
            const bulan = document.getElementById('bulan').value;
            window.location.href = '?tipe=' + tipe + '&tahun=' + tahun + '&bulan=' + bulan;
        }
    </script>
</x-app-layout>

