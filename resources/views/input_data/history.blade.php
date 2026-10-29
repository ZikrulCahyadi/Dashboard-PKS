<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            Riwayat Input Data
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Section -->
            <div class="bg-white shadow-sm sm:rounded-lg mb-6 border-l-4 border-green-600">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="GET" action="{{ route('input.riwayat') }}" class="flex flex-col sm:flex-row items-end gap-4">
                        <div class="w-full sm:w-auto">
                            <label class="block text-sm font-medium text-green-800 mb-1">Tahun</label>
                            <select name="tahun" class="block w-full sm:w-40 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 text-gray-700">
                                <option value="">Semua Tahun</option>
                                @foreach($availableYears as $y)
                                    <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full sm:w-auto mt-4 sm:mt-0">
                            <button type="submit" class="w-full sm:w-auto bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded shadow transition duration-150 ease-in-out">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="table-custom-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Bulan (S.D.)</th>
                                <th class="text-center">Terakhir Diubah</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $row)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 text-center font-bold">{{ $row->tahun }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 text-center">{{ $availableMonths[$row->bulan] ?? $row->bulan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 border-r border-gray-200 text-center text-xs">{{ \Carbon\Carbon::parse($row->last_updated)->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center gap-2">
                                            @php
                                                $editUrl = route('input.index', ['tahun' => $row->tahun, 'bulan' => $row->bulan]);
                                            @endphp
                                            <a href="{{ $editUrl }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition">Edit</a>
                                            
                                            <form action="{{ route('input.destroy', ['tahun' => $row->tahun, 'bulan' => $row->bulan]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data periode ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 whitespace-nowrap text-gray-500 text-center italic">Tidak ada data ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Import Logs Section -->
            <div class="mt-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Riwayat Import Excel</h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-200 text-sm">
                            <thead class="bg-blue-900 text-white">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left font-bold tracking-wider border-r border-blue-800 uppercase">Waktu Import</th>
                                    <th scope="col" class="px-6 py-4 text-left font-bold tracking-wider border-r border-blue-800 uppercase">Pengguna</th>
                                    <th scope="col" class="px-6 py-4 text-left font-bold tracking-wider border-r border-blue-800 uppercase">Nama File</th>
                                    <th scope="col" class="px-6 py-4 text-center font-bold tracking-wider border-r border-blue-800 uppercase">Periode</th>
                                    <th scope="col" class="px-6 py-4 text-center font-bold tracking-wider uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($importLogs ?? [] as $log)
                                    <tr class="hover:bg-blue-50 transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 border-r border-gray-200 text-sm">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 font-medium">{{ $log->user->name ?? 'System' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 border-r border-gray-200 truncate max-w-xs" title="{{ $log->file_name }}">{{ $log->file_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 text-center font-semibold">{{ $log->tahun }} - {{ $availableMonths[$log->bulan] ?? $log->bulan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            @if($log->status == 'Success')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Success</span>
                                            @elseif($log->status == 'Replaced')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Replaced</span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $log->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 whitespace-nowrap text-gray-500 text-center italic">Belum ada riwayat import.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>

