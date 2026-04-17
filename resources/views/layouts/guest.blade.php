<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Perpustakaan') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 min-h-screen overflow-x-hidden">
    {{-- Soft background elements --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[30%] -left-[10%] w-[70%] h-[70%] bg-emerald-100/50 rounded-full blur-[100px] animate-float"></div>
        <div class="absolute top-[20%] -right-[20%] w-[60%] h-[60%] bg-teal-100/40 rounded-full blur-[80px] animate-float-delayed"></div>
        <div class="absolute -bottom-[20%] left-[10%] w-[50%] h-[50%] bg-green-100/50 rounded-full blur-[90px] animate-float"></div>
    </div>
    
    {{-- Main Container --}}
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-[400px] animate-slide-up">
            {{-- Logo & Title --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl mb-4 shadow-xl shadow-emerald-500/10 border border-emerald-50">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.5 5.5h15c0.5 0 0.8 0.4 0.6 0.8l-7.5 13.4c-0.3 0.5-1 0.5-1.3 0L3.8 6.3c-0.2-0.4 0.1-0.8 0.7-0.8z" />
                        <circle cx="12" cy="9" r="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v4M8 10c1 3 3 5 4 5s3-2 4-5" />
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Perpustakaan Digital</h1>
                <p class="text-[14px] text-slate-500 mt-1 font-medium">Platform Modern Manajemen Buku</p>
            </div>

            {{-- Form Card --}}
            <div class="elegant-card p-8 sm:p-10 mb-8 relative bg-white/80 backdrop-blur-xl">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-t-2xl"></div>
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <p class="text-center text-[13px] text-slate-400 font-medium">
                &copy; {{ date('Y') }} Sistem Perpustakaan Modern
            </p>
        </div>
    </div>
</body>
</html>
