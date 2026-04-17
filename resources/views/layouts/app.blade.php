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
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-sm text-slate-800 bg-slate-50 min-h-screen">
        <div x-data="{ sidebarOpen: false }" class="flex">
            
            {{-- Mobile sidebar overlay --}}
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm lg:hidden"
                 @click="sidebarOpen = false">
            </div>
            
            {{-- Sidebar --}}
            <div x-show="sidebarOpen"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed inset-y-0 left-0 z-50 w-72 lg:hidden">
                @include('components.sidebar')
            </div>
            
            {{-- Sidebar - Desktop --}}
            <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72">
                @include('components.sidebar')
            </div>
            
            {{-- Main content --}}
            <div class="lg:pl-72 flex flex-col flex-1 min-h-screen w-full">
                @include('components.navbar')
                
                <main class="flex-1 p-5 md:p-8 xl:px-12 max-w-7xl w-full mx-auto">
                    {{ $slot }}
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
