<x-guest-layout>
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <div class="mb-10 text-center lg:text-left">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Masuk</h2>
        <p class="text-base font-medium text-gray-500 mt-2">Masukkan email dan password Anda</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                    class="w-full h-12 rounded-xl border-gray-300 focus:border-[#12544F] focus:ring focus:ring-[#12544F]/20 shadow-sm pl-11 pr-4 text-base transition-colors" 
                    :class="submitting ? 'opacity-70 bg-gray-50 cursor-not-allowed' : ''" :readonly="submitting" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm font-semibold" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" 
                    class="w-full h-12 rounded-xl border-gray-300 focus:border-[#12544F] focus:ring focus:ring-[#12544F]/20 shadow-sm pl-11 pr-12 text-base transition-colors" 
                    :class="submitting ? 'opacity-70 bg-gray-50 cursor-not-allowed' : ''" :readonly="submitting" />
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" x-cloak style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.51-2.936m2.91-2.91A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.39 2.5m-2.22 2.22A3 3 0 0110.18 13.82m3.64-3.64A3 3 0 0010 12m4.5 4.5l-9-9" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm font-semibold" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" checked class="rounded border-gray-300 text-[#12544F] focus:ring-[#12544F] shadow-sm w-4 h-4 cursor-pointer transition-colors">
            <label for="remember_me" class="ms-2 text-sm font-medium text-gray-600 cursor-pointer select-none">Ingat saya</label>
        </div>

        <div class="pt-2">
            <button type="submit" 
                :disabled="submitting"
                class="w-full h-12 flex justify-center items-center border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-[#12544F] hover:bg-[#0d3b37] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#12544F] transition-all"
                :class="submitting ? 'opacity-80 cursor-wait' : ''">
                <span x-show="!submitting">Masuk</span>
                <span x-show="submitting" x-cloak style="display: none;" class="flex items-center">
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
