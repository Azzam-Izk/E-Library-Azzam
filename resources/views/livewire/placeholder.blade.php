<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Perpustakaan' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 min-h-screen">
    <div class="flex">
        @include('components.sidebar')
        
        <div class="flex-1 flex flex-col min-h-screen">
            @include('components.navbar')
            
            <main class="flex-1 p-5 md:p-8 xl:px-12 max-w-7xl w-full mx-auto">
                <div class="flex flex-col items-center justify-center min-h-[60vh] animate-fade-in">
                    <div class="bg-white rounded-[24px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] p-10 max-w-md w-full text-center border border-slate-100">
                        <div class="w-24 h-24 bg-emerald-50 rounded-[20px] flex items-center justify-center mx-auto mb-6 border border-emerald-100 rotate-3 hover:rotate-0 transition-transform duration-300">
                            <svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" 
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-800 mb-2">{{ $title ?? 'Halaman' }}</h2>
                        <p class="text-slate-500 mb-8 font-medium">{{ $message ?? 'Halaman ini sedang dalam pengembangan dan akan segera siap digunakan.' }}</p>
                        
                        <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 text-left mb-8">
                            <p class="text-[13px] text-amber-700 font-bold flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
                                </svg>
                                Sedang Dikerjakan
                            </p>
                        </div>
                        
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.3)] hover:-translate-y-0.5 font-bold text-[14px] transition-all w-full justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                            </svg>
                            Kembali ke Dashboard Utama
                        </a>
                    </div>
                </div>
            </main>
            
            <footer class="py-5 px-6 border-t border-slate-200/60 bg-white/50 backdrop-blur-sm mt-auto">
                <p class="text-center text-slate-400 text-[13px]">
                    &copy; {{ date('Y') }} Perpustakaan Digital. Dibuat dengan Elegant UI.
                </p>
            </footer>
        </div>
    </div>
    @livewireScripts
</body>
</html>
