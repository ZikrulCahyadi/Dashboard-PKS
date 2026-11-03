<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 md:gap-4 w-full">
            <div class="flex flex-col justify-center min-w-0">
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 tracking-tight leading-tight mb-0.5 sm:mb-1">
                    {{ __('Dashboard Mill Performance') }}
                </h2>
            </div>
            
            <div class="flex items-center flex-wrap sm:flex-nowrap gap-2 sm:gap-3 shrink-0">
                <button @click="fs = true; if(document.documentElement.requestFullscreen) document.documentElement.requestFullscreen();" 
                        class="flex items-center gap-1.5 sm:gap-2 px-3 py-1.5 sm:py-2 bg-white border border-gray-200 shadow-sm rounded-lg text-xs sm:text-sm font-bold text-[#12544F] hover:bg-gray-50 hover:border-gray-300 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                    <span>Full Screen</span>
                </button>
                <div class="flex items-center bg-gray-50/80 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg border border-gray-100 shadow-sm">
                    <div class="flex flex-col items-end">
                        <span id="realtime-clock" class="text-sm sm:text-lg font-bold text-[#12544F] leading-none tracking-tight">--:--:--</span>
                        <span id="realtime-date" class="text-[10px] sm:text-xs font-medium text-gray-500 mt-0.5 sm:mt-1 uppercase tracking-wide">-- --- ----</span>
                    </div>
                    <div class="ml-2.5 sm:ml-3 pl-2.5 sm:pl-3 border-l border-gray-200">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#2A835F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function updateClock() {
                const now = new Date();
                
                const timeString = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
                }).replace(/\./g, ':');
                
                const dateString = now.toLocaleDateString('id-ID', {
                    weekday: 'long', day: 'numeric', month: 'short', year: 'numeric'
                });

                const clockEl = document.getElementById('realtime-clock');
                const dateEl = document.getElementById('realtime-date');
                
                if (clockEl) clockEl.textContent = timeString + ' WIB';
                if (dateEl) dateEl.textContent = dateString;
            }
            
            setInterval(updateClock, 1000);
            updateClock();
        </script>
    </x-slot>

    <div class="pt-1 pb-6 relative min-h-screen">
        {{-- Decorative translucent corner gradients --}}
        <div class="pointer-events-none absolute -top-12 -left-12 w-[420px] h-[420px] rounded-full bg-gradient-to-br from-emerald-200/25 via-teal-100/20 to-transparent blur-3xl -z-10"></div>
        <div class="pointer-events-none absolute -top-10 -right-10 w-[420px] h-[420px] rounded-full bg-gradient-to-bl from-teal-200/20 via-emerald-100/15 to-transparent blur-3xl -z-10"></div>
        <div class="pointer-events-none absolute top-1/2 -left-20 w-[360px] h-[360px] rounded-full bg-gradient-to-tr from-emerald-100/20 to-transparent blur-3xl -z-10"></div>
        <div class="pointer-events-none absolute -bottom-10 -right-10 w-[440px] h-[440px] rounded-full bg-gradient-to-tl from-emerald-200/25 via-teal-100/20 to-transparent blur-3xl -z-10"></div>

        <div class="w-full space-y-4">
            

            <!-- Define SVG Gradients once -->
            

            {{-- ── Period Title Banner with PKS Mill Background ── --}}
            <div id="period-banner" class="banner-card rounded-2xl overflow-hidden shadow-md relative" style="background: linear-gradient(120deg, #12544F 0%, #175d57 45%, #0e443f 100%);">
                {{-- Mill Background Image positioned at right with smooth fade --}}
                <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden select-none">
                    <img src="{{ asset('images/banner-pks.jpg') }}" alt="PKS Mill" 
                         class="absolute right-0 top-0 h-full w-auto min-w-[55%] max-w-[85%] object-cover object-right opacity-35 mix-blend-luminosity" />
                    {{-- Smooth gradient blend from solid dark green on the left to image on the right --}}
                    <div class="absolute inset-0 bg-gradient-to-r from-[#12544F] via-[#12544F]/85 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0e443f]/60 via-transparent to-transparent"></div>
                </div>

                <div class="px-5 sm:px-7 py-4.5 sm:py-5 flex items-center justify-between gap-4 relative z-10">
                    {{-- Left: Title & Subtitle --}}
                    <div>
                        <p style="font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(167,243,208,0.92);margin-bottom:3px;">Periode Laporan</p>
                        <h2 class="text-xl sm:text-2xl lg:text-[26px] font-black text-white tracking-tight leading-tight">{{ $data['title'] }}</h2>
                        <div class="flex items-center flex-wrap gap-2.5 mt-1.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-500/20 text-emerald-200 text-[11px] font-semibold border border-emerald-400/30 backdrop-blur-xs">
                                <svg class="w-3.5 h-3.5 text-emerald-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Data Terverifikasi</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards Row Header -->
            <div class="flex justify-between items-center pt-1">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-4.5 bg-[#12544F] rounded-full"></span>
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Ringkasan 9 KPI</span>
                </div>
                <button type="button" @click.stop="copyElement('kartu-grid', 'Kartu Tersalin', $event)" data-no-capture="true" 
                        class="btn-micro text-xs font-bold text-[#12544F] bg-white hover:bg-emerald-50 border border-emerald-200/80 px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 focus:outline-none shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-[#12544F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Salin Kartu</span>
                </button>
            </div>
            <!-- Mulai Kartu Grid Pembungkus -->
            <style>
                /* Banner entrance & ambient flow */
                .banner-card {
                    opacity: 0;
                    transform: translateY(12px);
                    transition: opacity 400ms ease-out, transform 400ms ease-out;
                    will-change: transform, opacity;
                    animation: bannerShift 14s ease-in-out infinite alternate;
                }
                .banner-card.banner-entered {
                    opacity: 1;
                    transform: translateY(0);
                }
                @keyframes bannerShift {
                    0% { background-position: 0% 50%; }
                    100% { background-position: 100% 50%; }
                }
                .banner-orb-1 {
                    animation: orbFloat1 8s ease-in-out infinite alternate;
                }
                .banner-orb-2 {
                    animation: orbFloat2 10s ease-in-out infinite alternate;
                }
                @keyframes orbFloat1 {
                    0% { transform: translate(0, 0) scale(1); }
                    100% { transform: translate(-12px, 14px) scale(1.12); }
                }
                @keyframes orbFloat2 {
                    0% { transform: translate(0, 0) scale(1); }
                    100% { transform: translate(14px, -10px) scale(1.18); }
                }

                /* KPI Card */
                .kpi-card {
                    container-type: inline-size;
                    position: relative;
                    overflow: hidden;
                    border-radius: 1.15rem;
                    background: #ffffff;
                    border: 1px solid #dce8e3;
                    box-shadow: 0 4px 16px -2px rgba(18, 84, 79, 0.05), 0 2px 6px -1px rgba(18, 84, 79, 0.02);
                    opacity: 0;
                    transform: translateY(12px);
                    transition: transform 250ms cubic-bezier(0.16, 1, 0.3, 1),
                                box-shadow 250ms ease,
                                border-color 200ms ease,
                                opacity 400ms ease;
                    cursor: pointer;
                    user-select: none;
                }
                .kpi-card.card-entered {
                    opacity: 1;
                    transform: translateY(0);
                }
                .kpi-card:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 14px 28px -4px rgba(18, 84, 79, 0.10), 0 6px 12px -2px rgba(18, 84, 79, 0.04);
                    border-color: #b8d4c9;
                }
                .kpi-card:active {
                    transform: translateY(-1px);
                    transition: transform 100ms ease;
                }

                /* Glass shine reflection sweep on hover */
                .kpi-card::after {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: -160%;
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(
                        115deg,
                        transparent 20%,
                        rgba(255, 255, 255, 0.35) 40%,
                        rgba(255, 255, 255, 0.85) 50%,
                        rgba(255, 255, 255, 0.35) 60%,
                        transparent 80%
                    );
                    transform: skewX(-25deg);
                    pointer-events: none;
                    z-index: 25;
                    transition: none;
                }
                .kpi-card:hover::after {
                    left: 160%;
                    transition: left 1200ms cubic-bezier(0.22, 0.85, 0.36, 1);
                }

                /* Container Queries for Fluid Dynamic Scaling on Any Screen Width */
                @container (max-width: 275px) {
                    .kpi-header-title { font-size: 0.815rem !important; }
                    .kpi-header-satuan { font-size: 0.675rem !important; }
                    .kpi-real-label { font-size: 0.575rem !important; margin-bottom: 2px !important; }
                    .kpi-real-val { font-size: 1.45rem !important; letter-spacing: -0.02em !important; }
                    .card-icon-box svg { width: 38px !important; height: 38px !important; }
                    .card-icon-box img { width: 46px !important; height: 46px !important; }
                    .kpi-gauge-box { height: 58px !important; }
                    .kpi-gauge-val { font-size: 0.825rem !important; }
                }

                @container (min-width: 276px) and (max-width: 330px) {
                    .kpi-header-title { font-size: 0.885rem !important; }
                    .kpi-header-satuan { font-size: 0.715rem !important; }
                    .kpi-real-label { font-size: 0.625rem !important; }
                    .kpi-real-val { font-size: 1.75rem !important; letter-spacing: -0.02em !important; }
                    .card-icon-box svg { width: 44px !important; height: 44px !important; }
                    .card-icon-box img { width: 54px !important; height: 54px !important; }
                    .kpi-gauge-box { height: 64px !important; }
                    .kpi-gauge-val { font-size: 0.925rem !important; }
                }

                @container (min-width: 331px) {
                    .kpi-header-title { font-size: 0.975rem !important; }
                    .kpi-header-satuan { font-size: 0.75rem !important; }
                    .kpi-real-label { font-size: 0.65rem !important; }
                    .kpi-real-val { font-size: 2.15rem !important; letter-spacing: -0.02em !important; }
                    .card-icon-box svg { width: 52px !important; height: 52px !important; }
                    .card-icon-box img { width: 64px !important; height: 64px !important; }
                    .kpi-gauge-box { height: 72px !important; }
                    .kpi-gauge-val { font-size: 1.05rem !important; }
                }

                /* Icon transition on card hover */
                .card-icon-box {
                    transition: transform 250ms cubic-bezier(0.16, 1, 0.3, 1);
                }
                .kpi-card:hover .card-icon-box {
                    transform: scale(1.05);
                }

                /* Gauge arc subtle drop shadow */
                .gauge-arc {
                    filter: drop-shadow(0 2px 4px rgba(4, 120, 87, 0.18));
                }

                /* KPI Table row entrance & interactive hover */
                .kpi-row-entrance {
                    opacity: 0;
                    transform: translateY(12px);
                    transition: opacity 350ms ease-out, transform 350ms cubic-bezier(0.175, 0.885, 0.32, 1.2), background-color 150ms ease;
                    will-change: transform, opacity;
                }
                .kpi-row-entrance.row-entered {
                    opacity: 1;
                    transform: translateY(0);
                }
                #tabel-kpi tbody tr {
                    transition: background-color 150ms ease;
                }
                #tabel-kpi tbody tr:hover {
                    background-color: #ddf1eb !important;
                }

                /* Button micro-interactions */
                .btn-micro {
                    transition: transform 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
                }
                .btn-micro:hover {
                    transform: translateY(-2px) scale(1.02);
                }
                .btn-micro:active {
                    transform: translateY(1px) scale(0.96);
                }

                /* Capturing mode: freeze all animations for clean screenshot copy */
                .capturing .kpi-card {
                    transform: none !important;
                }
                .capturing .kpi-card::after {
                    display: none !important;
                }
                .capturing #tabel-kpi tbody tr {
                    transform: none !important;
                }
                .capturing [data-no-capture="true"],
                .capturing .kpi-table-banner-waves {
                    display: none !important;
                }
                .capturing .kpi-real-val {
                    overflow: visible !important;
                    line-height: 1.25 !important;
                    padding-top: 4px !important;
                    padding-bottom: 4px !important;
                }
                .capturing .kpi-header-title {
                    overflow: visible !important;
                    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
                }

                @media (prefers-reduced-motion: reduce) {
                    .banner-card,
                    .kpi-card,
                    .kpi-row-entrance,
                    .banner-orb-1,
                    .banner-orb-2,
                    .card-icon-box,
                    #tabel-kpi tbody tr {
                        opacity: 1 !important;
                        transform: none !important;
                        transition: none !important;
                        animation: none !important;
                    }
                    .gauge-arc {
                        transition: none !important;
                    }
                }
            </style>
            <div id="kartu-grid" class="relative p-2.5 sm:p-3.5 rounded-2xl bg-[#F0F7F4]">
                <svg style="width:0;height:0;position:absolute;" aria-hidden="true" focusable="false">
                  <defs>
                    <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                      <stop offset="0%" stop-color="#f59e0b" />
                      <stop offset="28%" stop-color="#eab308" />
                      <stop offset="62%" stop-color="#10b981" />
                      <stop offset="100%" stop-color="#047857" />
                    </linearGradient>
                    <linearGradient id="cardMintAccent" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#a7f3d0" stop-opacity="0.38"/>
                      <stop offset="100%" stop-color="#ecfdf5" stop-opacity="0.05"/>
                    </linearGradient>
                    <linearGradient id="iconGold" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#fde047"/>
                      <stop offset=".55" stop-color="#f59e0b"/>
                      <stop offset="1" stop-color="#d97706"/>
                    </linearGradient>
                    <radialGradient id="iconTbs" cx=".35" cy=".3" r=".8">
                      <stop offset="0" stop-color="#fb923c"/>
                      <stop offset="1" stop-color="#b91c1c"/>
                    </radialGradient>
                    <linearGradient id="iconGreen" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#4ade80"/>
                      <stop offset="1" stop-color="#15803d"/>
                    </linearGradient>
                    <linearGradient id="iconBlue" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#60a5fa"/>
                      <stop offset="1" stop-color="#1d4ed8"/>
                    </linearGradient>
                  </defs>
                </svg>
                <div id="cards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4 xl:gap-5 relative">
                @foreach ($data['indicators'] as $key => $ind)
                    @php
                        $icon = match($key) {
                            'tbs_proses' => '<img src="data:image/png;base64,' . base64_encode(file_get_contents(public_path('images/tbs_sawit.png'))) . '" alt="TBS Sawit" class="kpi-icon-img w-14 h-14 sm:w-16 sm:h-16 xl:w-18 xl:h-18 object-contain select-none shrink-0" />',

                            'kapasitas' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><circle cx="39" cy="5" r="3" fill="#cbd5e1"/><circle cx="44" cy="2.5" r="2" fill="#e2e8f0"/><path d="M6 42V26l10-6v6l10-6v6l10-6V10h6v32z" fill="#64748b"/><rect x="35" y="10" width="8" height="2.5" fill="#334155"/><g fill="#fde68a"><rect x="10" y="32" width="5" height="5" rx="0.5"/><rect x="19" y="32" width="5" height="5" rx="0.5"/><rect x="28" y="32" width="5" height="5" rx="0.5"/></g><rect x="36" y="32" width="6" height="10" fill="#334155"/><rect x="4" y="42" width="42" height="2.5" rx="1.2" fill="#334155"/></svg>',

                            'biaya' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><defs><linearGradient id="iconGold-biaya" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#fde047"/><stop offset="55%" stop-color="#f59e0b"/><stop offset="100%" stop-color="#d97706"/></linearGradient></defs><g stroke="#b45309" stroke-width="0.8"><path d="M10 32v5c0 3.2 6.3 5.8 14 5.8s14-2.6 14-5.8v-5z" fill="#b45309"/><ellipse cx="24" cy="32" rx="14" ry="5.5" fill="url(#iconGold-biaya)"/><path d="M10 24v5c0 3.2 6.3 5.8 14 5.8s14-2.6 14-5.8v-5z" fill="#b45309"/><ellipse cx="24" cy="24" rx="14" ry="5.5" fill="url(#iconGold-biaya)"/><path d="M10 16v5c0 3.2 6.3 5.8 14 5.8s14-2.6 14-5.8v-5z" fill="#b45309"/><ellipse cx="24" cy="16" rx="14" ry="5.5" fill="url(#iconGold-biaya)"/></g><text x="24" y="18.2" font-size="7" font-weight="800" fill="#78350f" text-anchor="middle" font-family="Arial,sans-serif">Rp</text></svg>',

                            'uf_commercial' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><defs><linearGradient id="iconGreen-uf" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#4ade80"/><stop offset="100%" stop-color="#15803d"/></linearGradient></defs><g fill="url(#iconGreen-uf)"><rect x="6" y="29" width="7.5" height="12" rx="1.5"/><rect x="16" y="21" width="7.5" height="20" rx="1.5"/><rect x="26" y="13" width="7.5" height="28" rx="1.5"/><rect x="36" y="5" width="7.5" height="36" rx="1.5"/></g><rect x="4" y="42" width="41" height="2.5" rx="1.2" fill="#14532d"/></svg>',

                            'oer', 'oil_losses' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><defs><linearGradient id="iconGold-' . $key . '" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#fde047"/><stop offset="55%" stop-color="#f59e0b"/><stop offset="100%" stop-color="#d97706"/></linearGradient></defs><path d="M24 4C24 4 9 20 9 31a15 15 0 0 0 30 0C39 20 24 4 24 4z" fill="url(#iconGold-' . $key . ')" stroke="#d97706" stroke-width="1"/><path d="M16 31a8 8 0 0 0 5 7" stroke="#fff" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".8"/></svg>',

                            'ker', 'kernel_losses' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><g transform="rotate(-15 24 24)"><ellipse cx="24" cy="24" rx="18" ry="19" fill="#6c3b1e" stroke="#4a2508" stroke-width="1"/><ellipse cx="24" cy="24" rx="13.5" ry="14.5" fill="#fdf8eb"/><circle cx="24" cy="24" r="4.5" fill="#6c3b1e"/></g></svg>',

                            'alb' => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0" viewBox="0 0 48 48"><defs><linearGradient id="iconBlue-alb" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#60a5fa"/><stop offset="100%" stop-color="#1d4ed8"/></linearGradient></defs><path d="M13.4 29H34.6L40 38a3 3 0 0 1-2.6 4.5H10.6A3 3 0 0 1 8 38z" fill="url(#iconBlue-alb)"/><circle cx="19" cy="36" r="2" fill="#fff" opacity=".75"/><circle cx="27" cy="33" r="1.5" fill="#fff" opacity=".75"/><path d="M20 5v13L8 38a3 3 0 0 0 2.6 4.5h26.8A3 3 0 0 0 40 38L28 18V5" fill="none" stroke="#64748b" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/><path d="M17 5h14" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/></svg>',

                            default => '<svg class="kpi-icon-svg w-11 h-11 sm:w-13 sm:h-13 xl:w-15 xl:h-15 shrink-0 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 20h9v2H3V2h2v16h7zm2-10h4v8h-4v-8zm-5 4h4v4H9v-4zm-5-6h4v10H4V8z"/></svg>',
                        };

                        $realisasi = $ind['realisasi'];
                        if ($realisasi !== null) {
                            $decimals = $key === 'tbs_proses' ? 0 : ($key === 'oil_losses' || $key === 'kernel_losses' ? 3 : 2);
                            $formattedReal = number_format($realisasi, $decimals, ',', '.');
                        } else {
                            $formattedReal = '-';
                        }
                        
                        $ach = $ind['achievement'];
                        $achPct = $ach !== null ? min(100, max(0, $ach)) : 0;
                        
                        // dasharray for half circle radius 48 is 150.8
                        $totalLen = 150.8;
                        $dashoffset = round($totalLen - ($totalLen * $achPct / 100), 2);

                        $pillColor = match($key) {
                            'tbs_proses', 'uf_commercial' => '#10b981',
                            'kapasitas', 'alb' => '#0284c7',
                            'biaya' => '#f59e0b',
                            'oer', 'oil_losses' => '#eab308',
                            'ker', 'kernel_losses' => '#b45309',
                            default => '#10b981',
                        };

                        $waveColor = match($key) {
                            'tbs_proses', 'uf_commercial' => '#a7f3d0',
                            'kapasitas', 'alb' => '#bae6fd',
                            'biaya' => '#fde68a',
                            'oer', 'oil_losses' => '#fef08a',
                            'ker', 'kernel_losses' => '#fed7aa',
                            default => '#a7f3d0',
                        };
                    @endphp
                    
                    <div id="card-{{ $key }}" 
                         @click="if (!$event.target.closest('[data-copy]') && !$event.target.closest('button')) { 
                             if (fs && !document.fullscreenElement) { document.documentElement.requestFullscreen?.().catch(()=>{}); }
                             window.location.href = '{{ route('dashboard.detail', ['kode' => $key, 'tanggal' => $selectedDate]) }}';
                         }"
                         class="kpi-card group p-3.5 sm:p-4 xl:p-5 flex flex-col justify-between relative select-none">
                        
                        {{-- Subtle decorative waves matching reference image in bottom corner --}}
                        <svg class="absolute bottom-0 left-0 w-28 sm:w-32 xl:w-36 h-22 sm:h-26 xl:h-28 pointer-events-none select-none z-0" viewBox="0 0 140 110" fill="none" preserveAspectRatio="none">
                            <path d="M0 110 L0 55 Q 35 25, 75 60 T 140 85 L 140 110 Z" fill="{{ $waveColor }}" opacity="0.25" />
                            <path d="M0 110 L0 75 Q 40 45, 90 75 T 140 95 L 140 110 Z" fill="{{ $waveColor }}" opacity="0.38" />
                        </svg>

                        <!-- Top Header: Pill + Label & Satuan + Tombol Salin Kartu -->
                        <div class="flex items-center justify-between relative z-10 gap-1 mb-1">
                            <div class="flex items-center min-w-0 pr-1">
                                <span class="w-1.5 h-4 sm:h-5 rounded-full shrink-0 mr-2 sm:mr-2.5" style="background-color: {{ $pillColor }};"></span>
                                <h4 class="kpi-header-title text-sm sm:text-[15px] xl:text-base font-bold text-[#0f233a] tracking-tight leading-snug truncate">
                                    {{ str_replace(' (CPO)', '', $ind['label']) }}
                                </h4>
                            </div>
                            <div class="flex items-center gap-1 sm:gap-1.5 shrink-0 text-[#94a3b8]">
                                <span class="kpi-header-satuan text-[11px] sm:text-xs font-semibold text-[#8fa0b5]">
                                    {{ $ind['satuan'] }}
                                </span>
                                <button type="button" @click.stop="copyElement('card-{{ $key }}', 'Kartu Tersalin', $event)"
                                        class="text-[#94a3b8] hover:text-[#059669] transition duration-150 p-1 rounded hover:bg-emerald-50 focus:outline-none cursor-pointer" title="Salin Kartu">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Middle Content (Icon + Realisasi) -->
                        <div class="flex items-center justify-between my-1.5 sm:my-2 px-0.5 sm:px-1 relative z-10 gap-2">
                            <div class="card-icon-box shrink-0 flex items-center justify-center mr-1 sm:mr-2">
                                {!! $icon !!}
                            </div>
                            <div class="text-right flex-1 min-w-0">
                                <span class="kpi-real-label text-[9.5px] sm:text-[10px] xl:text-[10.5px] uppercase font-bold text-[#94a3b8] tracking-wider block mb-1.5">REALISASI</span>
                                @if ($key === 'biaya' && $realisasi === null)
                                    <span class="text-xs text-amber-700 font-semibold px-2.5 py-0.5 bg-amber-50 rounded-md border border-amber-200 inline-block mt-0.5">Menunggu MRP</span>
                                @else
                                    <span class="kpi-real-val count-up text-2xl sm:text-[28px] lg:text-[26px] xl:text-[32px] 2xl:text-4xl font-extrabold text-[#0d4a44] tabular-nums tracking-tight leading-tight block whitespace-nowrap overflow-visible py-0.5"
                                          data-final="{{ $formattedReal }}">
                                        {{ $formattedReal }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Bottom Gauge -->
                        <div class="kpi-gauge-box mt-auto relative w-full flex justify-center items-end z-10 h-[60px] sm:h-[66px] xl:h-[72px]">
                            @if ($key !== 'biaya' || $realisasi !== null)
                                <svg viewBox="0 0 120 68" class="w-full h-full absolute inset-0 z-10" preserveAspectRatio="xMidYMid meet">
                                    <defs>
                                        <linearGradient id="gaugeGrad-{{ $key }}" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" stop-color="#f59e0b" />
                                            <stop offset="28%" stop-color="#eab308" />
                                            <stop offset="62%" stop-color="#10b981" />
                                            <stop offset="100%" stop-color="#047857" />
                                        </linearGradient>
                                    </defs>
                                    <!-- Background arc -->
                                    <path d="M 12 60 A 48 48 0 0 1 108 60" fill="none" stroke="#e8f2ee" stroke-width="10" stroke-linecap="round" />
                                    <!-- Value arc (Gradient) -->
                                    <path class="gauge-arc" data-target-offset="{{ $dashoffset }}" data-total-len="150.8"
                                          d="M 12 60 A 48 48 0 0 1 108 60" fill="none" stroke="url(#gaugeGrad-{{ $key }})" stroke-width="10" stroke-linecap="round"
                                          stroke-dasharray="150.8" stroke-dashoffset="{{ $dashoffset }}" />
                                </svg>
                                <!-- Achievement Text inside gauge -->
                                <span class="kpi-gauge-val count-up relative z-20 font-bold text-sm sm:text-base xl:text-lg text-[#0f233a] pb-1 leading-none tabular-nums tracking-tight"
                                      data-final="{{ $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-' }}">
                                    {{ $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-' }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
                </div>
            </div>

            <!-- Section Label: Tren Performa Bulanan -->
            <div class="flex justify-between items-center pt-2">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-4.5 bg-[#12544F] rounded-full"></span>
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Tren Performa Bulanan</span>
                </div>
                <button type="button" @click.stop="copyElement('kartu-grafik-kpi', 'Grafik Tersalin', $event)" data-no-capture="true" class="btn-micro text-xs font-bold text-[#12544F] bg-white hover:bg-emerald-50 border border-emerald-200/80 px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 focus:outline-none shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-[#12544F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Salin Grafik</span>
                </button>
            </div>

            <!-- Kartu Grafik KPI Ringkas & Elegan -->
            <div id="kartu-grafik-kpi" class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs border border-gray-200/80 space-y-3" x-data="dashboardChartComponent()">
                <!-- Header: Judul & Pill Switcher -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2.5 border-b border-gray-100">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-4 rounded-full bg-[#12544F]"></span>
                            <h3 class="text-sm sm:text-base font-bold text-gray-900 tracking-tight" x-text="currentMeta.fullLabel">
                                Tren Bulanan TBS Olah vs Target
                            </h3>
                        </div>
                        <p class="text-[11px] text-gray-500 mt-0.5">
                            Rata-rata: <span class="font-bold text-gray-700" x-text="stats.avg + ' ' + currentMeta.satuan">--</span>
                            <span class="mx-1.5 text-gray-300">•</span>
                            Puncak: <span class="font-bold text-emerald-700" x-text="stats.max + ' ' + currentMeta.satuan + (stats.maxPeriode ? ' (' + stats.maxPeriode + ')' : '')">--</span>
                            <span class="mx-1.5 text-gray-300">•</span>
                            Target: <span class="font-bold text-amber-700" x-text="stats.target + ' ' + currentMeta.satuan">--</span>
                        </p>
                    </div>

                    <!-- Clean Corporate Pills (No Emojis) -->
                    <div class="flex items-center flex-wrap gap-1 p-0.5 bg-gray-100/80 rounded-lg border border-gray-200" data-no-capture="true">
                        <template x-for="item in tabList" :key="item.key">
                            <button type="button" @click="setIndicator(item.key)"
                                    :class="activeKey === item.key ? 'bg-[#12544F] text-white shadow-2xs font-bold' : 'text-gray-600 hover:text-gray-900 hover:bg-white/60 font-medium'"
                                    class="px-2.5 py-1 text-[11px] rounded-md transition-all cursor-pointer">
                                <span x-text="item.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Canvas Chart Ringkas (Compact Height) -->
                <div style="position: relative; width: 100%; height: 320px; overflow: hidden;">
                    <canvas id="dashboardTrendChart"></canvas>
                </div>
            </div>

            <!-- KPI Table Section Label -->
            <div class="section-label">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Ringkasan Tabel KPI</span>
            </div>

            <!-- KPI Table Container (Mockup Aligned) -->
            <div id="kartu-tabel-kpi" class="p-3 sm:p-5 bg-[#eef7f4] rounded-3xl space-y-4 shadow-sm">
                <!-- Top Banner Card -->
                <div class="relative overflow-hidden rounded-2xl px-6 py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm" style="background: linear-gradient(135deg, #0d463f 0%, #12544F 50%, #17635c 100%);">
                    <!-- Subtle Organic Curved Waves -->
                    <svg data-no-capture="true" class="kpi-table-banner-waves absolute inset-0 w-full h-full pointer-events-none select-none opacity-20" preserveAspectRatio="none" viewBox="0 0 800 120" fill="none">
                        <path d="M0 0 C 320 130, 480 -10, 800 50 L 800 0 Z" fill="rgba(255,255,255,0.15)" />
                        <path d="M0 30 C 240 10, 520 110, 800 20 L 800 120 L 0 120 Z" fill="rgba(255,255,255,0.08)" />
                        <circle cx="720" cy="20" r="110" fill="rgba(255,255,255,0.06)" />
                    </svg>

                    <!-- Left: Green Accent Bar + Titles -->
                    <div class="flex items-center gap-3.5 relative z-10">
                        <div class="w-1.5 h-9 bg-[#2dd4bf] rounded-full shrink-0 shadow-sm"></div>
                        <div>
                            <h3 class="text-lg sm:text-xl font-extrabold text-white uppercase tracking-wider leading-tight">RINGKASAN KPI</h3>
                            <p class="text-xs sm:text-sm text-emerald-100/90 font-medium tracking-wide mt-0.5">Periode: {{ $data['title'] }}</p>
                        </div>
                    </div>

                    <!-- Right: Pill Action Buttons -->
                    <div class="flex items-center gap-2.5 relative z-10" data-no-capture="true">
                        <button type="button" @click.stop="copyElement('kartu-tabel-kpi', 'Tabel Tersalin', $event)" data-no-capture="true" class="btn-micro text-xs font-semibold text-white bg-[#145c55] hover:bg-[#186b63] border border-white/20 px-5 py-2 rounded-full transition duration-150 flex items-center gap-1.5 focus:outline-none shadow-xs">
                            Salin Gambar
                        </button>
                        <button type="button" @click.stop="copyKpiTable($event)" data-no-capture="true" class="btn-micro text-xs font-bold text-[#0d463f] bg-white hover:bg-emerald-50 px-5 py-2 rounded-full transition duration-150 flex items-center gap-1.5 focus:outline-none shadow-xs">
                            Salin Tabel
                        </button>
                    </div>
                </div>

                @php
                    $dayStr = (!empty($data['has_data']) && $selectedDate) ? (explode(' ', $data['title'])[0] == 's.d.' ? (explode(' ', $data['title'])[1] ?? '') : (explode(' ', $data['title'])[0] ?? '')) : '';
                @endphp

                <!-- Table Card Container -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm">
                    <div class="overflow-x-auto rounded-xl">
                        <table id="tabel-kpi" class="min-w-full border-collapse">
                            <thead class="bg-[#12544F] text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Uraian</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Satuan</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Realisasi{{ $dayStr ? " SD " . $dayStr : "" }}</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Anggaran{{ $dayStr ? " SD " . $dayStr : "" }}</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Achievement (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['indicators'] as $key => $ind)
                                @php
                                    $isOdd = $loop->odd;
                                    $rowBg = $isOdd ? 'bg-[#ebf6f3]' : 'bg-white';
                                    
                                    $realisasi = $ind['realisasi'];
                                    $anggaran = $ind['anggaran'];
                                    $decimals = $key === 'tbs_proses' ? 0 : ($key === 'oil_losses' || $key === 'kernel_losses' ? 3 : 2);
                                    $formattedReal = $realisasi !== null ? number_format($realisasi, $decimals, ',', '.') : '-';
                                    $formattedAng = $anggaran !== null ? number_format($anggaran, $decimals, ',', '.') : '-';
                                    
                                    $ach = $ind['achievement'];
                                    $achFormatted = $ach !== null ? number_format($ach, 2, ',', '.') . '%' : '-';

                                    $achColor = 'text-gray-400';
                                    if ($ach !== null) {
                                        $achColor = $ach >= 90 ? 'text-[#0d6854]' : 'text-rose-600';
                                    }
                                @endphp
                                <tr class="{{ $rowBg }} hover:bg-[#ddf1eb] transition-colors duration-150 cursor-pointer" onclick="if (localStorage.getItem('app_fullscreen') === 'true' && !document.fullscreenElement) { document.documentElement.requestFullscreen?.().catch(()=>{}); } window.location='{{ route('dashboard.detail', ['kode' => $key, 'tanggal' => $selectedDate]) }}'">
                                    <td class="px-6 py-3.5 text-left text-sm font-bold text-gray-800 whitespace-nowrap">
                                        {{ $ind['label'] }}
                                    </td>
                                    <td class="px-6 py-3.5 text-left text-sm text-gray-500 font-medium whitespace-nowrap">
                                        {{ $ind['satuan'] }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center text-sm font-bold text-gray-900 tabular-nums whitespace-nowrap">
                                        {{ $formattedReal }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center text-sm font-medium text-gray-500 tabular-nums whitespace-nowrap">
                                        {{ $formattedAng }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                        <span class="text-sm font-bold {{ $achColor }} tabular-nums">
                                            {{ $achFormatted }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Script Fitur Salin -->
    <script>
        function dataURItoBlob(dataURI) {
            const byteString = atob(dataURI.split(',')[1]);
            const mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
            const ab = new ArrayBuffer(byteString.length);
            const ia = new Uint8Array(ab);
            for (let i = 0; i < byteString.length; i++) {
                ia[i] = byteString.charCodeAt(i);
            }
            return new Blob([ab], { type: mimeString });
        }

        function downloadBlob(blob, filename) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function ensureHtml2Canvas() {
            if (window.html2canvas) return Promise.resolve(window.html2canvas);
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js';
                s.onload = () => resolve(window.html2canvas);
                s.onerror = (e) => reject(e);
                document.head.appendChild(s);
            });
        }

        function markButtonCopied(btn) {
            if (!btn || btn.dataset.isCopySuccess === 'true') return;
            btn.dataset.isCopySuccess = 'true';

            const origSvg = btn.querySelector('svg');
            if (origSvg) {
                const checkSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                checkSvg.setAttribute('class', (origSvg.getAttribute('class') || 'w-4 h-4') + ' text-emerald-600');
                checkSvg.setAttribute('fill', 'none');
                checkSvg.setAttribute('stroke', 'currentColor');
                checkSvg.setAttribute('viewBox', '0 0 24 24');
                checkSvg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>';

                origSvg.style.display = 'none';
                origSvg.parentNode.insertBefore(checkSvg, origSvg);

                setTimeout(() => {
                    checkSvg.remove();
                    origSvg.style.display = '';
                    delete btn.dataset.isCopySuccess;
                }, 1500);
            }
        }

        async function renderTargetToBlob(targetNode) {
            // Poin 5: tambahkan class "capturing" di elemen target sebelum capture
            targetNode.classList.add('capturing');

            // Paksa kondisi akhir: gauge penuh/sesuai nilai target, angka akhir, Chart stop & freeze
            targetNode.querySelectorAll('.gauge-arc').forEach(arc => {
                const target = arc.getAttribute('data-target-offset');
                if (target !== null) {
                    arc.style.transition = 'none';
                    arc.style.strokeDashoffset = target;
                }
            });


            targetNode.querySelectorAll('.count-up').forEach(el => {
                const finalVal = el.getAttribute('data-final');
                if (finalVal !== null) el.textContent = finalVal;
            });

            targetNode.querySelectorAll('canvas').forEach(canvas => {
                if (window.Chart) {
                    const chart = window.Chart.getChart ? window.Chart.getChart(canvas) : null;
                    if (chart) {
                        chart.stop();
                        chart.update('none');
                    }
                }
            });

            if (document.fonts && document.fonts.ready) {
                try { await document.fonts.ready; } catch(e) {}
            }

            const baseOpts = {
                skipFonts: true,
                cacheBust: true,
                pixelRatio: 2,
                backgroundColor: '#F0F7F4',
                style: {
                    fontFamily: "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif"
                },
                filter: n => !(n.dataset && n.dataset.noCapture !== undefined)
            };

            let lastErr = null;

            try {
                // (a) htmlToImage opsi di poin 1 (pixelRatio 2)
                if (window.htmlToImage && window.htmlToImage.toBlob) {
                    try {
                        const blob = await window.htmlToImage.toBlob(targetNode, baseOpts);
                        if (blob) return blob;
                    } catch (errA) {
                        lastErr = errA;
                        console.error('SALIN GAGAL (tier A):', errA, errA?.target?.src || errA?.target);
                    }
                }

                // (b) Retry dengan pixelRatio 1
                if (window.htmlToImage && window.htmlToImage.toBlob) {
                    try {
                        const blob = await window.htmlToImage.toBlob(targetNode, {
                            ...baseOpts,
                            pixelRatio: 1
                        });
                        if (blob) return blob;
                    } catch (errB) {
                        lastErr = errB;
                        console.error('SALIN GAGAL (tier B):', errB, errB?.target?.src || errB?.target);
                    }
                }

                // (c) Fallback html2canvas
                try {
                    const h2c = window.html2canvas || await ensureHtml2Canvas();
                    if (h2c) {
                        const canvas = await h2c(targetNode, {
                            scale: 2,
                            backgroundColor: '#F0F7F4',
                            ignoreElements: el => el.dataset && el.dataset.noCapture !== undefined,
                            useCORS: true,
                            logging: false
                        });
                        const blob = await new Promise((resolve, reject) => {
                            canvas.toBlob(b => b ? resolve(b) : reject(new Error('Canvas blob kosong')), 'image/png');
                        });
                        if (blob) return blob;
                    }
                } catch (errC) {
                    lastErr = errC;
                    console.error('SALIN GAGAL (tier C):', errC, errC?.target?.src || errC?.target);
                }

                throw lastErr || new Error('Pembuatan gambar gagal');
            } finally {
                // Lepas class capturing setelah capture selesai
                targetNode.classList.remove('capturing');
            }
        }

        // Fungsi salin elemen (kartu) langsung ke clipboard sebagai gambar PNG asli via htmlToImage
        function copyElement(elementId, successMsg = 'Kartu Tersalin', e = null) {
            const clickedBtn = e ? e.target.closest('button') : null;
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            const node = document.getElementById(elementId);
            if (!node) {
                showToastError('Elemen #' + elementId + ' tidak ditemukan');
                return;
            }

            // Nama file sesuai konteks
            const filename = (elementId.startsWith('card-') ? 'kartu-' + elementId.replace('card-', '') : (elementId === 'kartu-grid' ? 'kartu-kpi' : elementId)) + '.png';

            // Pembuatan gambar di dalam PROMISE blob (tanpa await SEBELUM write)
            let capturedBlob = null;
            const blobPromise = (async () => {
                let wrapper = null;
                let captureTarget = node;

                try {
                    // Poin 4: Saat menyalin SATU kartu indikator: buat wrapper sementara di luar layar
                    // berisi klon <svg><defs> gradient + klon kartu agar ikon dan gauge tidak hitam
                    if (elementId.startsWith('card-')) {
                        wrapper = document.createElement('div');
                        wrapper.style.position = 'fixed';
                        wrapper.style.left = '-9999px';
                        wrapper.style.top = '0';
                        wrapper.style.zIndex = '-9999';
                        wrapper.style.backgroundColor = '#ffffff';

                        const defsSvg = document.querySelector('#kartu-grid > svg') || document.querySelector('svg defs')?.closest('svg');
                        if (defsSvg) {
                            wrapper.appendChild(defsSvg.cloneNode(true));
                        }

                        const cardClone = node.cloneNode(true);
                        cardClone.style.width = (node.offsetWidth || 280) + 'px';
                        wrapper.appendChild(cardClone);

                        document.body.appendChild(wrapper);
                        captureTarget = cardClone;
                    }

                    const blob = await renderTargetToBlob(captureTarget);
                    capturedBlob = blob;
                    return blob;
                } catch (renderErr) {
                    console.error('SALIN GAGAL', renderErr, renderErr?.target?.src || renderErr?.target);
                    throw renderErr;
                } finally {
                    if (wrapper && wrapper.parentNode) {
                        wrapper.parentNode.removeChild(wrapper);
                    }
                }
            })();

            // Jika navigator.clipboard atau ClipboardItem tidak ada (bukan https/localhost)
            if (!navigator.clipboard || !window.ClipboardItem) {
                blobPromise.then(blob => {
                    downloadBlob(blob, filename);
                    showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                    if (clickedBtn) markButtonCopied(clickedBtn);
                }).catch(err => {
                    console.error('SALIN GAGAL', err, err?.target?.src || err?.target);
                    const errDetail = err?.message || err?.type || String(err);
                    showToastError(`Gagal membuat gambar: ${errDetail}`);
                });
                return;
            }

            // Panggil navigator.clipboard.write SECARA SINKRON sebagai pernyataan pertama
            try {
                navigator.clipboard.write([
                    new ClipboardItem({ 'image/png': blobPromise })
                ]).then(() => {
                    showToastSuccess(successMsg);
                    if (clickedBtn) markButtonCopied(clickedBtn);
                }).catch(err => {
                    console.error('SALIN GAGAL (clipboard write):', err, err?.target?.src || err?.target);
                    (capturedBlob ? Promise.resolve(capturedBlob) : blobPromise)
                        .then(blob => {
                            downloadBlob(blob, filename);
                            showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                            if (clickedBtn) markButtonCopied(clickedBtn);
                        })
                        .catch(renderErr => {
                            console.error('SALIN GAGAL', renderErr, renderErr?.target?.src || renderErr?.target);
                            const errDetail = renderErr?.message || renderErr?.type || String(renderErr);
                            showToastError(`Gagal membuat gambar: ${errDetail}`);
                        });
                });
            } catch (syncErr) {
                console.error('SALIN GAGAL (sync write):', syncErr, syncErr?.target?.src || syncErr?.target);
                blobPromise.then(blob => {
                    downloadBlob(blob, filename);
                    showToastWarning(`Izin clipboard ditolak, gambar diunduh sebagai ${filename}`);
                    if (clickedBtn) markButtonCopied(clickedBtn);
                }).catch(renderErr => {
                    console.error('SALIN GAGAL', renderErr, renderErr?.target?.src || renderErr?.target);
                    const errDetail = renderErr?.message || renderErr?.type || String(renderErr);
                    showToastError(`Gagal membuat gambar: ${errDetail}`);
                });
            }
        }
        window.copyElement = copyElement;

        // Fungsi salin isi tabel KPI ke clipboard sebagai HTML + teks TSV
        async function copyKpiTable(e = null) {
            const clickedBtn = e ? e.target.closest('button') : null;
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            const table = document.getElementById('tabel-kpi');
            if (!table) return;

            const clone = table.cloneNode(true);
            const origCells = table.querySelectorAll('th, td');
            const cloneCells = clone.querySelectorAll('th, td');
            
            for (let i = 0; i < origCells.length; i++) {
                const origStyle = window.getComputedStyle(origCells[i]);
                cloneCells[i].style.backgroundColor = origStyle.backgroundColor;
                cloneCells[i].style.color = origStyle.color;
                cloneCells[i].style.fontWeight = origStyle.fontWeight;
                cloneCells[i].style.fontSize = origStyle.fontSize;
                cloneCells[i].style.textAlign = origStyle.textAlign;
                cloneCells[i].style.padding = origStyle.padding;
                cloneCells[i].style.borderBottom = origStyle.borderBottom;
                cloneCells[i].style.fontFamily = 'Arial, sans-serif';
            }

            clone.style.borderCollapse = 'collapse';
            clone.style.width = '100%';
            clone.style.fontFamily = 'Arial, sans-serif';

            const htmlString = clone.outerHTML;

            let tsv = '';
            table.querySelectorAll('tr').forEach(row => {
                const rowData = Array.from(row.querySelectorAll('th, td')).map(c => c.innerText.trim());
                tsv += rowData.join('\t') + '\n';
            });

            const htmlBlob = new Blob([htmlString], { type: 'text/html' });
            const textBlob = new Blob([tsv], { type: 'text/plain' });

            if (!navigator.clipboard || !window.ClipboardItem) {
                showToastError('Clipboard tidak didukung browser ini.');
                return;
            }

            try {
                await navigator.clipboard.write([
                    new ClipboardItem({
                        'text/html': htmlBlob,
                        'text/plain': textBlob
                    })
                ]);
                showToastSuccess('Tabel Tersalin');
                if (clickedBtn) markButtonCopied(clickedBtn);
            } catch (err) {
                console.error(err.name, err.message);
                showToastError('Gagal menyalin tabel: ' + (err.message || 'Izin ditolak'));
            }
        }
        window.copyKpiTable = copyKpiTable;

        // Fallback untuk event delegasi umum
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-copy]');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            const type = btn.dataset.copy;
            const targetSel = btn.dataset.target;
            const targetEl = document.querySelector(targetSel);
            if (!targetEl) return;

            if (type === 'node') {
                copyElement(targetEl.id || targetSel.replace('#', ''), 'Tersalin', e);
            } else if (type === 'table') {
                copyKpiTable(e);
            }
        });

        let toastTimeout;
        function showToast(msg, bgClass, duration = 3000) {
            const toast = document.getElementById('copy-toast');
            if (!toast) return;
            toast.innerText = msg;
            toast.className = `fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl z-50 text-white ${bgClass}`;
            
            // Masuk: geser dari kanan 250ms
            toast.classList.remove('toast-hide');
            toast.classList.add('toast-show');
            
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                // Keluar: fade 200ms
                toast.classList.remove('toast-show');
                toast.classList.add('toast-hide');
            }, duration);
        }

        function showToastSuccess(msg) {
            showToast(msg, 'bg-[#12544F]', 3000);
        }

        function showToastWarning(msg) {
            showToast(msg, 'bg-amber-600 max-w-md text-sm', 6000);
        }

        function showToastError(msg) {
            showToast(msg, 'bg-red-600', 5000);
        }

        // Hitung naik angka dengan requestAnimationFrame (750ms)
        function animateCountUp(el, duration = 750) {
            const finalStr = el.getAttribute('data-final');
            if (!finalStr || finalStr === '-' || finalStr.includes('Menunggu')) return;

            const hasPercent = finalStr.endsWith('%');
            const cleanFinal = hasPercent ? finalStr.slice(0, -1).trim() : finalStr;

            let decimals = 0;
            if (cleanFinal.includes(',')) {
                decimals = cleanFinal.split(',')[1].length;
            }

            const cleanNumStr = cleanFinal.replace(/\./g, '').replace(',', '.');
            const targetVal = parseFloat(cleanNumStr);
            if (isNaN(targetVal)) return;

            function formatID(val, dec) {
                const parts = val.toFixed(dec).split('.');
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                const numStr = dec > 0 ? parts.join(',') : parts[0];
                return hasPercent ? (numStr + '%') : numStr;
            }

            const startTime = performance.now();
            el.textContent = formatID(0, decimals);

            function step(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const currentVal = targetVal * easeOut;

                if (progress < 1) {
                    el.textContent = formatID(currentVal, decimals);
                    requestAnimationFrame(step);
                } else {
                    // Teks akhir HARUS identik persis dengan nilai dari server (format Indonesia)
                    el.textContent = finalStr;
                }
            }

            requestAnimationFrame(step);
        }

        // Animasi saat halaman dimuat (sekali)
        document.addEventListener('DOMContentLoaded', function() {
            if (window.__dashboardAnimated) return;
            window.__dashboardAnimated = true;

            const isReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const banner = document.getElementById('period-banner');
            const cards = document.querySelectorAll('#cards-grid .kpi-card');
            const rows = document.querySelectorAll('#tabel-kpi tbody tr');

            if (isReduced) {
                if (banner) banner.classList.add('banner-entered');
                cards.forEach(c => c.classList.add('card-entered'));
                rows.forEach(r => r.classList.add('row-entered'));
                document.querySelectorAll('.gauge-arc').forEach(arc => {
                    const target = arc.getAttribute('data-target-offset');
                    if (target !== null) arc.style.strokeDashoffset = target;
                });
                return;
            }

            // 1. Banner periode: fade-in + naik 12px, 400ms, ease-out
            if (banner) {
                banner.classList.add('banner-entered');
            }

            // 2. Tiap kartu indikator: fade-in + naik 12px, 400ms, stagger 50ms, ease-out
            cards.forEach((card, i) => {
                const cardDelay = i * 50;
                setTimeout(() => {
                    card.classList.add('card-entered');

                    // Angka Realisasi dan Achievement di kartu menghitung naik dari 0 ke nilai akhir (750ms)
                    card.querySelectorAll('.count-up').forEach(countEl => animateCountUp(countEl, 750));

                    // Gauge: busur terisi dari 0 ke nilainya, 800ms ease-out, dimulai setelah kartunya muncul
                    const arc = card.querySelector('.gauge-arc');
                    if (arc) {
                        const target = arc.getAttribute('data-target-offset');
                        const total = arc.getAttribute('data-total-len') || '150.8';
                        arc.style.transition = 'none';
                        arc.style.strokeDashoffset = total;
                        void arc.getBoundingClientRect();
                        arc.style.transition = 'stroke-dashoffset 800ms cubic-bezier(0, 0, 0.2, 1)';
                        arc.style.strokeDashoffset = target;
                    }
                }, cardDelay);
            });

            // 3. Tabel KPI: baris fade-in berurutan (stagger 30ms)
            rows.forEach((row, i) => {
                row.classList.add('kpi-row-entrance');
                setTimeout(() => {
                    row.classList.add('row-entered');
                }, i * 30);
            });
        });

        // ── Dashboard Trend Chart Component ──
        const rawCharts = @json($data['charts'] ?? []);
        const currentYear = {{ \Carbon\Carbon::parse($selectedDate ?? now())->year }};

        const indicatorMeta = {
            'tbs_proses': { label: 'TBS Olah', fullLabel: 'Tren Bulanan TBS Olah vs Target', satuan: 'Ton', key: 'tbs_bulanan', dec: 0 },
            'oer': { label: 'OER', fullLabel: 'Tren Bulanan OER (Rendemen Minyak) vs Target', satuan: '%', key: 'oer_bulanan', dec: 2 },
            'ker': { label: 'KER', fullLabel: 'Tren Bulanan KER (Rendemen Kernel) vs Target', satuan: '%', key: 'ker_bulanan', dec: 2 },
            'kapasitas': { label: 'Kapasitas', fullLabel: 'Tren Bulanan Kapasitas Olah vs Standar 90 TPH', satuan: 'Ton/Jam', key: 'kapasitas_bulanan', dec: 2 },
            'uf_commercial': { label: 'UF Commercial', fullLabel: 'Tren Bulanan UF Commercial vs Target', satuan: '%', key: 'uf_bulanan', dec: 2 },
            'alb': { label: 'ALB', fullLabel: 'Tren Bulanan Kadar ALB vs Standar', satuan: '%', key: 'alb_bulanan', dec: 2 },
            'oil_losses': { label: 'Oil Losses', fullLabel: 'Tren Bulanan Oil Losses vs Standar', satuan: '%', key: 'oil_losses_bulanan', dec: 3 }
        };

        window.dashboardChartComponent = function() {
            return {
                activeKey: 'tbs_proses',
                chartInstance: null,
                tabList: Object.keys(indicatorMeta).map(k => ({ key: k, label: indicatorMeta[k].label })),
                get currentMeta() {
                    return indicatorMeta[this.activeKey] || indicatorMeta['tbs_proses'];
                },
                get stats() {
                    const meta = this.currentMeta;
                    const items = (rawCharts && rawCharts[meta.key]) ? rawCharts[meta.key] : [];
                    const validVals = items.map(x => parseFloat(x.nilai)).filter(v => !isNaN(v) && v > 0);
                    
                    if (validVals.length === 0) {
                        return { avg: '-', max: '-', maxPeriode: '', target: '-' };
                    }

                    const sum = validVals.reduce((a, b) => a + b, 0);
                    const avg = sum / validVals.length;
                    const maxVal = Math.max(...validVals);
                    const maxItem = items.find(x => parseFloat(x.nilai) === maxVal);

                    // Last known target
                    const validTargets = items.map(x => parseFloat(x.anggaran)).filter(v => !isNaN(v) && v > 0);
                    const lastTarget = validTargets.length > 0 ? validTargets[validTargets.length - 1] : null;

                    const fmt = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: meta.dec, minimumFractionDigits: meta.dec }).format(v);

                    return {
                        avg: fmt(avg),
                        max: fmt(maxVal),
                        maxPeriode: maxItem ? maxItem.periode : '',
                        target: lastTarget !== null ? fmt(lastTarget) : '-'
                    };
                },
                init() {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.renderChart();
                        }, 80);
                    });
                },
                setIndicator(key) {
                    this.activeKey = key;
                    this.$nextTick(() => {
                        this.renderChart();
                    });
                },
                renderChart() {
                    const canvas = document.getElementById('dashboardTrendChart');
                    if (!canvas || typeof Chart === 'undefined') return;

                    const existingChart = Chart.getChart ? Chart.getChart(canvas) : this.chartInstance;
                    if (existingChart) {
                        existingChart.destroy();
                        this.chartInstance = null;
                    }

                    const meta = this.currentMeta;
                    const items = (rawCharts && rawCharts[meta.key]) ? rawCharts[meta.key] : [];
                    const labels = items.map(x => x.periode);
                    const values = items.map(x => (x.nilai !== null && x.nilai !== '') ? parseFloat(x.nilai) : null);
                    const targets = items.map(x => (x.anggaran !== null && x.anggaran !== '') ? parseFloat(x.anggaran) : null);

                    const ctx = canvas.getContext('2d');

                    // Gradient for Realisasi bars
                    const gradient = ctx.createLinearGradient(0, 0, 0, 200);
                    gradient.addColorStop(0, '#12544F');
                    gradient.addColorStop(1, '#1e7a73');

                    const datasets = [
                        {
                            label: 'Realisasi',
                            data: values,
                            backgroundColor: gradient,
                            hoverBackgroundColor: '#0d3e3a',
                            borderRadius: 4,
                            barPercentage: 0.7,
                            categoryPercentage: 0.8,
                            maxBarThickness: 54,
                            type: 'bar',
                            order: 2
                        }
                    ];

                    const hasTarget = targets.some(t => t !== null && t > 0);
                    if (hasTarget) {
                        datasets.push({
                            label: 'Target Anggaran',
                            data: targets,
                            borderColor: '#D97706',
                            backgroundColor: '#D97706',
                            borderWidth: 2,
                            borderDash: [5, 4],
                            tension: 0.2,
                            pointRadius: 3.5,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#D97706',
                            pointBorderWidth: 2,
                            type: 'line',
                            fill: false,
                            order: 1
                        });
                    }

                    this.chartInstance = new Chart(canvas, {
                        data: {
                            labels: labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            resizeDelay: 100,
                            animation: { duration: 400 },
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            scales: {
                                y: {
                                    beginAtZero: ['tbs_proses', 'kapasitas', 'uf_commercial', 'oer', 'ker'].includes(this.activeKey),
                                    grid: { color: 'rgba(226, 232, 240, 0.6)' },
                                    title: {
                                        display: true,
                                        text: meta.satuan,
                                        color: '#64748b',
                                        font: { size: 10.5, weight: 'bold' }
                                    },
                                    ticks: {
                                        color: '#64748b',
                                        font: { size: 10.5 },
                                        precision: meta.dec,
                                        callback: function(val) {
                                            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: meta.dec }).format(val);
                                        }
                                    }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: {
                                        color: '#334155',
                                        font: { size: 10.5, weight: 'bold' }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    align: 'end',
                                    labels: {
                                        boxWidth: 10,
                                        font: { size: 10.5, weight: 'bold' },
                                        color: '#334155'
                                    }
                                },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleColor: '#ffffff',
                                    titleFont: { size: 11, weight: 'bold' },
                                    bodyColor: '#f1f5f9',
                                    bodyFont: { size: 10.5 },
                                    borderColor: '#334155',
                                    borderWidth: 1,
                                    padding: 8,
                                    cornerRadius: 6,
                                    callbacks: {
                                        title: function(items) {
                                            return 'Periode: ' + (items[0]?.label || '');
                                        },
                                        label: function(ctx) {
                                            const v = ctx.parsed.y;
                                            if (v === null || isNaN(v)) return ' ' + ctx.dataset.label + ': -';
                                            const formatted = new Intl.NumberFormat('id-ID', { maximumFractionDigits: meta.dec, minimumFractionDigits: meta.dec }).format(v);
                                            return ' ' + ctx.dataset.label + ': ' + formatted + ' ' + meta.satuan;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            };
        };

        if (window.Alpine) {
            Alpine.data('dashboardChartComponent', window.dashboardChartComponent);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data('dashboardChartComponent', window.dashboardChartComponent);
            });
        }
    </script>

    <!-- Toast Notification -->
    <div id="copy-toast" class="fixed bottom-6 right-6 font-medium px-5 py-3 rounded-lg shadow-xl z-50">
        Tersalin
    </div>

</x-app-layout>