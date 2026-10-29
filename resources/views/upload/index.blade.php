<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-900 leading-tight">Upload Data Laporan</h2>
            <p class="text-sm text-gray-400 mt-0.5">Unggah dokumen Excel untuk memperbarui data KPI pada Dashboard</p>
        </div>
    </x-slot>

    <style>
        .upload-zone { transition: border-color 0.2s ease, background-color 0.2s ease; }
        .file-card { animation: slideIn 0.2s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
        .drop-idle { border: 2px dashed #e5e7eb; }
        .drop-idle:hover { border-color: var(--accent); background: var(--accent-bg); }
        .drop-active { border: 2px dashed var(--accent); background: var(--accent-bg); }

        /* Subtle dropzone pulse on transform and opacity during drag-over */
        @keyframes dropPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.015); opacity: 0.95; }
        }
        .drop-pulse {
            animation: dropPulse 1.2s ease-in-out infinite;
        }

        /* Animated SVG Checkmark on success: stroke-dashoffset 500ms */
        .animated-check-path {
            stroke-dasharray: 24;
            stroke-dashoffset: 24;
            animation: drawCheck 500ms ease-out forwards;
        }
        @keyframes drawCheck {
            to { stroke-dashoffset: 0; }
        }

        /* History items fade-in */
        @keyframes historyRowFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .history-item {
            animation: historyRowFadeIn 300ms ease-out forwards;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .history-item:hover { background: #f8fafc; transform: translateX(2px); }
    </style>

    <div class="p-2">
        @if(session('success'))
            <div class="mb-6 flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl">
                <svg class="w-6 h-6 mt-0.5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" class="opacity-25" />
                    <path class="animated-check-path" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12.5l2.8 2.8 5.2-5.2" />
                </svg>
                <div><p class="font-semibold text-sm">Berhasil!</p><p class="text-sm mt-0.5 text-emerald-700">{{ session('success') }}</p></div>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl">
                <svg class="w-5 h-5 mt-0.5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <div><p class="font-semibold text-sm">Gagal!</p><p class="text-sm mt-0.5 text-red-700">{{ session('error') }}</p></div>
            </div>
        @endif

                {{-- ═══ Panduan & Ketentuan Format Excel ═══ --}}
        <div x-data="{ openGuide: true }" class="mb-6 bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
            <button type="button" @click="openGuide = !openGuide" class="w-full px-6 py-4 flex items-center justify-between bg-gradient-to-r from-emerald-50/70 via-white to-amber-50/30 hover:bg-emerald-50/90 transition text-left">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#12544F] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            Petunjuk Format &amp; Ketentuan Upload File Excel
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">Penting</span>
                        </h4>
                        <p class="text-xs text-gray-500 mt-0.5">Panduan agar data terbaca akurat dan sistem tidak gagal saat mengekstrak metrik KPI</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="text-xs font-semibold text-[#12544F]" x-text="openGuide ? 'Tutup Panduan' : 'Buka Panduan'">Tutup Panduan</span>
                    <svg class="w-4 h-4 text-[#12544F] transition-transform duration-200" :class="openGuide ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openGuide" x-cloak class="p-6 border-t border-gray-100 bg-white space-y-5 text-xs text-gray-700">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-amber-900">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div class="space-y-1">
                        <p class="font-bold text-sm text-amber-900">PERINGATAN TATA LETAK KOLOM &amp; NAMA SHEET:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs text-amber-800">
                            <li><strong>Jangan menyisipkan (insert) kolom baru</strong> di antara kolom-kolom utama karena sistem membaca data berdasarkan huruf kolom standar pabrik.</li>
                            <li><strong>Jangan mengubah nama sheet utama</strong> (harus memuat teks <code>LPH</code> untuk laporan harian, dan <code>6.2</code> atau <code>Biaya Langsung</code> untuk file MRP).</li>
                            <li>Jika tata letak kolom digeser ke kiri/kanan, data yang terbaca bisa menjadi <code>0</code> atau keliru kolom.</li>
                        </ul>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                    {{-- Ketentuan LPH --}}
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/30 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#12544F]"></span>
                            <h5 class="font-bold text-[#12544F] text-sm">1. Ketentuan File LPH (Laporan Harian)</h5>
                        </div>
                        <ul class="space-y-1.5 text-gray-600 pl-4 list-disc">
                            <li><strong>Nama Sheet Utama:</strong> Wajib bernama <code>LPH</code> (atau memuat kata <code>LPH</code>).</li>
                            <li><strong>Posisi Tanggal:</strong> Sel <code>L3</code> (Hari), <code>M4</code> (Bulan), dan <code>N3</code> (Tahun).</li>
                            <li><strong>Kolom Standar:</strong> Kolom <code>C</code> (Uraian), <code>H</code> (Satuan), <code>I</code> (Hari Ini), <code>J</code> (s.d. Hari Ini), <code>L</code> (Real s.d. Bulan Ini), <code>M</code> (Anggaran s.d. Bulan Ini).</li>
                            <li><strong>Sheet Tambahan (Opsional):</strong> <code>Detail_Kirim</code>, <code>Lab</code>, <code>TBS</code>, <code>Rend_M</code>, <code>Rend_D</code>, <code>Prod_M</code> (dibaca otomatis jika tersedia).</li>
                        </ul>
                    </div>

                    {{-- Ketentuan MRP --}}
                    <div class="p-4 rounded-xl border border-orange-200 bg-orange-50/30 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-orange-600"></span>
                            <h5 class="font-bold text-orange-900 text-sm">2. Ketentuan File MRP (Data Biaya)</h5>
                        </div>
                        <ul class="space-y-1.5 text-gray-600 pl-4 list-disc">
                            <li><strong>Sheet Biaya Langsung:</strong> Harus bernama <code>6.2</code> atau memuat teks <code>Biaya Langsung</code>. <em>(Jangan gunakan sheet 6.1 karena memuat biaya tidak langsung).</em></li>
                            <li><strong>Jika Nama Sheet Berbeda:</strong> Anda bisa mengetikkan nama sheet-nya secara langsung pada kolom isian di formulir upload sebelah kanan.</li>
                            <li><strong>Cover Periode:</strong> Bulan dan tahun dibaca dari sheet <code>Cvr</code> (sel <code>G18</code> tahun dan <code>H18</code> bulan).</li>
                            <li><strong>Kolom Biaya:</strong> Kolom <code>B</code> (Kode Akun), <code>C</code> (Nama Akun), <code>P-Q</code> (Rupiah), <code>R-S</code> (Rp/Kg TBS), <code>T</code> (Selisih).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- ═══ LPH Card ═══ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="border-top: 4px solid #12544F;"
                 x-data="{
                    fileName: '',
                    fileSize: '',
                    dragging: false,
                    submitting: false,
                    fileInput: null,
                    setFile(file) {
                        if (!file) return;
                        this.fileName = file.name;
                        this.fileSize = (file.size / 1024).toFixed(0) + ' KB';
                    },
                    clear() {
                        this.fileName = '';
                        this.fileSize = '';
                        this.$refs.lphInput.value = '';
                    }
                 }"
                 @dragover.prevent="dragging=true"
                 @dragleave.prevent="dragging=false"
                 @drop.prevent="dragging=false; setFile($event.dataTransfer.files[0])">

                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-[#12544F]">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 3v18M6 3h12a3 3 0 013 3v12a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Laporan Harian Pabrik <span class="text-[#12544F]">(LPH)</span></h3>
                            <p class="text-xs text-gray-400 mt-0.5">Format: .xlsx / .xls</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <form action="{{ route('upload.lph') }}" method="POST" enctype="multipart/form-data" class="space-y-4" @submit="submitting = true">
                        @csrf

                        {{-- Idle state: drop zone --}}
                        <label x-show="!fileName"
                               class="upload-zone drop-idle flex flex-col items-center justify-center rounded-xl p-8 text-center cursor-pointer"
                               style="--accent:#12544F; --accent-bg:#f0fdf9;"
                               :class="dragging ? 'drop-active drop-pulse' : ''">
                            <svg class="w-9 h-9 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.338-2.32 3.75 3.75 0 013.318 3.818 3.75 3.75 0 01-3.75 3.277H6.75z"/>
                            </svg>
                            <p class="text-sm font-semibold text-[#12544F]">Klik pilih file</p>
                            <p class="text-xs text-gray-400 mt-1">atau drag &amp; drop file Excel ke sini</p>
                            <input x-ref="lphInput" type="file" name="file_lph" class="hidden" accept=".xlsx,.xls"
                                   @change="setFile($event.target.files[0])">
                        </label>

                        {{-- File selected state --}}
                        <div x-show="fileName" x-cloak class="file-card relative flex items-center gap-4 p-4 rounded-xl border-2 border-green-300 bg-green-50">
                            {{-- Excel file icon --}}
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-[#12544F] shadow-sm">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 3v18M6 3h12a3 3 0 013 3v12a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate" x-text="fileName"></p>
                                <p class="text-xs text-gray-400 mt-0.5" x-text="fileSize + ' • Excel Spreadsheet'"></p>
                                <div class="flex items-center gap-1.5 mt-1.5">
                                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                    <p class="text-xs font-semibold text-green-600">Siap diunggah</p>
                                </div>
                            </div>
                            {{-- X button --}}
                            <button type="button" @click="clear()"
                                    class="absolute top-2.5 right-2.5 w-6 h-6 rounded-full bg-gray-200 hover:bg-red-100 hover:text-red-600 text-gray-500 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <button type="submit"
                                :disabled="submitting"
                                :class="submitting ? 'opacity-80 cursor-not-allowed pointer-events-none' : ''"
                                class="w-full flex items-center justify-center gap-2 text-white px-4 py-3 rounded-xl font-semibold text-sm shadow-sm transition-all"
                                style="background:#12544F;" onmouseover="if(!submitting) this.style.background='#0d3b37'" onmouseout="if(!submitting) this.style.background='#12544F'">
                            <template x-if="submitting">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <template x-if="!submitting">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </template>
                            <span x-text="submitting ? 'Memproses...' : 'Upload & Proses LPH'">Upload &amp; Proses LPH</span>
                        </button>
                    </form>

                    @if($lphUploads->count() > 0)
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-3">Riwayat Upload</p>
                        <div class="space-y-2">
                            @foreach($lphUploads->take(3) as $lu)
                            @php $fd = \Carbon\Carbon::parse($lu->tanggal)->translatedFormat('d M Y'); @endphp
                            <div class="history-item flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-100 bg-gray-50">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-[#12544F]">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 3v18M6 3h12a3 3 0 013 3v12a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-800 truncate">{{ $lu->file_name }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">Tgl LPH: {{ $fd }} &bull; {{ $lu->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-[10px] bg-green-100 text-green-700 font-bold px-2 py-0.5 rounded-full shrink-0">✓ OK</span>
                                    <form action="{{ route('upload.lph.destroy', $lu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data LPH tanggal {{ $fd }} ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-gray-400 hover:text-red-600 transition" title="Hapus Data LPH">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ═══ MRP Card (Orange) ═══ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="border-top: 4px solid #ea580c;"
                 x-data="{
                    fileName: '',
                    fileSize: '',
                    dragging: false,
                    submitting: false,
                    setFile(file) {
                        if (!file) return;
                        this.fileName = file.name;
                        this.fileSize = (file.size / 1024).toFixed(0) + ' KB';
                    },
                    clear() {
                        this.fileName = '';
                        this.fileSize = '';
                        this.$refs.mrpInput.value = '';
                    }
                 }"
                 @dragover.prevent="dragging=true"
                 @dragleave.prevent="dragging=false"
                 @drop.prevent="dragging=false; setFile($event.dataTransfer.files[0])">

                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0" style="background:#ea580c;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Data Biaya <span style="color:#ea580c;">(MRP)</span></h3>
                            <p class="text-xs text-gray-400 mt-0.5">Format: .xlsx / .xls</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <form action="{{ route('upload.mrp') }}" method="POST" enctype="multipart/form-data" class="space-y-4" @submit="submitting = true">
                        @csrf

                        <label x-show="!fileName"
                               class="upload-zone drop-idle flex flex-col items-center justify-center rounded-xl p-8 text-center cursor-pointer"
                               style="--accent:#ea580c; --accent-bg:#fff7ed;"
                               :class="dragging ? 'drop-active drop-pulse' : ''">
                            <svg class="w-9 h-9 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.338-2.32 3.75 3.75 0 013.318 3.818 3.75 3.75 0 01-3.75 3.277H6.75z"/>
                            </svg>
                            <p class="text-sm font-semibold" style="color:#ea580c;">Klik pilih file</p>
                            <p class="text-xs text-gray-400 mt-1">atau drag &amp; drop file Excel ke sini</p>
                            <input x-ref="mrpInput" type="file" name="file_mrp" class="hidden" accept=".xlsx,.xls"
                                   @change="setFile($event.target.files[0])">
                        </label>

                        <div x-show="fileName" x-cloak class="file-card relative flex items-center gap-4 p-4 rounded-xl border-2 border-orange-300 bg-orange-50">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm" style="background:#ea580c;">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate" x-text="fileName"></p>
                                <p class="text-xs text-gray-400 mt-0.5" x-text="fileSize + ' • Excel Spreadsheet'"></p>
                                <div class="flex items-center gap-1.5 mt-1.5">
                                    <div class="w-2 h-2 rounded-full bg-orange-500"></div>
                                    <p class="text-xs font-semibold text-orange-600">Siap diunggah</p>
                                </div>
                            </div>
                            <button type="button" @click="clear()"
                                    class="absolute top-2.5 right-2.5 w-6 h-6 rounded-full bg-gray-200 hover:bg-red-100 hover:text-red-600 text-gray-500 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>



                        {{-- Custom Sheet Name Input --}}
                        <div class="pt-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Nama Sheet Biaya Langsung <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <input type="text" name="sheet_mrp" placeholder="Default otomatis: 6.2 atau Biaya Langsung"
                                   class="w-full text-xs px-3 py-2 border border-gray-200 rounded-lg focus:ring-1 focus:ring-orange-500 focus:border-orange-500 bg-gray-50/50">
                            <p class="text-[11px] text-gray-400 mt-1">Kosongkan jika nama sheet di Excel Anda adalah <strong>6.2</strong> atau memuat teks <strong>Biaya Langsung</strong>.</p>
                        </div>

                        <button type="submit"
                                :disabled="submitting"
                                :class="submitting ? 'opacity-80 cursor-not-allowed pointer-events-none' : ''"
                                class="w-full flex items-center justify-center gap-2 text-white px-4 py-3 rounded-xl font-semibold text-sm shadow-sm transition-all"
                                style="background:#ea580c;" onmouseover="if(!submitting) this.style.background='#c2410c'" onmouseout="if(!submitting) this.style.background='#ea580c'">
                            <template x-if="submitting">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <template x-if="!submitting">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </template>
                            <span x-text="submitting ? 'Memproses...' : 'Upload & Proses MRP'">Upload &amp; Proses MRP</span>
                        </button>
                    </form>

                    @if($mrpUploads->count() > 0)
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-3">Riwayat Upload</p>
                        <div class="space-y-2">
                            @foreach($mrpUploads->take(3) as $mu)
                            @php $monthName = \Carbon\Carbon::create()->month($mu->bulan)->translatedFormat('F'); @endphp
                            <div class="history-item flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-100 bg-gray-50">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" style="background:#ea580c;">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-800 truncate">{{ $mu->file_name }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">Periode: {{ $monthName }} {{ $mu->tahun }} &bull; {{ $mu->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-[10px] bg-orange-100 text-orange-700 font-bold px-2 py-0.5 rounded-full shrink-0">✓ OK</span>
                                    <form action="{{ route('upload.mrp.destroy', $mu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data MRP periode {{ $monthName }} {{ $mu->tahun }} ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-gray-400 hover:text-red-600 transition" title="Hapus Data MRP">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
