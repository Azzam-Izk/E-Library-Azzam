<div class="animate-fade-in pb-12 w-full">
    {{-- Top Section --}}
    <div class="flex flex-col xl:flex-row justify-between items-start gap-12 xl:gap-20 mb-14 pt-6">
        {{-- Headline --}}
        <div class="flex-1 w-full relative z-10">
            <p class="text-emerald-700 font-extrabold tracking-[0.15em] text-[12px] mb-6 uppercase flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Digital Library
            </p>
            <h1 class="text-[3.5rem] md:text-[5rem] lg:text-[5.5rem] leading-[1.05] font-medium text-slate-900 tracking-[-0.03em]">
                Jelajahi kebebasan <br>
                <span class="relative inline-block text-slate-900">
                    membaca buku
                    <svg class="absolute w-full h-[18px] md:h-[24px] -bottom-2 md:-bottom-3 left-0 text-emerald-600/80" preserveAspectRatio="none" viewBox="0 0 100 20" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"><path d="M2,15 Q30,2 98,12"/></svg>
                </span>
            </h1>
        </div>
        
        {{-- Right Side Description --}}
        <div class="xl:w-[420px] flex-shrink-0 pt-2 xl:pt-14 relative z-10">
            <p class="text-slate-600 text-[16px] md:text-[18px] leading-[1.6] mb-8 font-medium">
                Dapatkan akses tak terbatas ke koleksi buku, fitur pengingat otomatis, dan manajemen pinjaman dari satu layar interaktif Anda.
            </p>
            <a href="{{ route('books') }}" class="group inline-flex items-center bg-[#1D1D1F] rounded-full p-2.5 pl-7 pr-2.5 transition-all duration-300 hover:scale-105 hover:shadow-[0_12px_24px_rgba(0,0,0,0.15)]">
                <span class="text-white font-medium text-[15px] tracking-wide mr-8">Cari Buku Sekarang</span>
                <div class="w-11 h-11 bg-white rounded-full flex items-center justify-center group-hover:bg-emerald-100 transition-colors shadow-sm relative overflow-hidden">
                    <svg class="w-5 h-5 text-slate-900 relative z-10 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </div>
    
    {{-- Bento Grid Cards Container --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 h-auto lg:h-[580px]">
        
        {{-- Card 1: Koleksi Buku --}}
        <a href="{{ route('books') }}" class="md:col-span-4 lg:col-span-3 h-[400px] lg:h-full relative rounded-[32px] overflow-hidden group cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500 will-change-transform">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 group-hover:scale-110 ease-out" style="background-image: url('{{ asset('images/dashboard/card1_bg.png') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/5 to-transparent opacity-60"></div>
            
            <div class="absolute inset-0 flex items-center justify-center p-8">
                <h2 class="text-white text-[2.5rem] lg:text-[3.5rem] leading-none font-medium tracking-tight drop-shadow-md" style="writing-mode: vertical-rl; transform: rotate(180deg);">Koleksi Buku</h2>
            </div>
        </a>

        {{-- Card 2: Riwayat Aktifitas --}}
        <a href="{{ route('loans') }}" class="md:col-span-4 lg:col-span-3 h-[400px] lg:h-full relative rounded-[32px] overflow-hidden group cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500 will-change-transform">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 group-hover:scale-110 ease-out" style="background-image: url('{{ asset('images/dashboard/card2_bg.png') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/5 to-transparent opacity-60"></div>
            
            <div class="absolute inset-0 flex items-center justify-center p-8">
                <h2 class="text-white text-[2.5rem] lg:text-[3.5rem] leading-none font-medium tracking-tight drop-shadow-md" style="writing-mode: vertical-rl; transform: rotate(180deg);">Riwayat Pinjam</h2>
            </div>
        </a>

        {{-- Card 3: Aktivitas Besar (Freelance) --}}
        <div class="md:col-span-12 lg:col-span-6 h-[500px] lg:h-full relative rounded-[32px] overflow-hidden group shadow-lg flex flex-col justify-between">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 group-hover:scale-105 ease-out" style="background-image: url('{{ asset('images/dashboard/card3_bg.png') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-black/70 via-black/30 to-black/5"></div>
            
            <div class="relative z-10 flex flex-col h-full p-8 lg:p-12">
                <div class="mb-auto">
                    <h2 class="text-white text-[2.5rem] lg:text-[3.5rem] font-medium tracking-tight mb-4 drop-shadow-md">Aktivitas Anda</h2>
                    <p class="text-white/80 text-[16px] lg:text-[18px] lg:max-w-[85%] leading-[1.6] font-medium text-shadow-sm">
                        Bagi Anda yang menginginkan kontrol penuh pada bacaan — kelola kuota pinjaman, perpanjangan buku, dan aktivitas literasi dalam satu manajemen terpusat.
                    </p>
                </div>
                
                <div class="flex items-end justify-between mt-12 w-full gap-4">
                    {{-- Status Kuota Card (Glassmorphism) --}}
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-[28px] p-6 w-full lg:w-[300px] shadow-2xl relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/5 to-transparent"></div>
                        <div class="relative z-10">
                            <p class="text-white/60 text-[11px] font-extrabold tracking-widest uppercase mt-1 mb-2">Kuota Tersisa</p>
                            <div class="flex items-baseline gap-2 mb-4">
                                <span class="text-white text-[3rem] lg:text-[3.25rem] font-medium leading-none tracking-tight">{{ max(0, 5 - $bukuDipinjam) }}</span>
                                <span class="text-white/60 text-[14px] font-medium">Buku</span>
                            </div>
                            
                            <div class="w-full bg-black/40 rounded-full h-1.5 overflow-hidden border border-white/10">
                                <div class="bg-emerald-400 h-full rounded-full shadow-[0_0_12px_rgba(52,211,153,0.8)] transition-all duration-1000 ease-out" style="width: {{ min(($bukuDipinjam/5)*100, 100) }}%;"></div>
                            </div>
                            <div class="flex justify-between mt-2 text-[10px] font-bold text-white/40 uppercase tracking-widest">
                                <span>{{ $bukuDipinjam }} Dipinjam</span>
                                <span>Limit: 5</span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Nav Button Dark --}}
                    <a href="{{ route('loans') }}" class="w-16 h-16 flex-shrink-0 bg-[#1D1D1F] border border-white/10 rounded-full flex items-center justify-center hover:bg-emerald-600 focus:bg-emerald-600 transition-colors group/btn hover:scale-110 duration-300 shadow-2xl z-20">
                        <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover/btn:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Latest Books Section --}}
    <div class="mt-14">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-bold text-slate-800 tracking-tight">Koleksi Buku Terbaru</h3>
                <p class="text-slate-500 text-sm font-medium mt-1">Daftar buku yang baru saja ditambahkan ke sistem</p>
            </div>
            <a href="{{ route('books') }}" class="group flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 rounded-full transition-all duration-300 font-bold text-xs uppercase tracking-widest border border-transparent hover:border-emerald-100">
                Lihat Semua
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($latestBooks as $book)
                <div class="elegant-card flex flex-col overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 bg-white border border-slate-100">
                    {{-- Cover Image --}}
                    <div class="relative w-full pb-[140%] bg-slate-50 overflow-hidden">
                        @if($book->gambar)
                            <img src="{{ Storage::url($book->gambar) }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $book->judul }}">
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-300 bg-slate-50">
                                <svg class="w-12 h-12 mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <span class="text-[10px] font-black uppercase tracking-[0.2em] opacity-30">{{ substr($book->judul, 0, 3) }}</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                    
                    {{-- Book Info --}}
                    <div class="p-4 flex flex-col flex-1">
                        <p class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-widest mb-1.5 truncate">{{ $book->kategori }}</p>
                        <h4 class="text-[14px] font-bold text-slate-800 leading-tight line-clamp-2 mb-1 group-hover:text-emerald-700 transition-colors">{{ $book->judul }}</h4>
                        <p class="text-[12px] text-slate-500 font-medium truncate mt-auto">{{ $book->penulis }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
