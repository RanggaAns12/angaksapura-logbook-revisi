<div class="min-h-screen space-y-6" x-data="{ showToast: true }">

    {{-- CUSTOM CSS --}}
    <style>
        .stagger-enter { opacity: 0; transform: translateY(10px); animation: fadeInUp 0.4s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-cyan-600 w-2 h-8 rounded-full"></span>
                Lokasi & Area
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Kelola titik lokasi pemantauan dan kode area operasional.</p>
        </div>
        
        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto glass-panel p-2 rounded-2xl shadow-sm">
            <div class="relative w-full sm:w-64 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-heroicon-o-magnifying-glass class="h-5 w-5 text-slate-400 group-focus-within:text-cyan-600 transition-colors" />
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" 
                       class="w-full pl-10 pr-4 py-2.5 bg-transparent border border-transparent rounded-xl text-sm focus:bg-white focus:border-slate-200 focus:ring-2 focus:ring-cyan-500 transition-all placeholder-slate-400 font-medium"
                       placeholder="Cari Lokasi...">
            </div>

            <button wire:click="create" class="w-full sm:w-auto bg-slate-900 hover:bg-cyan-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 hover:shadow-cyan-600/30 transition-all flex items-center justify-center gap-2">
                <x-heroicon-s-plus class="w-5 h-5" />
                <span>Tambah Lokasi</span>
            </button>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border-l-4 border-green-500">
            <x-heroicon-s-check-circle class="w-5 h-5 text-green-400" />
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed bottom-5 right-5 z-50 bg-white text-rose-600 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border border-rose-100">
            <x-heroicon-s-x-circle class="w-5 h-5" />
            <span class="font-bold text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- TABLE CONTENT --}}
    <div class="relative">
        
        {{-- Desktop View --}}
        <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Nama Lokasi</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Kode Area</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Aktivitas Laporan</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $index => $loc)
                    <tr class="hover:bg-cyan-50/30 transition-colors duration-200 group stagger-enter" style="animation-delay: {{ $index * 50 }}ms">
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-100 to-blue-100 text-cyan-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                    <x-heroicon-o-map-pin class="w-5 h-5" />
                                </div>
                                <span class="font-bold text-slate-900 text-base">{{ $loc->name }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg border border-slate-200 shadow-sm">
                                {{ $loc->area_code }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <x-heroicon-o-document-text class="w-4 h-4 text-slate-400" />
                                <span class="text-xs font-semibold text-slate-700">{{ $loc->daily_reports_count }} Laporan Masuk</span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="edit({{ $loc->id }})" class="p-2 text-slate-400 hover:text-cyan-600 hover:bg-cyan-50 rounded-lg transition-all" title="Edit">
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                </button>
                                <button wire:click="confirmDelete({{ $loc->id }})" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Hapus">
                                    <x-heroicon-o-trash class="w-5 h-5" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center">
                                <div class="bg-slate-50 p-4 rounded-full mb-3">
                                    <x-heroicon-o-map class="w-10 h-10 text-slate-300" />
                                </div>
                                <p>Belum ada data lokasi.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden grid grid-cols-1 gap-4">
            @forelse($locations as $index => $loc)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 stagger-enter relative overflow-hidden" 
                 style="animation-delay: {{ $index * 100 }}ms">
                
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-cyan-500 to-blue-500"></div>

                <div class="flex justify-between items-start pl-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-600 flex items-center justify-center">
                            <x-heroicon-s-map-pin class="w-5 h-5" />
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900">{{ $loc->name }}</h4>
                            <span class="font-mono text-[10px] bg-slate-100 px-1.5 py-0.5 rounded text-slate-500 border border-slate-200">{{ $loc->area_code }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block text-xl font-extrabold text-slate-800">{{ $loc->daily_reports_count }}</span>
                        <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wide">Laporan</span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 pl-3">
                    <button wire:click="edit({{ $loc->id }})" class="text-xs font-bold text-cyan-600 bg-cyan-50 px-4 py-2 rounded-lg border border-cyan-100">Edit</button>
                    <button wire:click="confirmDelete({{ $loc->id }})" class="text-xs font-bold text-rose-600 bg-rose-50 px-4 py-2 rounded-lg border border-rose-100">Hapus</button>
                </div>
            </div>
            @empty
            <div class="text-center py-10 text-slate-400">Tidak ada data.</div>
            @endforelse
        </div>

        @if($locations->hasPages())
            <div class="mt-6">{{ $locations->links() }}</div>
        @endif
    </div>

    {{-- MODAL CREATE / EDIT --}}
    @if($isModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity"
         x-data x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all scale-100"
             @click.away="$wire.closeModal()">
            
            <div class="bg-white/80 backdrop-blur px-6 py-5 border-b border-slate-100 flex justify-between items-center sticky top-0 z-20">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $locId ? 'Edit Lokasi' : 'Tambah Lokasi Baru' }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Isi detail area operasional di bawah ini.</p>
                </div>
                <button wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                    <x-heroicon-o-x-mark class="w-6 h-6" />
                </button>
            </div>

            <div class="p-6 bg-white space-y-6">
                
                {{-- Nama Lokasi --}}
                <div class="group">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Nama Lokasi / Gedung</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <x-heroicon-o-map-pin class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-cyan-600" />
                        </div>
                        <input wire:model="name" type="text" placeholder="Contoh: Terminal 3 Gate 5" 
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all outline-none placeholder:text-slate-400">
                    </div>
                    @error('name') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                {{-- Kode Area --}}
                <div class="group">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Kode Area</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <x-heroicon-o-qr-code class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-cyan-600" />
                        </div>
                        <input wire:model="area_code" type="text" placeholder="T3-G5" 
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold font-mono text-slate-900 focus:bg-white focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all outline-none uppercase placeholder:normal-case placeholder:text-slate-400">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1.5 ml-1">Gunakan kode unik untuk identifikasi area.</p>
                    @error('area_code') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end gap-3">
                <button wire:click="closeModal" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-white hover:border-slate-400 transition-all shadow-sm">
                    Batal
                </button>
                <button wire:click="store" wire:loading.attr="disabled" class="bg-cyan-600 hover:bg-cyan-700 text-white px-8 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-cyan-600/20 transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="store">Simpan Data</span>
                    <span wire:loading wire:target="store" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL DELETE CONFIRM --}}
    @if($isDeleteModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-data x-transition>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center transform scale-100 transition-transform duration-300">
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-rose-100 animate-bounce">
                <x-heroicon-o-exclamation-triangle class="w-8 h-8" />
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Hapus Lokasi?</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">
                Data akan dihapus permanen. Pastikan tidak ada laporan penting yang terkait.
            </p>
            
            <div class="grid grid-cols-2 gap-3">
                <button wire:click="closeModal" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">
                    Batalkan
                </button>
                <button wire:click="delete" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 text-white font-bold text-sm hover:bg-rose-700 shadow-lg shadow-rose-600/20 transition-all">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
    @endif

</div>