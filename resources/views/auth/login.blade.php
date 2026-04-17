<x-guest-layout>
    {{-- Header --}}
    <div class="text-center mb-8">
        <h2 class="text-xl font-bold text-slate-800">Selamat Datang Kembali!</h2>
        <p class="text-[13px] font-medium text-slate-500 mt-1.5">Masuk ke akun Anda untuk melanjutkan</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-[13px] font-bold text-slate-700 mb-2">Alamat Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="block w-full pl-11 pr-4 py-3 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green transition-all"
                    placeholder="nama@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-[13px] font-bold text-slate-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[12px] font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">Lupa Password?</a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="block w-full pl-11 pr-4 py-3 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green transition-all"
                    placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        {{-- Remember --}}
        <div class="flex items-center text-[13px]">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center justify-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="peer w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500/30 focus:ring-offset-0 cursor-pointer">
                </div>
                <span class="ml-2.5 font-medium text-slate-600 group-hover:text-slate-800 transition-colors">Ingat saya</span>
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full flex items-center justify-center gap-2 px-4 py-3.5 mt-2
                   bg-emerald-500 hover:bg-emerald-600 text-white text-[14px] font-bold rounded-xl 
                   shadow-[0_4px_12px_rgba(16,185,129,0.3)] hover:shadow-[0_6px_16px_rgba(16,185,129,0.4)] hover:-translate-y-0.5 transition-all duration-300
                   focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:ring-offset-2 focus:ring-offset-white">
            Masuk Sekarang
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </button>
    </form>

    {{-- Divider --}}
    <div class="relative my-7">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="px-3 bg-white text-[12px] font-bold text-slate-400 uppercase tracking-wider">Atau</span>
        </div>
    </div>

    {{-- Register Link --}}
    <div class="text-center">
        <p class="text-[13px] font-medium text-slate-500">
            Belum mempunyai akun?
        </p>
        <a href="{{ route('register') }}" class="inline-block mt-2 px-6 py-2 border-2 border-emerald-100 text-emerald-600 font-bold text-[13px] rounded-xl hover:bg-emerald-50 hover:border-emerald-200 transition-colors">
            Daftar Akun Baru
        </a>
    </div>
</x-guest-layout>
