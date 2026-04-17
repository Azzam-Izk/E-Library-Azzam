<div>
    <div class="animate-fade-in">
        {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Verifikasi Pengembalian</h2>
        <p class="text-slate-500 mt-1 font-medium text-[14px]">Update status peminjaman menjadi dikembalikan</p>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-[14px] font-bold text-emerald-700">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </div>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="elegant-card p-4 mb-8">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search" 
                placeholder="Pindai atau cari member/judul buku..."
                class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 placeholder-slate-400 focus-ring-green shadow-sm text-center md:text-left">
        </div>
    </div>

    {{-- Info Banner Pending --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-start gap-4 mb-6 shadow-sm">
        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div>
            <h4 class="text-[14px] font-bold text-amber-800">Menunggu Verifikasi</h4>
            <p class="text-[13px] font-medium text-amber-700 mt-1">Daftar di bawah memuat semua buku yang fisiknya sedang diluar perpus dan perlu ditagih atau divalidasi status pengembaliannya.</p>
        </div>
    </div>

    {{-- Loans to Return --}}
    <div class="elegant-card overflow-hidden">
        {{-- Desktop: Table View --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4">Peminjam</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4">Buku Dipinjam</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4">Jangka Waktu</th>
                        <th class="px-6 py-4 text-right text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4">Tindakan Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-slate-50/80 transition-colors {{ $loan->tanggal_kembali < now() ? 'bg-rose-50/30' : '' }}">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center font-bold text-[12px] text-slate-600">
                                        {{ strtoupper(substr($loan->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <p class="text-[14px] font-bold text-slate-800">{{ $loan->user->name ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-[14px] font-medium text-slate-700">{{ $loan->book->judul ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col gap-1 text-[13px]">
                                    <p class="text-slate-500 font-medium whitespace-nowrap">
                                        <span class="text-slate-400 mr-1 text-[11px]">DARI:</span> {{ $loan->tanggal_pinjam->format('d M Y') }}
                                    </p>
                                    <p class="{{ $loan->tanggal_kembali < now() ? 'text-rose-600 font-bold' : 'text-slate-700 font-medium' }} whitespace-nowrap">
                                        <span class="text-slate-400 mr-1 text-[11px]">MAX:</span> {{ $loan->tanggal_kembali->format('d M Y') }}
                                    </p>
                                    @if($loan->tanggal_kembali < now())
                                        <p class="text-[11px] font-bold text-rose-500 uppercase tracking-widest">Waktu Habis</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <button wire:click="confirmReturn({{ $loan->id }})" 
                                    class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white border border-emerald-200 hover:border-emerald-500 text-[13px] font-bold rounded-xl shadow-sm transition-all group w-[160px]">
                                    <svg class="w-4 h-4 text-emerald-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Catat Selesai
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center bg-white text-slate-500 text-[14px] font-bold">Semua data peminjaman saat ini kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
            {{ $loans->links() }}
        </div>
    </div>
    </div>

    {{-- Modal Konfirmasi --}}
    @if($showModal && $selectedLoan)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 py-10 pt-20 pb-20">
                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
                
                <div class="relative bg-white rounded-2xl shadow-[0_20px_40px_rgba(0,0,0,0.1)] border border-slate-100 max-w-sm w-full p-8 text-center z-10 box-border mt-10 mb-10">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-5 border border-emerald-100 relative">
                        <div class="absolute inset-0 bg-emerald-100/50 rounded-full animate-ping opacity-75"></div>
                        <svg class="w-10 h-10 text-emerald-500 relative z-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-extrabold text-slate-800 mb-2">Konfirmasi Fisik Buku</h3>
                    <p class="text-slate-500 text-[14px] font-medium mb-6">Pastikan fisik buku sudah diterima dan dalam keadaan baik.</p>
                    
                    <div class="bg-slate-50 rounded-xl p-4 mb-8 text-left border border-slate-100 shadow-inner">
                        <p class="text-[13px] text-slate-500 mb-2 font-medium">Buku: <span class="text-slate-800 font-bold block mt-0.5 text-[14px]">{{ $selectedLoan->book->judul ?? '-' }}</span></p>
                        <p class="text-[13px] text-slate-500 mb-2 font-medium">Peminjam: <span class="text-slate-800 font-bold block mt-0.5 text-[14px]">{{ $selectedLoan->user->name ?? '-' }}</span></p>
                        <p class="text-[13px] text-slate-500 font-medium">Tanggal Diambil: <span class="text-slate-800 font-bold block mt-0.5 text-[14px]">{{ $selectedLoan->tanggal_pinjam->format('d M Y') }}</span></p>
                    </div>
                    
                    <div class="flex flex-col gap-3 w-full">
                        <button wire:click="processReturn" 
                            class="w-full px-5 py-3 text-[14px] font-bold text-white bg-emerald-500 rounded-xl hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.2)] hover:-translate-y-0.5 transition-all">
                            Validasi Pengembalian Sekarang
                        </button>
                        <button wire:click="closeModal" 
                            class="w-full px-5 py-3 text-[14px] font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 shadow-sm transition-colors">
                            Kembali (Belum Ada Fisik)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
