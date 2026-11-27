<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Permissions-Policy" content="clipboard-write=(self)">
    <title>{{ \App\Models\AppSetting::getAppName() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
    
    <style>
        [x-cloak] { display: none !important; }
        * { font-family: 'Inter', system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0, 0, 0, 0.25); border-radius: 4px; }
        .main-scroll::-webkit-scrollbar-thumb { background: #155750; }
        
        .sb-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9.5px 14px; border-radius: 8px; width: 100%;
            font-size: 13.5px; font-weight: 500; color: #e2f1ee;
            transition: background 150ms ease, color 150ms ease, transform 150ms ease; cursor: pointer;
            background: transparent; border: none; text-align: left;
            position: relative;
        }
        .sb-link:hover { color: #ffffff; background: rgba(255, 255, 255, 0.09); transform: translateX(2px); }
        .sb-link.on {
            color: #ffffff;
            background: rgba(0, 0, 0, 0.22);
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            border-left: 3px solid #34d399;
        }
        .sb-link.on svg.ico { color: #34d399; }
        
        .sb-sub {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 12px 8px 24px;
            font-size: 12.5px; font-weight: 500; color: #cde4e0;
            border-radius: 6px; transition: background 150ms ease, color 150ms ease, transform 150ms ease;
        }
        .sb-sub:hover { color: #ffffff; background: rgba(255, 255, 255, 0.09); transform: translateX(2px); }
        .sb-sub.on { color: #ffffff; font-weight: 600; background: rgba(0, 0, 0, 0.2); border-left: 2px solid #34d399; }
        .sb-sub svg { width: 15px; height: 15px; opacity: 0.8; }
        .sb-sub:hover svg, .sb-sub.on svg { opacity: 1; }

        /* Button micro-interactions */
        button, .btn {
            transition: transform 150ms ease, background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease, opacity 150ms ease;
        }
        button:active, .btn:active {
            transform: scale(0.98);
        }

        /* Table rows background hover transition */
        table tbody tr {
            transition: background-color 150ms ease;
        }

        /* Page transition fade-in 200ms */
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-fade-in {
            animation: pageFadeIn 200ms ease-out forwards;
        }

        /* Global Toast Animation: masuk geser dari kanan 250ms, keluar fade 200ms */
        #copy-toast {
            transform: translateX(120%);
            opacity: 0;
            pointer-events: none;
            transition: transform 250ms cubic-bezier(0.16, 1, 0.3, 1), opacity 200ms ease-out;
            will-change: transform, opacity;
        }
        #copy-toast.toast-show,
        #copy-toast.opacity-100 {
            transform: translateX(0) !important;
            opacity: 1 !important;
            pointer-events: auto;
        }
        #copy-toast.toast-hide,
        #copy-toast.opacity-0 {
            transform: translateX(0);
            opacity: 0 !important;
            transition: opacity 200ms ease-in !important;
        }

        /* Capturing mode for copy feature: paksa kondisi akhir tanpa animasi */
        .capturing, .capturing * {
            animation: none !important;
            transition: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
        .capturing .gauge-arc {
            transition: none !important;
        }

        /* Accessibility: prefers-reduced-motion & print */
        @media (prefers-reduced-motion: reduce), print {
            *, ::before, ::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                animation-delay: 0ms !important;
                transition-delay: 0ms !important;
                transform: none !important;
            }
            .page-fade-in, .banner-card, .kpi-card, .history-item {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
            #copy-toast {
                transition: none !important;
            }
        }
        
        .sb-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            padding: 8px 10px 6px;
            border-radius: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
            user-select: none;
            background: transparent;
            border: none;
        }
        .sb-toggle:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Global rule to enforce the exact solid teal color ONLY for table headers */
        thead, 
        thead tr, 
        thead th {
            background-color: #155750 !important;
            background-image: none !important;
            color: #ffffff !important;
        }

        /* Fix 'Tambah Data Baru' and other primary buttons globally */
        button.bg-gradient-to-r.from-green-500,
        a.bg-gradient-to-r.from-green-500,
        button.from-green-500,
        a.from-green-500,
        .bg-green-600 {
            background-image: none !important;
            background-color: #2A835F !important;
            box-shadow: 0 4px 12px rgba(42, 131, 95, 0.4) !important;
        }
        button.from-green-500:hover,
        a.from-green-500:hover,
        .bg-green-600:hover {
            background-color: #12544F !important;
        }
    </style>
</head>
<body class="antialiased flex h-screen overflow-hidden bg-[#F4F7F6]" 
      x-data="{ 
          sb: false, 
          fs: localStorage.getItem('app_fullscreen') === 'true',
          isNativeFs: !!document.fullscreenElement,
          dropUtama: {{ request()->routeIs('dashboard*', 'home', 'lph*') ? 'true' : "(localStorage.getItem('sb_utama') !== null ? localStorage.getItem('sb_utama') === 'true' : true)" }},
          dropAnalisis: {{ request()->routeIs('rendemen*', 'sebaran*', 'mutu*', 'penerimaan*', 'pengiriman*', 'biaya*') ? 'true' : "(localStorage.getItem('sb_analisis') !== null ? localStorage.getItem('sb_analisis') === 'true' : true)" }},
          dropPengaturan: {{ request()->routeIs('upload*', 'pengguna*', 'pengaturan*') ? 'true' : "(localStorage.getItem('sb_pengaturan') !== null ? localStorage.getItem('sb_pengaturan') === 'true' : true)" }}
      }"
      x-init="
          $watch('dropUtama', v => localStorage.setItem('sb_utama', v));
          $watch('dropAnalisis', v => localStorage.setItem('sb_analisis', v));
          $watch('dropPengaturan', v => localStorage.setItem('sb_pengaturan', v));
          $watch('fs', val => {
              localStorage.setItem('app_fullscreen', val);
              if (val && !document.fullscreenElement) {
                  document.documentElement.requestFullscreen?.().catch(() => {});
              } else if (!val && document.fullscreenElement) {
                  document.exitFullscreen?.().catch(() => {});
              }
          });
          // Saat halaman baru dibuka (navigasi), jika sebelumnya fullscreen, minta browser kembali fullscreen jika diizinkan
          if (fs && !document.fullscreenElement) {
              document.documentElement.requestFullscreen?.().catch(() => {});
          }
      "
      @fullscreenchange.window="
          isNativeFs = !!document.fullscreenElement;
          if (isNativeFs) {
              fs = true;
          }
      ">

    <div x-show="sb" x-transition.opacity @click="sb=false"
         class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden" style="display:none"></div>

    {{-- ─────────── SIDEBAR ─────────── --}}
    <aside x-show="!fs" :class="sb ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-[260px] flex flex-col shrink-0 shadow-xl transition-transform duration-300 lg:translate-x-0 lg:static text-white"
           style="background-color: #155750;">

        {{-- Logo --}}
        <div class="h-[76px] flex items-center gap-3.5 px-5 shrink-0 border-b border-white/10">
            <div class="inline-flex items-center justify-center p-0.5 bg-white border border-white/40 shadow-xs shrink-0 rounded-none">
                <img src="{{ \App\Models\AppSetting::getLogoUrl() }}" alt="Logo" loading="eager" fetchpriority="high" class="h-12 w-auto object-contain block max-h-12 max-w-16" style="max-height: 48px; max-width: 64px; object-fit: contain;" />
            </div>
            <div class="min-w-0">
                <p class="text-[15px] font-extrabold text-white truncate leading-tight tracking-tight">{{ \App\Models\AppSetting::getAppName() }}</p>
            </div>
        </div>


        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-2" style="scrollbar-width:thin;scrollbar-color:rgba(0,0,0,0.3) transparent">

            <!-- 1. GRUP UTAMA -->
            <div>
                <button type="button" @click="dropUtama = !dropUtama" class="sb-toggle">
                    <span>Utama</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropUtama ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="dropUtama" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="space-y-1 mt-1">
                    <!-- 1. Dashboard -->
                    <a href="{{ route('dashboard') }}"
                       class="sb-link {{ request()->routeIs('dashboard*', 'home') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>

                    <!-- 2. Laporan LPH (tepat di bawah Dashboard, semua peran) -->
                    <a href="{{ route('lph.index') }}"
                       class="sb-link {{ request()->routeIs('lph*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Laporan LPH
                    </a>
                </div>
            </div>

            <!-- 2. GRUP ANALISIS & OPERASIONAL -->
            <div class="pt-1">
                <button type="button" @click="dropAnalisis = !dropAnalisis" class="sb-toggle">
                    <span>Analisis & Operasional</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropAnalisis ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="dropAnalisis" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="space-y-1 mt-1">
                    <!-- 3. Analisa Rendemen -->
                    <a href="{{ route('rendemen.index') }}"
                       class="sb-link {{ request()->routeIs('rendemen*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Analisa Rendemen
                    </a>

                    <!-- 4. Sebaran Bulanan -->
                    <a href="{{ route('sebaran.index') }}"
                       class="sb-link {{ request()->routeIs('sebaran*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                        Sebaran Bulanan
                    </a>

                    <!-- 5. Lab -->
                    <a href="{{ route('mutu.index') }}"
                       class="sb-link {{ request()->routeIs('mutu*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 5h6m-7 14h8a2 2 0 002-2v-5a4 4 0 00-1.172-2.828L15 9V5H9v4L7.172 11.172A4 4 0 006 14v5a2 2 0 002 2z"/></svg>
                        Lab
                    </a>

                    <!-- 6. Penerimaan TBS -->
                    <a href="{{ route('penerimaan.index') }}"
                       class="sb-link {{ request()->routeIs('penerimaan*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h1m4 0h6m4 0h3m-1 0l-2-5H4L2 13v5a1 1 0 001 1h2m14 0h2a1 1 0 001-1v-5M5 19a2 2 0 104 0 2 2 0 00-4 0zm10 0a2 2 0 104 0 2 2 0 00-4 0zM12 4v6m-3-3l3 3 3-3"/></svg>
                        Penerimaan TBS
                    </a>

                    <!-- 7. Detail Kirim (semua peran) -->
                    <a href="{{ route('pengiriman.index') }}"
                       class="sb-link {{ request()->routeIs('pengiriman*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        Detail Kirim
                    </a>

                    <!-- 8. Biaya -->
                    <a href="{{ route('biaya.index') }}"
                       class="sb-link {{ request()->routeIs('biaya*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Biaya
                    </a>
                </div>
            </div>

            @can('admin')
            <!-- 3. GRUP PENGATURAN -->
            <div class="pt-1">
                <button type="button" @click="dropPengaturan = !dropPengaturan" class="sb-toggle">
                    <span>Pengaturan</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropPengaturan ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="dropPengaturan" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="space-y-1 mt-1">
                    <!-- 7. Upload Laporan -->
                    <a href="{{ route('upload.index') }}" class="sb-link {{ request()->routeIs('upload.*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span class="flex-1">Upload Laporan</span>
                    </a>

                    <!-- 8. Pengguna -->
                    <a href="{{ route('pengguna') }}" class="sb-link {{ request()->routeIs('pengguna*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Pengguna
                    </a>

                    <!-- 9. Manajemen Web -->
                    <a href="{{ route('pengaturan.web') }}" class="sb-link {{ request()->routeIs('pengaturan.web*') ? 'on' : '' }}">
                        <svg class="ico w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="flex-1">Manajemen Web</span>
                    </a>
                </div>
            </div>
            @endcan
        </nav>

        {{-- User --}}
        <div class="px-5 py-4 shrink-0 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-white text-xs shrink-0 bg-white/15 shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate text-white leading-tight">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] truncate mt-0.5 text-emerald-200/80 font-medium">Administrator</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="p-2 rounded-lg transition-colors hover:bg-white/10 text-emerald-200/80 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ─────────── MAIN CONTENT ─────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F0F7F4]">

        {{-- Top bar --}}
        @if(isset($header))
        <header x-show="!fs" class="bg-white px-4 sm:px-6 lg:px-8 min-h-[76px] py-3.5 shrink-0 flex items-center gap-3 lg:gap-4 z-10 shadow-sm" style="border-bottom:1px solid rgba(0,0,0,0.05);">
            <button @click="sb=true" class="lg:hidden shrink-0 -ml-1 p-2 rounded-lg text-[#12544F] transition-colors hover:bg-gray-100" title="Buka Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="flex-1 min-w-0 text-[#12544F]">
                {{ $header }}
            </div>
        </header>
        @else
        <div class="lg:hidden border-b px-4 py-3 shrink-0 bg-white shadow-sm flex items-center gap-3">
            <button @click="sb=true" class="p-1.5 rounded-lg text-[#12544F] transition-colors hover:bg-gray-100" title="Buka Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        @endif

        <main class="flex-1 overflow-y-auto main-scroll p-4 sm:p-6 lg:p-8 relative page-fade-in">
            
            {{-- Floating Full Screen Controls --}}
            <div x-show="fs" x-cloak class="fixed top-4 right-6 z-50 flex items-center gap-2">
                <button @click="fs = false; localStorage.setItem('app_fullscreen', 'false'); if(document.fullscreenElement) document.exitFullscreen?.();" 
                        class="flex items-center gap-2 px-4 py-2 bg-white/95 backdrop-blur border border-red-200 shadow-xl rounded-full text-xs font-bold text-red-600 hover:bg-red-50 hover:text-red-700 transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Keluar Layar Penuh
                </button>
            </div>

            {{ $slot }}
        </main>
    </div>
    <script src="{{ asset('js/instantpage.js') }}" defer></script>
</body>
</html>