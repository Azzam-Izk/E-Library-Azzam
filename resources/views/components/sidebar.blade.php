{{-- Sidebar Component --}}
@php
    $userRole = auth()->user()->role ?? 'user';
    
    $menus = [
        ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'roles' => ['admin', 'user']],
        ['name' => 'Data Buku', 'route' => 'books', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'roles' => ['admin', 'user']],
        ['name' => 'Peminjaman', 'route' => 'loans', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4', 'roles' => ['admin', 'user']],
        ['name' => 'Pengembalian', 'route' => 'returns', 'icon' => 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6', 'roles' => ['admin', 'user']],
        ['name' => 'Kelola User', 'route' => 'users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'roles' => ['admin']],
    ];
@endphp

<aside class="w-72 bg-white min-h-screen flex flex-col border-r border-slate-200/80 shadow-[4px_0_24px_rgba(0,0,0,0.02)] relative z-20">
    {{-- Logo --}}
    <div class="px-6 py-6 border-b border-slate-100 flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3.5 group" @click="sidebarOpen = false">
            <div class="w-[42px] h-[42px] bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-500 transition-colors duration-300 shadow-sm border border-emerald-100 group-hover:border-transparent">
                <svg class="w-6 h-6 text-emerald-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 5.5h15c0.5 0 0.8 0.4 0.6 0.8l-7.5 13.4c-0.3 0.5-1 0.5-1.3 0L3.8 6.3c-0.2-0.4 0.1-0.8 0.7-0.8z" />
                    <circle cx="12" cy="9" r="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v4M8 10c1 3 3 5 4 5s3-2 4-5" />
                </svg>
            </div>
            <div class="min-w-0">
                <h2 class="text-slate-800 text-[15px] font-bold truncate tracking-tight group-hover:text-emerald-600 transition-colors">Perpustakaan</h2>
                <p class="text-slate-500 text-[11px] font-medium tracking-wide uppercase">Sistem Manajemen</p>
            </div>
        </a>
    </div>
    
    {{-- Close button (Mobile) --}}
    <div class="lg:hidden absolute top-4 right-4">
        <button @click="sidebarOpen = false" class="p-2 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    
    {{-- Menu Label --}}
    <div class="px-6 pt-6 pb-2">
        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400">Navigasi Utama</p>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 px-4 overflow-y-auto">
        <ul class="space-y-1.5">
            @foreach($menus as $menu)
                @if(in_array($userRole, $menu['roles']))
                    <li>
                        <a href="{{ route($menu['route']) }}" 
                            @click="sidebarOpen = false"
                            class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 font-medium text-[14px]
                                {{ request()->routeIs($menu['route']) 
                                    ? 'bg-emerald-50 text-emerald-600 shadow-sm border border-emerald-100/50' 
                                    : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-600' }}">
                            <div class="flex-shrink-0 mr-3 {{ request()->routeIs($menu['route']) ? 'text-emerald-500' : 'text-slate-400' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs($menu['route']) ? '2' : '1.5' }}" d="{{ $menu['icon'] }}" />
                                </svg>
                            </div>
                            <span class="truncate">{{ $menu['name'] }}</span>
                            @if(request()->routeIs($menu['route']))
                                <div class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50"></div>
                            @endif
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>
    
    {{-- User Info --}}
    <div class="p-4 border-t border-slate-100 flex-shrink-0 bg-slate-50/50">
        <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm shadow-emerald-500/20 text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0 pr-2">
                    <p class="text-slate-800 text-sm font-bold truncate">
                        {{ auth()->user()->name ?? 'Guest' }}
                    </p>
                    <p class="text-emerald-600 text-xs font-semibold capitalize tracking-wide mt-0.5">
                        {{ auth()->user()->role ?? 'user' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</aside>
