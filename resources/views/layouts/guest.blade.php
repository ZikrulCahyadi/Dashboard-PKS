<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mill Performance') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white flex min-h-screen">
    
    <!-- Left Panel (Hidden on Mobile) -->
    <div class="hidden lg:flex flex-col justify-between w-5/12 bg-[#12544F] relative overflow-hidden p-16">
        
        <!-- Decorative SVG: Top Wave -->
        <svg class="absolute top-0 left-0 w-full h-64 text-white opacity-5 pointer-events-none" viewBox="0 0 1440 320" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,128L48,133.3C96,139,192,149,288,144C384,139,480,117,576,128C672,139,768,181,864,181.3C960,181,1056,139,1152,112C1248,85,1344,75,1392,69.3L1440,64L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
        </svg>

        <!-- Decorative SVG: Concentric Circles (Bottom Right) -->
        <svg class="absolute -bottom-32 -right-32 w-[500px] h-[500px] text-white opacity-10 pointer-events-none" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="250" cy="250" r="248" stroke="currentColor" stroke-width="4"/>
            <circle cx="250" cy="250" r="198" stroke="currentColor" stroke-width="4"/>
            <circle cx="250" cy="250" r="148" stroke="currentColor" stroke-width="4"/>
        </svg>

        <!-- Spacer for top padding to push content to center vertically if needed, 
             or just let flex do it. We have justify-between, so top item, middle item, bottom item. -->
        <div class="flex-1 flex flex-col justify-center relative z-10">
            <div>
                <div class="inline-flex items-center justify-center p-2.5 bg-white border border-white/30 shadow-md mb-8">
                    <img src="https://www.first-resources.com/wp-content/uploads/2024/06/fr-logo.png" alt="FR Logo" class="h-16 w-auto object-contain" />
                </div>
                <h1 class="text-5xl font-extrabold text-white mb-2 tracking-tight">Mill Performance</h1>
                <p class="text-lg text-green-300 font-bold uppercase tracking-widest mb-12">PKS Limpah Sejahtera</p>
                
                <div class="space-y-6">
                    <!-- Point 1 -->
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                        </div>
                        <p class="text-lg text-white font-medium">Upload LHP dan MRP, tanpa input manual</p>
                    </div>
                    
                    <!-- Point 2 -->
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <p class="text-lg text-white font-medium">9 indikator kinerja tampil otomatis</p>
                    </div>

                    <!-- Point 3 -->
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                        </div>
                        <p class="text-lg text-white font-medium">Siap dipakai untuk presentasi bulanan</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="relative z-10 text-sm text-green-300/80 font-medium pt-8">
            &copy; 2026 PT Limpah Sejahtera
        </div>
    </div>

    <!-- Right Panel (Form) -->
    <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 relative" style="background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);">
        <div class="w-full max-w-md relative z-10">
            
            <!-- Mobile Logo (Hidden on Desktop) -->
            <div class="lg:hidden text-center mb-10 flex flex-col items-center">
                <div class="inline-flex items-center justify-center p-2.5 bg-white border border-gray-300 shadow-xs mb-4">
                    <img src="https://www.first-resources.com/wp-content/uploads/2024/06/fr-logo.png" alt="FR Logo" class="h-14 w-auto object-contain" />
                </div>
                <h1 class="text-3xl font-extrabold text-[#12544F] tracking-tight">Mill Performance</h1>
                <p class="text-sm text-gray-500 font-bold uppercase tracking-widest mt-1">PKS Limpah Sejahtera</p>
            </div>

            <!-- Form Container -->
            {{ $slot }}

            <!-- Mobile Footer -->
            <p class="lg:hidden text-center text-sm text-gray-400 mt-12 font-medium">
                &copy; 2026 PT Limpah Sejahtera
            </p>
        </div>
    </div>

</body>
</html>
