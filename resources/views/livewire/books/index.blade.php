<div>
    <div class="animate-fade-in">
        {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Koleksi Buku</h1>
            <p class="mt-1 text-[14px] font-medium text-slate-500">Kelola master data buku perpustakaan</p>
        </div>

        <button 
            wire:click="openModal" 
            type="button"
            class="inline-flex items-center justify-center gap-2 px-6 py-3
                   bg-emerald-500 hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.3)] hover:shadow-[0_6px_16px_rgba(16,185,129,0.4)]
                   text-white text-[14px] font-bold rounded-xl 
                   hover:-translate-y-0.5 transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Buku Baru</span>
        </button>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <span class="text-[14px] font-bold text-emerald-700">{{ session('message') }}</span>
        </div>
    @endif

    {{-- Statistics Cards Minimalist --}}
    <div class="mb-8 grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card: Total --}}
        <div class="elegant-card p-5">
            <div class="flex flex-col">
                <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Koleksi</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center border border-blue-100">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-black text-slate-800">{{ $books->total() }}</p>
                </div>
            </div>
        </div>

        {{-- Card: Tersedia --}}
        <div class="elegant-card p-5">
            <div class="flex flex-col">
                <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest mb-1">Stok Tersedia</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center border border-emerald-100">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-black text-slate-800">{{ $books->where('stok', '>', 0)->count() }}</p>
                </div>
            </div>
        </div>

        {{-- Card: Habis --}}
        <div class="elegant-card p-5">
            <div class="flex flex-col">
                <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest mb-1">Stok Kosong</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center border border-rose-100">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-black text-slate-800">{{ $books->where('stok', 0)->count() }}</p>
                </div>
            </div>
        </div>

        {{-- Card: Kategori --}}
        <div class="elegant-card p-5">
            <div class="flex flex-col">
                <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kategori Buku</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-violet-50 flex items-center justify-center border border-violet-100">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-black text-slate-800">{{ $kategoris->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="elegant-card p-4 mb-6 relative z-10">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Pencarian judul atau penulis..."
                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] text-slate-800 placeholder-slate-400 focus-ring-green">
            </div>

            <div class="w-full md:w-64">
                <select 
                    wire:model.live="kategori"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-[14px] font-medium text-slate-700 focus-ring-green">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Grid Layout for Books --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5 sm:gap-6">
        @forelse($books as $book)
            <div class="elegant-card flex flex-col overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                {{-- Cover Image Container (Fixed Aspect Ratio) --}}
                <div class="relative w-full pb-[140%] bg-slate-100 overflow-hidden border-b border-slate-100">
                    @if($book->gambar)
                        <img src="{{ Storage::url($book->gambar) }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out" alt="Cover {{ $book->judul }}">
                    @else
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 bg-slate-50 group-hover:bg-slate-100 transition-colors duration-300">
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span class="text-[10px] font-bold uppercase tracking-widest opacity-60">{{ substr($book->judul, 0, 3) }}</span>
                        </div>
                    @endif
                    
                    {{-- Status Badge Overlay --}}
                    <div class="absolute top-3 right-3 flex flex-col gap-2 z-10">
                        <span class="px-2 py-1 bg-white/95 backdrop-blur-md rounded text-[10px] font-bold uppercase tracking-widest border border-white/50 shadow-sm
                            {{ $book->stok > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            @if($book->stok > 0)
                                Stok: {{ $book->stok }}
                            @else
                                Habis
                            @endif
                        </span>
                    </div>
                </div>
                
                {{-- Book Info --}}
                <div class="p-4 sm:p-5 flex-1 flex flex-col bg-white">
                    @if($book->kategori)
                        <p class="text-[10px] font-extrabold text-emerald-500 uppercase tracking-widest mb-1.5">{{ $book->kategori }}</p>
                    @else
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5">Tanpa Kategori</p>
                    @endif
                    
                    <h3 class="text-[15px] font-bold text-slate-800 leading-snug line-clamp-2 mb-1" title="{{ $book->judul }}">{{ $book->judul }}</h3>
                    <p class="text-[12px] text-slate-500 font-medium mb-4 line-clamp-1 truncate" title="{{ $book->penulis }}">Oleh: {{ $book->penulis }}</p>
                    
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <button wire:click="editBook({{ $book->id }})" class="flex-1 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 text-slate-600 hover:bg-emerald-500 hover:text-white rounded-lg transition-colors text-[12px] font-bold border border-slate-200 hover:border-emerald-500">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                            Edit Data
                        </button>
                        <button wire:click="confirmDelete({{ $book->id }})" class="flex-none p-2.5 bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white rounded-lg transition-colors border border-slate-200 hover:border-rose-500" title="Hapus Buku">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full elegant-card p-12 flex flex-col items-center justify-center text-center py-20">
                <div class="w-20 h-20 bg-slate-50 flex items-center justify-center rounded-[1.5rem] mb-5 border border-slate-100 shadow-inner">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-slate-800 mb-2">Koleksi Masih Kosong</h3>
                <p class="text-[14px] font-medium text-slate-500 max-w-sm">Belum ada buku yang ditambahkan ke sistem. Silakan klik tombol "Tambah Buku Baru" di atas.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($books->hasPages())
        <div class="mt-8 elegant-card p-1">
            {{ $books->links() }}
        </div>
    @endif
    </div>

    {{-- Modal Form Tambah/Edit --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
                
                <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-[0_20px_40px_rgba(0,0,0,0.1)] border border-slate-100">
                    <form wire:submit="save">
                        {{-- Header --}}
                        <div class="flex items-center justify-between px-7 py-5 border-b border-slate-100 bg-slate-50 rounded-t-2xl">
                            <h3 class="text-lg font-extrabold text-slate-800">
                                {{ $isEdit ? 'Ubah Data Buku' : 'Tambah Buku Baru' }}
                            </h3>
                            <button type="button" wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-xl transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Body --}}
                        <div class="px-7 py-6 space-y-5 max-h-[65vh] overflow-y-auto w-full box-border">
                            {{-- Cover Image --}}
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">
                                    Cover Buku
                                </label>
                                <div class="flex items-center gap-4">
                                    @if ($gambar)
                                        <img src="{{ $gambar->temporaryUrl() }}" class="w-16 h-20 object-cover rounded-lg border border-slate-200 shadow-sm flex-shrink-0">
                                    @elseif ($isEdit && $gambarLama)
                                        <img src="{{ Storage::url($gambarLama) }}" class="w-16 h-20 object-cover rounded-lg border border-slate-200 shadow-sm flex-shrink-0">
                                    @else
                                        <div class="w-16 h-20 bg-slate-50 flex items-center justify-center rounded-lg border border-slate-200 shadow-sm flex-shrink-0">
                                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <input type="file" wire:model="gambar" accept="image/*"
                                            class="block w-full text-[13px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[12px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-colors">
                                        <p class="text-[11px] text-slate-400 mt-1.5 font-medium">PNG, JPG atau GIF (Maks. 2MB)</p>
                                        @error('gambar') <p class="mt-1 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Judul --}}
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">
                                    Judul Buku <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" wire:model="judul" 
                                    class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                    placeholder="Masukkan judul buku">
                                @error('judul') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            {{-- Penulis --}}
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">
                                    Penulis <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" wire:model="penulis" 
                                    class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                    placeholder="Nama penulis utama">
                                @error('penulis') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            {{-- Penerbit & Tahun --}}
                            <div class="grid grid-cols-2 gap-5 w-full">
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">Penerbit</label>
                                    <input type="text" wire:model="penerbit" 
                                        class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                        placeholder="Nama penerbit">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">Tahun Terbit</label>
                                    <input type="number" wire:model="tahun_terbit" 
                                        class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                        placeholder="Misa: 2024">
                                </div>
                            </div>

                            {{-- ISBN & Stok --}}
                            <div class="grid grid-cols-2 gap-5 w-full">
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">No. ISBN</label>
                                    <input type="text" wire:model="isbn" 
                                        class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                        placeholder="Kode ISBN">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-bold text-slate-700 mb-2">
                                        Jumlah Stok <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="number" wire:model="stok" min="0"
                                        class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green">
                                    @error('stok') <p class="mt-1.5 text-[12px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Kategori --}}
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">Kategori Buku</label>
                                <input type="text" wire:model="kategoriInput" 
                                    class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green"
                                    placeholder="Komputer, Fiksi, Sains, Sejarah, Dll">
                            </div>

                            {{-- Deskripsi --}}
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-2">Deskripsi / Sinopsis</label>
                                <textarea wire:model="deskripsi" rows="3"
                                    class="block w-full px-4 py-2.5 text-[14px] bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400 text-slate-800 focus-ring-green resize-none"
                                    placeholder="Tuliskan deksripsi..."></textarea>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-end gap-3 px-7 py-5 border-t border-slate-100 bg-slate-50 rounded-b-2xl">
                            <button type="button" wire:click="closeModal"
                                class="px-5 py-2.5 text-[14px] font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 shadow-sm transition-colors">
                                Batalkan
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-[14px] font-bold text-white bg-emerald-500 rounded-xl hover:bg-emerald-600 shadow-[0_4px_12px_rgba(16,185,129,0.2)] transition-all">
                                {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Ke Database' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" wire:click="$set('showDeleteModal', false)"></div>
                
                <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-[0_20px_40px_rgba(0,0,0,0.1)] border border-slate-100 p-8 text-center pt-10">
                    <div class="mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-5 border border-rose-100 relative">
                        <div class="absolute inset-0 bg-rose-100/50 rounded-full animate-ping opacity-75"></div>
                        <svg class="w-10 h-10 text-rose-500 relative z-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-800 mb-2">Hapus Buku?</h3>
                    <p class="text-[14px] font-medium text-slate-500 mb-8">
                        Buku yang dihapus tidak akan dapat dikembalikan. Data peminjaman yang terkait mungkin akan ikut terdampak.
                    </p>

                    <div class="flex flex-col gap-3">
                        <button type="button" wire:click="deleteBook"
                            class="w-full px-5 py-3 text-[14px] font-bold text-white bg-rose-500 rounded-xl hover:bg-rose-600 shadow-[0_4px_12px_rgba(244,63,94,0.2)] transition-all">
                            Ya, Hapus Buku
                        </button>
                        <button type="button" wire:click="$set('showDeleteModal', false)"
                            class="w-full px-5 py-3 text-[14px] font-bold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                            Kembali Saja
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
