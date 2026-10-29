<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            Preview Import Excel
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Periode Data: <span class="font-bold text-green-700">{{ $tahun }} - Bulan {{ $bulan }}</span></h3>
                </div>
                <div class="self-end sm:self-auto">
                    <a href="{{ route('input.index') }}" class="text-gray-600 hover:text-gray-900 underline">Batal Import</a>
                </div>
            </div>

            @if(count($errors) > 0)
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <h4 class="font-bold mb-2">Terdapat Error pada File Excel:</h4>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <div class="mt-4 text-sm font-semibold">Silakan perbaiki file Excel Anda lalu upload kembali.</div>
                </div>
            @endif

            @if(count($warnings) > 0)
                <div class="mb-6 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded shadow-sm">
                    <h4 class="font-bold mb-2">Peringatan (Warning):</h4>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($warnings as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                    <div class="mt-4 text-sm font-semibold">Data peringatan ini tetap bisa disimpan, namun mungkin menghasilkan achievement kosong (null).</div>
                </div>
            @endif

            @if($isExists)
                <div class="mb-6 bg-blue-100 border-l-4 border-blue-500 text-blue-800 p-4 rounded shadow-sm">
                    <h4 class="font-bold mb-2">Pemberitahuan:</h4>
                    <p class="text-sm">Data KPI untuk periode <strong>Tahun {{ $tahun }} Bulan {{ $bulan }}</strong> sudah ada di sistem. Menyimpan data ini akan <strong>menimpa (overwrite)</strong> data yang sudah ada.</p>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-8 overflow-hidden">
                <div class="p-6 bg-white border-b border-gray-100 overflow-x-auto">
                    <table class="table-custom-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Indikator</th>
                                <th class="text-right">Realisasi S.D.</th>
                                <th class="text-right">Anggaran S.D.</th>
                                <th class="text-right">Achievement (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($previewData as $row)
                            <tr>
                                <td>{{ $row['kode'] }}</td>
                                <td>{{ $row['label'] }}</td>
                                <td class="text-right font-semibold text-gray-800">
                                    {{ $row['realisasi'] !== null ? number_format($row['realisasi'], 2, ',', '.') : '-' }}
                                </td>
                                <td class="text-right font-semibold text-gray-800">
                                    {{ $row['anggaran'] !== null ? number_format($row['anggaran'], 2, ',', '.') : '-' }}
                                </td>
                                <td class="text-right font-bold">
                                    @php
                                        $achColors = \App\Helpers\UIHelper::getAchievementColors($row['achievement']);
                                    @endphp
                                    <span class="inline-flex items-center justify-center min-w-[70px] text-xs font-black {{ $achColors['bg'] }} {{ $achColors['text'] }} border {{ $achColors['border'] }} rounded-full px-2 py-1">
                                        {{ $row['achievement'] !== null ? number_format($row['achievement'], 2, ',', '.') . '%' : '-' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if(count($errors) === 0)
            <div class="flex justify-end mb-8">
                <form method="POST" action="{{ route('input.import') }}">
                    @csrf
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="file_name" value="{{ $fileName }}">
                    <input type="hidden" name="import_data" value="{{ json_encode($importData) }}">
                    
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menyimpan data ini?{{ $isExists ? ' Data lama pada periode ini akan ditimpa!' : '' }}')" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 bg-green-700 border border-transparent rounded-md font-bold text-sm text-white uppercase tracking-widest hover:bg-green-800 focus:outline-none focus:border-green-900 focus:ring ring-green-300 shadow-lg">
                        Simpan ke Sistem
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>

