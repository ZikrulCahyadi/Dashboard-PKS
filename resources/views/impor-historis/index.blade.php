<x-app-layout>
<div class="px-6 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Impor Data Historis</h1>
        <p class="text-gray-600">Unggah file Excel (xlsx/csv) untuk memasukkan nilai historis bulanan.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    
    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <div class="flex items-center mb-6 border-b pb-4">
            <div class="flex-1">
                <h3 class="font-bold text-gray-800">Unduh Template</h3>
                <p class="text-xs text-gray-500 mt-1">Gunakan format file ini untuk memastikan struktur kolom sesuai dengan yang diminta oleh sistem (kode_metrik, tipe, tahun, bulan, nilai).</p>
            </div>
            <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 rounded text-sm hover:bg-gray-200 font-semibold border">Unduh Template</a>
        </div>

        <form action="{{ route('impor-historis.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">Pilih File</label>
                <input type="file" name="file" accept=".csv, .xlsx, .xls" required class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded file:border-0
                    file:text-sm file:font-semibold
                    file:bg-[#12544F] file:text-white
                    hover:file:bg-[#0d3b37]
                    border border-gray-300 rounded
                "/>
            </div>
            
            <div class="flex justify-end mt-6">
                <button type="submit" class="px-4 py-2 bg-[#12544F] text-white rounded font-bold hover:bg-[#0d3b37] shadow">
                    Mulai Impor
                </button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
