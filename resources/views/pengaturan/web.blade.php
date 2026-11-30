<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#12544F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Manajemen Web & Logo
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Pengelolaan identitas aplikasi, nama sistem, serta upload dan pergantian logo website.</p>
            </div>
            <div>
                <form action="{{ route('pengaturan.web.logo.reset_default') }}" method="POST" onsubmit="return confirm('Kembalikan logo ke logo standar bawaan sistem?')">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 shadow-2xs transition flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Reset Logo Standar</span>
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2 text-xs font-medium">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-sm font-bold">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2 text-xs font-medium">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-rose-600 hover:text-rose-800 text-sm font-bold">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    Terdapat kesalahan dalam pengisian:
                </p>
                <ul class="list-disc list-inside pl-1 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Grid: Ubah Nama Aplikasi & Ganti Logo -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Kolom Kiri: Form Ubah Nama Aplikasi (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-[#12544F] rounded-full"></span>
                            Ubah Nama Aplikasi
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Teks nama yang tampil di sebelah logo sidebar dan judul tab browser.</p>
                    </div>

                    <form action="{{ route('pengaturan.web.app_name') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Aplikasi / Judul Web</label>
                            <input type="text" name="app_name" value="{{ old('app_name', $appName) }}" required maxlength="100"
                                   class="w-full text-xs rounded-lg border-gray-300 focus:border-[#12544F] focus:ring-[#12544F] py-2.5 px-3 shadow-xs" 
                                   placeholder="Contoh: Mill Performance">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold text-white bg-[#12544F] hover:bg-[#0d3b37] rounded-xl shadow-xs transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Nama Aplikasi</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan: Form Ganti Logo Langsung (7 cols) -->
            <div class="lg:col-span-7 space-y-6">

                <!-- Form Ganti Logo -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-5 sm:p-6 space-y-4" x-data="logoUploader()">
                    <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-[#12544F] rounded-full"></span>
                                Ganti Logo Website
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">Pilih file logo baru untuk langsung mengganti logo aktif pada sistem.</p>
                        </div>
                        <span class="text-[11px] font-medium text-gray-400">PNG, JPG, WEBP, SVG (Maks 2MB)</span>
                    </div>

                    <!-- Preview Logo Aktif Saat Ini -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-20 bg-white border border-gray-200 rounded-lg p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                <img src="{{ \App\Models\AppSetting::getLogoUrl() }}" alt="Current Logo" class="max-h-full max-w-full object-contain" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-bold text-gray-800">{{ $activeLogo?->judul ?: 'Logo Standar Sistem' }}</p>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-0.5">Tampil pada header aplikasi, login, dan sidebar.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 self-end sm:self-center">
                            @if($activeLogo && !$activeLogo->is_default)
                                <form action="{{ route('pengaturan.web.logo.destroy', $activeLogo->id) }}" method="POST" onsubmit="return confirm('Hapus logo ini dan kembalikan ke logo standar bawaan sistem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus Logo</span>
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] text-gray-400 font-medium italic">Logo Default Sistem</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('pengaturan.web.logo.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Dropzone & File Input -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Pilih File Logo Baru <span class="text-rose-500">*</span>
                            </label>

                            <div class="relative border-2 border-dashed border-gray-300 hover:border-[#12544F] rounded-2xl p-8 transition-all text-center bg-gray-50/50 hover:bg-emerald-50/30 flex flex-col items-center justify-center cursor-pointer"
                                 @click="$refs.fileInput.click()">
                                
                                <input type="file" name="logo_file" x-ref="fileInput" @change="previewImage($event)" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="hidden" required />

                                <!-- Preview jika file dipilih -->
                                <template x-if="imageUrl">
                                    <div class="space-y-3">
                                        <div class="inline-flex items-center justify-center p-2.5 bg-white border border-gray-200 rounded-xl shadow-sm">
                                            <img :src="imageUrl" alt="Preview" class="h-24 w-auto object-contain max-h-28 max-w-56" />
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            <span class="font-bold text-gray-800" x-text="fileName"></span> 
                                            <span class="text-gray-400 font-mono" x-text="'(' + fileSize + ')'"></span>
                                        </div>
                                        <p class="text-[11px] text-[#12544F] font-semibold underline">Klik untuk memilih file lain</p>
                                    </div>
                                </template>

                                <!-- Icon & Petunjuk jika belum ada file -->
                                <template x-if="!imageUrl">
                                    <div class="space-y-2.5">
                                        <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100/70 text-[#12544F] flex items-center justify-center shadow-xs">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-700">Klik di sini untuk memilih gambar logo</p>
                                            <p class="text-[11px] text-gray-400 mt-1">Disarankan gambar format PNG dengan latar transparan atau putih</p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="pt-2 flex items-center gap-3">
                            <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-[#12544F] hover:bg-[#0d3b37] rounded-xl shadow-xs transition duration-150 flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Simpan & Terapkan Logo Baru</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

        <!-- Card: Riwayat / Koleksi Logo Website -->
        @if(isset($logos) && $logos->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-5 sm:p-6 space-y-4">
                <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-[#12544F] rounded-full"></span>
                            Koleksi & Riwayat Logo
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Daftar logo yang tersimpan. Anda dapat langsung mengganti logo aktif atau menghapus logo yang tidak terpakai.</p>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">{{ $logos->count() }} Logo Tersimpan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 pt-2">
                    @foreach($logos as $logo)
                        <div class="border {{ $logo->is_active ? 'border-[#12544F] bg-emerald-50/20 ring-1 ring-[#12544F]/30' : 'border-gray-200 bg-white' }} rounded-xl p-4 flex flex-col justify-between transition-all hover:shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-semibold text-gray-700 truncate max-w-[130px]" title="{{ $logo->judul }}">{{ $logo->judul }}</span>
                                @if($logo->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @elseif($logo->is_default)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 shrink-0">
                                        Standar
                                    </span>
                                @endif
                            </div>

                            <div class="h-20 w-full bg-gray-50/80 rounded-lg p-2 flex items-center justify-center border border-gray-100">
                                <img src="{{ $logo->url }}" alt="{{ $logo->judul }}" class="max-h-full max-w-full object-contain" />
                            </div>

                            <div class="text-[11px] text-gray-400 flex items-center justify-between border-t border-gray-100 pt-2">
                                <span>{{ $logo->formatted_size }}</span>
                                <span>{{ $logo->created_at ? $logo->created_at->format('d/m/Y') : '-' }}</span>
                            </div>

                            <div class="flex items-center gap-2 pt-1 border-t border-gray-100">
                                @if(!$logo->is_active)
                                    <form action="{{ route('pengaturan.web.logo.set_active', $logo->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full py-1.5 px-2 text-[11px] font-semibold text-[#12544F] bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition text-center cursor-pointer">
                                            Jadikan Aktif
                                        </button>
                                    </form>
                                @else
                                    <span class="flex-1 text-center py-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50/50 rounded-lg">
                                        Sedang Dipakai
                                    </span>
                                @endif

                                @if(!$logo->is_default)
                                    <form action="{{ route('pengaturan.web.logo.destroy', $logo->id) }}" method="POST" onsubmit="return confirm('Hapus logo &quot;{{ $logo->judul }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Logo" class="p-1.5 text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    <script>
        function logoUploader() {
            return {
                imageUrl: '',
                fileName: '',
                fileSize: '',
                previewImage(e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    this.fileName = file.name;
                    this.fileSize = file.size >= 1048576 
                        ? (file.size / 1048576).toFixed(2) + ' MB' 
                        : (file.size / 1024).toFixed(1) + ' KB';

                    const reader = new FileReader();
                    reader.onload = (event) => {
                        this.imageUrl = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            };
        }
    </script>
</x-app-layout>
