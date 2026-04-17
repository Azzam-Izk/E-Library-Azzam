{{-- Navbar Component --}}
<nav class="bg-white/80 backdrop-blur-xl border-b border-slate-200/60 sticky top-0 z-30 shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
    <div class="px-5 md:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Left: Hamburger + Title --}}
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" 
                    class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 transition-colors mr-2">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <div>
                    <h1 class="text-lg font-bold text-slate-800 truncate tracking-tight">
                        @if(request()->routeIs('dashboard')) Dashboard Overview
                        @elseif(request()->routeIs('books')) Koleksi Buku
                        @elseif(request()->routeIs('loans')) Manajemen Peminjaman
                        @elseif(request()->routeIs('returns')) Pengembalian Buku
                        @elseif(request()->routeIs('users')) Kelola Pengguna
                        @else Dashboard
                        @endif
                    </h1>
                </div>
            </div>
            
            {{-- Right: User + Logout --}}
            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex items-center px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-full font-medium text-xs text-slate-500">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ now()->format('d M Y') }}
                </div>
                
                <div class="w-px h-6 bg-slate-200 hidden sm:block"></div>

                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center font-bold text-sm ring-2 ring-white shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="flex items-center justify-center w-9 h-9 rounded-full text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors tooltip-trigger" title="Keluar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
