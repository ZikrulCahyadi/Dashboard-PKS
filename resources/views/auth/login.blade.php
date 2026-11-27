<x-guest-layout>
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <div class="mb-8 text-left">
        <h2 class="text-2xl xl:text-3xl font-black text-[#155750] tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-sm font-medium text-gray-500 mt-1">Silakan masuk untuk melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <!-- Username or Email Address -->
        <div>
            <label for="login" class="flex items-center gap-2 text-xs font-bold text-[#155750] uppercase tracking-wider mb-2">
                <svg class="w-4 h-4 text-[#155750]" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                <span>Username</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <input id="login" type="text" name="login" value="{{ old('login', old('email')) }}" required autofocus autocomplete="username" 
                    placeholder="Masukkan username atau email Anda"
                    class="w-full h-12 rounded-xl border border-gray-300 focus:border-[#155750] focus:ring-1 focus:ring-[#155750] shadow-xs pl-10 pr-4 text-sm text-gray-800 placeholder-gray-400 transition-colors" 
                    :class="submitting ? 'opacity-70 bg-gray-50 cursor-not-allowed' : ''" :readonly="submitting" />
            </div>
            <x-input-error :messages="$errors->get('login') ?: $errors->get('email')" class="mt-2 text-red-600 text-xs font-semibold" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <label for="password" class="flex items-center gap-2 text-xs font-bold text-[#155750] uppercase tracking-wider mb-2">
                <svg class="w-4 h-4 text-[#155750]" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
                <span>Password</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" 
                    placeholder="Masukkan password"
                    class="w-full h-12 rounded-xl border border-gray-300 focus:border-[#155750] focus:ring-1 focus:ring-[#155750] shadow-xs pl-10 pr-11 text-sm text-gray-800 placeholder-gray-400 transition-colors" 
                    :class="submitting ? 'opacity-70 bg-gray-50 cursor-not-allowed' : ''" :readonly="submitting" />
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" x-cloak style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.51-2.936m2.91-2.91A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.39 2.5m-2.22 2.22A3 3 0 0110.18 13.82m3.64-3.64A3 3 0 0010 12m4.5 4.5l-9-9" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-xs font-semibold" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" checked class="rounded border-gray-300 text-[#155750] focus:ring-[#155750] shadow-xs w-4 h-4 cursor-pointer transition-colors">
            <label for="remember_me" class="ms-2 text-xs font-semibold text-gray-700 cursor-pointer select-none">Ingat saya</label>
        </div>

        <div class="pt-2">
            <button type="submit" 
                :disabled="submitting"
                class="w-full h-12 flex justify-center items-center gap-2 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-[#155750] hover:bg-[#0f433d] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#155750] transition-all"
                :class="submitting ? 'opacity-80 cursor-wait' : ''">
                <span x-show="!submitting" class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span>Masuk</span>
                </span>
                <span x-show="submitting" x-cloak style="display: none;" class="flex items-center gap-2">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Memproses...
                </span>
            </button>
        </div>
    </form>
</x-guest-layout>
