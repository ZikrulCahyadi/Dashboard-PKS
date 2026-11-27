<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard PKS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white flex min-h-screen">
    
    <!-- Left Panel (Hidden on Mobile) -->
    <div class="hidden lg:flex flex-col justify-between w-5/12 relative overflow-hidden text-white" 
         style="background-color: #155750; background: linear-gradient(165deg, #18635b 0%, #155750 45%, #104842 80%, #0d3b36 100%);">
        
        <!-- Decorative Organic Waves Overlay (Gradient Wave Curves) -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none select-none z-0" viewBox="0 0 500 800" fill="none" preserveAspectRatio="none">
            <!-- Broad Translucent White Curve -->
            <path d="M 500 80 C 300 200 200 440 500 660" stroke="rgba(255, 255, 255, 0.06)" stroke-width="80" fill="none" />
            <!-- Soft White Overlay Curve -->
            <path d="M 500 0 C 240 160 160 520 500 780" stroke="rgba(255, 255, 255, 0.04)" stroke-width="60" fill="none" />
            <!-- Deep Teal Ribbon Wave -->
            <path d="M 500 220 C 360 340 300 480 500 590" stroke="rgba(10, 45, 41, 0.4)" stroke-width="45" fill="none" />
        </svg>

        <!-- Inline Keyframe Animations for Mill & Tanks -->
        <style>
            /* 1. Animated Chimney Steam Plumes */
            @keyframes steamPuff1 {
                0% { transform: translateY(0) scale(1) translateX(0); opacity: 0.7; }
                40% { transform: translateY(-30px) scale(1.4) translateX(8px); opacity: 0.4; }
                80% { transform: translateY(-60px) scale(1.8) translateX(18px); opacity: 0.15; }
                100% { transform: translateY(-75px) scale(2.2) translateX(26px); opacity: 0; }
            }
            @keyframes steamPuff2 {
                0% { transform: translateY(0) scale(0.9) translateX(0); opacity: 0.6; }
                45% { transform: translateY(-35px) scale(1.5) translateX(-8px); opacity: 0.35; }
                85% { transform: translateY(-68px) scale(1.9) translateX(-18px); opacity: 0.1; }
                100% { transform: translateY(-85px) scale(2.3) translateX(-26px); opacity: 0; }
            }
            @keyframes steamPuff3 {
                0% { transform: translateY(0) scale(1.1) translateX(0); opacity: 0.65; }
                50% { transform: translateY(-40px) scale(1.6) translateX(5px); opacity: 0.3; }
                100% { transform: translateY(-80px) scale(2.1) translateX(15px); opacity: 0; }
            }

            /* 2. Pipeline Liquid Flow (CPO Pumping Animation) */
            @keyframes liquidPipeFlow {
                from { stroke-dashoffset: 48; }
                to { stroke-dashoffset: 0; }
            }

            /* 3. TBS Fruit Conveyor Flight Motion */
            @keyframes conveyorRun {
                from { stroke-dashoffset: 36; }
                to { stroke-dashoffset: 0; }
            }

            /* 4. Aviation Obstruction Beacons (Flashing) */
            @keyframes redBeaconFlash {
                0%, 100% { opacity: 0.25; transform: scale(0.9); }
                50% { opacity: 1; transform: scale(1.4); filter: drop-shadow(0 0 8px #ef4444); }
            }
            @keyframes amberBeaconFlash {
                0%, 100% { opacity: 0.3; transform: scale(0.9); }
                50% { opacity: 1; transform: scale(1.3); filter: drop-shadow(0 0 7px #f59e0b); }
            }

            /* 5. Tank CPO Fluid Wave & Sight-Glass Pulse */
            @keyframes fluidWave {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-4px); }
            }
            @keyframes cpoGlowPulse {
                0%, 100% { opacity: 0.6; filter: drop-shadow(0 0 3px #f59e0b); }
                50% { opacity: 0.95; filter: drop-shadow(0 0 10px #fbbf24); }
            }

            .steam-1 { animation: steamPuff1 3.2s cubic-bezier(0.4, 0, 0.2, 1) infinite; transform-origin: 742px 75px; }
            .steam-2 { animation: steamPuff2 4s cubic-bezier(0.4, 0, 0.2, 1) 1.4s infinite; transform-origin: 742px 75px; }
            .steam-3 { animation: steamPuff3 3.6s cubic-bezier(0.4, 0, 0.2, 1) 2.2s infinite; transform-origin: 742px 75px; }
            
            .cpo-pipe-stream { stroke-dasharray: 8 6; animation: liquidPipeFlow 1.1s linear infinite; }
            .conveyor-stream { stroke-dasharray: 4 8; animation: conveyorRun 1.4s linear infinite; }
            
            .beacon-chimney { animation: redBeaconFlash 1.6s ease-in-out infinite; transform-origin: 742px 68px; }
            .beacon-tank1 { animation: amberBeaconFlash 2.1s ease-in-out infinite; transform-origin: 122px 148px; }
            .beacon-tank2 { animation: amberBeaconFlash 2.4s ease-in-out 0.6s infinite; transform-origin: 272px 172px; }
            
            .cpo-fluid { animation: fluidWave 3.5s ease-in-out infinite; }
            .cpo-gauge { animation: cpoGlowPulse 2.8s ease-in-out infinite; }
        </style>

        <!-- Center: Logo & Dashboard PKS Title (Centered) -->
        <div class="flex-1 flex flex-col items-center justify-center text-center relative z-20 px-6 pb-48 pt-10">
            
            <!-- Clean Rounded-2xl White Logo Container -->
            <div class="w-20 h-20 bg-white rounded-2xl shadow-2xl flex items-center justify-center p-3.5 mb-4 border border-white/60 transition-transform hover:scale-105">
                <img src="{{ \App\Models\AppSetting::getLogoUrl() }}" alt="Logo" class="max-h-12 max-w-12 object-contain" />
            </div>

            <!-- Title: Dashboard PKS -->
            <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                Dashboard PKS
            </h1>
            
            <!-- Accent Underline Bar -->
            <div class="w-14 h-1 bg-white/40 rounded-full mx-auto mt-2.5 mb-2.5"></div>

            <!-- Subtitle -->
            <p class="text-xs xl:text-sm text-teal-100 font-medium tracking-wide">
                Sistem Pemantauan Operasional Real-Time
            </p>
        </div>

        <!-- Bottom: Animated PKS Factory & CPO Storage Tanks Hub (Grounded at the Very Bottom) -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none select-none z-10 overflow-hidden leading-none">
            <svg viewBox="0 0 900 340" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto block select-none pointer-events-none" preserveAspectRatio="xMidYMax meet">
                
                <!-- Background Silhouettes: Distant Sawit Fronds & Warehouse Roofs -->
                <g fill="#0e433d" opacity="0.65">
                    <path d="M 0 340 Q 15 250 40 190 Q 25 210 10 235 Q 50 180 85 170 Q 60 195 45 225 Q 95 175 130 190 Q 85 215 65 250 L 50 340 Z" />
                    <polygon points="460,340 460,205 535,175 610,205 610,340" />
                    <polygon points="610,340 610,220 685,195 760,220 760,340" />
                    <path d="M 850 340 Q 845 240 820 190 Q 840 210 855 235 Q 820 180 790 170 Q 820 195 835 225 Q 800 175 780 190 Q 815 215 835 250 L 850 340 Z" />
                </g>

                <!-- Foreground Industrial Profiles (Deep Dark Teal Silhouette) -->
                <g fill="#092c27">
                    
                    <!-- === TANGKI TIMBUN CPO (CPO STORAGE TANKS) === -->
                    <!-- Tangki 1: Main Big CPO Tank -->
                    <rect x="40" y="175" width="165" height="165" rx="4" />
                    <path d="M 38 175 L 122.5 145 L 207 175 Z" />
                    <rect x="119" y="137" width="8" height="9" rx="1" />

                    <!-- Tangki 2: Secondary CPO Tank -->
                    <rect x="220" y="195" width="140" height="145" rx="4" />
                    <path d="M 218 195 L 289.5 168 L 362 195 Z" />
                    <rect x="286" y="160" width="8" height="9" rx="1" />

                    <!-- Tangki 3: Buffer / Daily Tank -->
                    <rect x="375" y="225" width="95" height="115" rx="3" />
                    <path d="M 373 225 L 422.5 204 L 472 225 Z" />
                    <rect x="419" y="197" width="7" height="8" rx="1" />

                    <!-- === PKS PROCESSING MILL & STRUCTURES === -->
                    <!-- Fruit Hopper / Loading Ramp Reception -->
                    <polygon points="445,340 445,285 490,285 490,340" />
                    <polygon points="450,285 440,260 495,260 485,285" />

                    <!-- Main Mill Processing Hall (Stasiun Sterilizer, Thresher & Klarifikasi) -->
                    <polygon points="515,340 515,190 605,140 695,190 695,340" />
                    <!-- Roof Monitor / Louvered Ridge Ventilator -->
                    <polygon points="575,140 575,120 635,120 635,140" />
                    <polygon points="570,120 605,106 640,120" />

                    <!-- Boiler Bay Station -->
                    <polygon points="695,340 695,220 780,220 780,340" />

                    <!-- Tall Industrial Boiler Chimney Stack (Cerobong Asap PKS) -->
                    <polygon points="735,70 749,70 758,340 726,340" />
                    <rect x="732" y="66" width="20" height="4" rx="1" />

                    <!-- Kernel Plant Cyclone Separator & Silo -->
                    <rect x="795" y="235" width="55" height="105" rx="3" />
                    <polygon points="793,235 822.5,212 852,235" />
                    <polygon points="810,212 810,194 835,194 835,212" />
                    <path d="M 822.5 194 L 822.5 178" stroke="#092c27" stroke-width="4" />

                    <!-- Ground Foundation -->
                    <rect x="0" y="338" width="900" height="4" />
                </g>

                <!-- === ANIMATED CPO FLUID INSIDE TANKS (GOLDEN AMBER OIL LIQUID) === -->
                <!-- Tangki 1: Visible Liquid Cutaway / Animated CPO Fluid Level -->
                <g opacity="0.85">
                    <path class="cpo-fluid" d="M 52 230 Q 85 226 122 230 Q 165 234 193 230 L 193 336 L 52 336 Z" fill="url(#cpoFluidGrad1)" />
                </g>
                <!-- Tangki 2: Visible CPO Fluid Level -->
                <g opacity="0.8">
                    <path class="cpo-fluid" d="M 230 250 Q 260 246 290 250 Q 325 254 350 250 L 350 336 L 230 336 Z" fill="url(#cpoFluidGrad2)" />
                </g>

                <!-- Gradients for CPO Fluid -->
                <defs>
                    <linearGradient id="cpoFluidGrad1" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.9" />
                        <stop offset="100%" stop-color="#b45309" stop-opacity="0.35" />
                    </linearGradient>
                    <linearGradient id="cpoFluidGrad2" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#fbbf24" stop-opacity="0.85" />
                        <stop offset="100%" stop-color="#92400e" stop-opacity="0.3" />
                    </linearGradient>
                </defs>

                <!-- Architectural Accent Lines & Railings -->
                <g stroke="#2dd4bf" stroke-opacity="0.4" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                    
                    <!-- Tangki 1: Top Handrail & Spiral Stairway -->
                    <line x1="38" y1="168" x2="207" y2="168" stroke-width="1.6" />
                    <line x1="55" y1="168" x2="55" y2="175" />
                    <line x1="90" y1="168" x2="90" y2="175" />
                    <line x1="122" y1="168" x2="122" y2="175" />
                    <line x1="155" y1="168" x2="155" y2="175" />
                    <line x1="190" y1="168" x2="190" y2="175" />
                    <!-- Tangki 1: Spiral Safety Stairway -->
                    <path d="M 42 325 L 80 280 L 150 230 L 205 185" stroke-width="2" stroke="#2dd4bf" stroke-opacity="0.75" />

                    <!-- Tangki 2: Top Handrail & Spiral Stairs -->
                    <line x1="218" y1="188" x2="362" y2="188" stroke-width="1.6" />
                    <line x1="235" y1="188" x2="235" y2="195" />
                    <line x1="270" y1="188" x2="270" y2="195" />
                    <line x1="310" y1="188" x2="310" y2="195" />
                    <line x1="345" y1="188" x2="345" y2="195" />
                    <path d="M 222 325 L 255 285 L 315 240 L 360 205" stroke-width="2" stroke="#2dd4bf" stroke-opacity="0.75" />

                    <!-- Tangki 3: Handrail -->
                    <line x1="373" y1="218" x2="472" y2="218" stroke-width="1.5" />

                    <!-- Structural Pipe Rack Gantry (Tangki ke Stasiun Klarifikasi) -->
                    <line x1="205" y1="305" x2="515" y2="305" stroke-width="2.5" stroke="#2dd4bf" stroke-opacity="0.5" />
                    <line x1="205" y1="314" x2="515" y2="314" stroke-width="2.5" stroke="#2dd4bf" stroke-opacity="0.5" />
                    <line x1="212" y1="305" x2="212" y2="340" stroke-width="1.5" />
                    <line x1="368" y1="305" x2="368" y2="340" stroke-width="1.5" />
                    <line x1="475" y1="305" x2="475" y2="340" stroke-width="1.5" />

                    <!-- Inclined TBS Scraper Conveyor Bridge (Ramp to Mill) -->
                    <line x1="470" y1="300" x2="555" y2="195" stroke-width="3" stroke="#2dd4bf" stroke-opacity="0.6" />
                    <line x1="470" y1="308" x2="555" y2="203" stroke-width="3" stroke="#2dd4bf" stroke-opacity="0.6" />
                    <!-- Conveyor Truss Lattice -->
                    <line x1="480" y1="302" x2="492" y2="275" />
                    <line x1="502" y1="277" x2="514" y2="250" />
                    <line x1="524" y1="252" x2="536" y2="225" />

                    <!-- Mill Roof Ridge & Louver Accents -->
                    <line x1="515" y1="190" x2="605" y2="140" stroke-width="2" />
                    <line x1="605" y1="140" x2="695" y2="190" stroke-width="2" />
                    <line x1="580" y1="126" x2="630" y2="126" />
                    <line x1="580" y1="131" x2="630" y2="131" />

                    <!-- Boiler Chimney Rings & Structural Guy Wires -->
                    <line x1="734" y1="110" x2="750" y2="110" stroke-width="1.5" />
                    <line x1="732" y1="165" x2="752" y2="165" stroke-width="1.5" />
                    <line x1="730" y1="230" x2="754" y2="230" stroke-width="1.5" />
                    <line x1="735" y1="90" x2="700" y2="220" stroke-width="0.8" stroke-dasharray="3 3" opacity="0.6" />
                    <line x1="749" y1="90" x2="780" y2="230" stroke-width="0.8" stroke-dasharray="3 3" opacity="0.6" />
                </g>

                <!-- === ANIMATED PIPELINE CPO FLOW (MOVING GOLDEN LIQUID PULSE) === -->
                <g stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round">
                    <!-- Pipe Line 1: From Mill Klarifikasi to Tangki 1 -->
                    <line x1="515" y1="305" x2="205" y2="305" class="cpo-pipe-stream" />
                    <!-- Pipe Line 2: Feed Line to Tangki 2 -->
                    <line x1="368" y1="314" x2="220" y2="314" class="cpo-pipe-stream" />
                </g>

                <!-- === ANIMATED TBS CONVEYOR MOTION (MOVING FRUIT CLEATS) === -->
                <line x1="470" y1="296" x2="555" y2="191" stroke="#2dd4bf" stroke-width="2.5" stroke-linecap="round" class="conveyor-stream" />

                <!-- === CPO SIGHT-GLASS LEVEL GAUGES (PULSING AMBER GLOW) === -->
                <!-- Tank 1 Gauge -->
                <line x1="192" y1="225" x2="192" y2="320" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round" class="cpo-gauge" />
                <rect x="189" y="220" width="6" height="5" fill="#f59e0b" rx="1" />
                <rect x="189" y="320" width="6" height="5" fill="#f59e0b" rx="1" />

                <!-- Tank 2 Gauge -->
                <line x1="348" y1="245" x2="348" y2="320" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round" class="cpo-gauge" />
                <rect x="345" y="240" width="6" height="5" fill="#f59e0b" rx="1" />
                <rect x="345" y="320" width="6" height="5" fill="#f59e0b" rx="1" />

                <!-- Stenciled Tank Markings (Authentic PKS Typography) -->
                <text x="75" y="275" fill="rgba(255,255,255,0.3)" font-size="12" font-weight="900" letter-spacing="3" font-family="sans-serif">TANGKI 01</text>
                <text x="245" y="285" fill="rgba(255,255,255,0.3)" font-size="12" font-weight="900" letter-spacing="3" font-family="sans-serif">TANGKI 02</text>

                <!-- Glowing Factory Windows / Louvers -->
                <rect x="545" y="235" width="36" height="12" rx="2" fill="#2dd4bf" opacity="0.35" />
                <rect x="595" y="235" width="36" height="12" rx="2" fill="#2dd4bf" opacity="0.35" />
                <rect x="645" y="235" width="36" height="12" rx="2" fill="#2dd4bf" opacity="0.35" />

                <!-- === ANIMATED BOILER CHIMNEY STEAM (RISING SMOKE PUFFS) === -->
                <g fill="#ffffff">
                    <path class="steam-1" d="M 742 64 Q 732 40 744 24 Q 758 8 770 24 Q 758 44 750 64 Z" opacity="0.65" />
                    <path class="steam-2" d="M 744 60 Q 752 36 772 20 Q 788 15 782 34 Q 766 46 752 60 Z" opacity="0.55" />
                    <path class="steam-3" d="M 740 56 Q 730 32 748 14 Q 764 6 760 26 Q 752 42 746 56 Z" opacity="0.6" />
                </g>

                <!-- === ANIMATED AVIATION OBSTRUCTION LIGHTS (FLASHING BEACONS) === -->
                <!-- Chimney Top Red Flashing Beacon -->
                <circle cx="742" cy="64" r="4" fill="#ef4444" class="beacon-chimney" />
                
                <!-- Tank 1 Amber Flashing Beacon -->
                <circle cx="122.5" cy="142" r="3.5" fill="#f59e0b" class="beacon-tank1" />
                
                <!-- Tank 2 Amber Flashing Beacon -->
                <circle cx="289.5" cy="165" r="3" fill="#f59e0b" class="beacon-tank2" />

                <!-- Ground Horizon Line -->
                <line x1="0" y1="338" x2="900" y2="338" stroke="#2dd4bf" stroke-opacity="0.4" stroke-width="2" />
            </svg>
        </div>
    </div>

    <!-- Right Panel (Form) -->
    <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 relative overflow-hidden bg-white">
        
        <!-- Soft Brand Decorative Corner Curves (Top-Right) -->
        <div class="absolute -top-12 -right-12 w-72 h-72 pointer-events-none select-none">
            <svg viewBox="0 0 200 200" fill="none" class="w-full h-full">
                <circle cx="200" cy="0" r="160" fill="#155750" fill-opacity="0.04" />
                <circle cx="200" cy="0" r="110" fill="#155750" fill-opacity="0.07" />
                <circle cx="200" cy="0" r="60" fill="#155750" fill-opacity="0.10" />
            </svg>
        </div>

        <!-- Soft Brand Decorative Corner Curves (Bottom-Right) -->
        <div class="absolute -bottom-16 -right-16 w-80 h-80 pointer-events-none select-none">
            <svg viewBox="0 0 200 200" fill="none" class="w-full h-full">
                <circle cx="200" cy="200" r="170" fill="#155750" fill-opacity="0.04" />
                <circle cx="200" cy="200" r="120" fill="#155750" fill-opacity="0.07" />
                <circle cx="200" cy="200" r="70" fill="#155750" fill-opacity="0.10" />
            </svg>
        </div>

        <div class="w-full max-w-md relative z-10">
            
            <!-- Mobile Logo (Hidden on Desktop) -->
            <div class="lg:hidden text-center mb-10 flex flex-col items-center">
                <div class="inline-flex items-center justify-center p-3 bg-white border border-gray-200 shadow-md mb-3 rounded-2xl">
                    <img src="{{ \App\Models\AppSetting::getLogoUrl() }}" alt="Logo" class="h-12 w-auto object-contain" style="max-height: 48px; max-width: 140px; object-fit: contain;" />
                </div>
                <h1 class="text-3xl font-extrabold text-[#155750] tracking-tight">Dashboard PKS</h1>
            </div>

            <!-- Form Container -->
            {{ $slot }}
        </div>
    </div>

</body>
</html>
