<div>
    <div class="animate-fade-in">
        {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Peminjaman</h2>
            <p class="text-slate-500 mt-1 font-medium text-[14px]">Sistem pencatatan peminjaman dan batas waktu kembali</p>
        </div>
        <button wire:click="openModal" 
            class="inline-flex items-center justify-center gap-2 px-6 py-3 
                   bg-emerald-500 hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.3)] hover:shadow-[0_6px_16px_rgba(16,185,129,0.4)]
                   text-white text-[14px] font-bold rounded-xl 
                   hover:-translate-y-0.5 transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Catat Peminjaman
        </button>
    </div>

    {{-- Flash Messages --}}
    @if (session()->has('message'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-[14px] font-bold text-emerald-700">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </div>
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 rounded-xl text-[14px] font-bold text-rose-700">
            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            </div>
            {{ session('error') }}
        </div>
    @endif

    {{-- Search & Filter --}}
    <div class="elegant-card p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" 
                    placeholder="Telusuri peminjam atau buku..."
                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 placeholder-slate-400 focus-ring-green shadow-sm">
            </div>
            <div class="sm:w-56">
                <select wire:model.live="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] font-medium text-slate-700 focus-ring-green shadow-sm">
                    <option value="">Semua Status Log</option>
                    <option value="dipinjam">Masih Dipinjam</option>
                    <option value="dikembalikan">Telah Dikembalikan</option>
                    <option value="terlambat">Lewat Batas Waktu</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Loans List --}}
    <div class="elegant-card overflow-hidden">
        {{-- Desktop: Table View --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4 tracking-wider">Identitas Peminjam</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4 tracking-wider">Judul Buku</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4 tracking-wider">Masa Pinjaman</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-4 tracking-wider">Status Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-[14px] font-bold text-slate-800">{{ $loan->user->name ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-[14px] font-medium text-slate-600">{{ $loan->book->judul ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1 text-[13px]">
                                    <div class="flex items-center gap-1.5 text-slate-500 font-medium">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $loan->tanggal_pinjam->format('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-1.5 text-slate-500 font-medium ml-1">
                                        <svg class="w-3 h-3 text-slate-400 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                        {{ $loan->tanggal_kembali->format('d M Y') }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($loan->status === 'dipinjam' && $loan->tanggal_kembali < now())
                                    <span class="px-3 py-1.5 text-[11px] font-bold rounded-full uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 text-[11px] font-bold rounded-full uppercase tracking-wider
                                        @if($loan->status === 'dipinjam') bg-amber-50 text-amber-700 border border-amber-200
                                        @elseif($loan->status === 'dikembalikan') bg-emerald-50 text-emerald-700 border border-emerald-200
                                        @endif">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center bg-white text-slate-500 text-[14px] font-bold">Log peminjaman masih kosong.</td>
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

    {{-- Modal Form Peminjaman --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
            
            {{-- Modal Panel --}}
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]">
                <form wire:submit="save" class="flex flex-col flex-1 overflow-hidden">
                    {{-- Header --}}
                    <div class="flex-none px-6 py-5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex items-center justify-between">
                        <h3 class="text-lg font-extrabold text-slate-800">Catat Peminjaman Baru</h3>
                        <button type="button" wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-xl transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    {{-- Body --}}
                    <div class="flex-1 px-6 py-6 overflow-y-auto">
                        <div class="space-y-5">
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">Pilih Anggota Perpustakaan <span class="text-rose-500">*</span></label>
                                <select wire:model="userId" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 focus-ring-green">
                                    <option value="">-- Silakan Pilih Anggota --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('userId') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">Buku yang Dipinjam <span class="text-rose-500">*</span></label>
                                <select wire:model="bookId" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 focus-ring-green">
                                    <option value="">-- Pilih Buku yang Tersedia --</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}">{{ $book->judul }} [Sisa Stok: {{ $book->stok }}]</option>
                                    @endforeach
                                </select>
                                @error('bookId') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 w-full">
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">Tanggal Pinjam <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="tanggalPinjam" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 focus-ring-green">
                                    @error('tanggalPinjam') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">Wajib Kembali <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="tanggalKembali" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 focus-ring-green">
                                    @error('tanggalKembali') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="flex-none flex items-center justify-end gap-3 px-6 py-5 border-t border-slate-100 bg-slate-50/50 rounded-b-2xl">
                        <button type="button" wire:click="closeModal" 
                            class="px-5 py-2.5 text-[14px] font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 shadow-sm transition-colors">
                            Batalkan
                        </button>
                        <button type="submit" 
                            class="px-5 py-2.5 text-[14px] font-bold text-white bg-emerald-500 rounded-xl hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.2)] transition-all">
                            Ajukan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
