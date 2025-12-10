<div class="min-h-screen space-y-8 animate-enter" x-data="{ showPdfModal: false, pdfUrl: '' }">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Arsip Digital</h1>
            <p class="text-sm text-slate-500 mt-1">
                Total <span class="font-bold text-slate-900">{{ $reports->total() }}</span> dokumen laporan dalam periode terpilih.
            </p>
        </div>

        {{-- ACTIONS & TOOLBAR --}}
        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center w-full md:w-auto">
            
            {{-- TOMBOL CETAK (Hanya jika ada data) --}}
            @if($reports->total() > 0)
            <a href="{{ route('admin.reports.print-rekap', ['start' => $startDate, 'end' => $endDate]) }}" 
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl shadow-lg shadow-slate-900/10 transition group">
                <x-heroicon-o-printer class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" />
                <span>Cetak Rekap</span>
            </a>
            @endif

            {{-- FILTER BAR (Search & Date) --}}
            <div class="flex items-center bg-white border border-slate-200 rounded-xl shadow-sm p-1 w-full sm:w-auto">
                {{-- Search --}}
                <div class="relative flex-1 sm:w-48">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-heroicon-o-magnifying-glass class="h-4 w-4 text-slate-400" />
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari Petugas..." 
                           class="w-full pl-9 pr-3 py-1.5 bg-transparent border-none text-sm font-medium text-slate-700 placeholder-slate-400 focus:ring-0 outline-none">
                </div>

                <div class="w-px h-5 bg-slate-200 mx-1"></div>

                {{-- Date Range --}}
                <div class="flex items-center gap-1 px-2">
                    <input type="date" wire:model.live="startDate" class="border-none bg-slate-50 hover:bg-slate-100 rounded-md text-xs font-bold text-slate-600 focus:ring-0 cursor-pointer py-1 px-2 transition">
                    <span class="text-slate-300 text-[10px] font-bold">-</span>
                    <input type="date" wire:model.live="endDate" class="border-none bg-slate-50 hover:bg-slate-100 rounded-md text-xs font-bold text-slate-600 focus:ring-0 cursor-pointer py-1 px-2 transition">
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENT GRID --}}
    <div class="relative min-h-[400px]">
        
        {{-- Loading Overlay --}}
        <div wire:loading class="absolute inset-0 z-20 bg-white/80 backdrop-blur-sm flex items-center justify-center rounded-2xl transition-opacity">
            <div class="bg-white p-3 rounded-full shadow-xl border border-slate-100 animate-pulse">
                <x-heroicon-s-arrow-path class="w-6 h-6 text-rose-500 animate-spin" />
            </div>
        </div>

        @if($reports->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
                @foreach($reports as $report)
                {{-- FILE CARD --}}
                <div @click="showPdfModal = true; pdfUrl = '{{ route('report.export', ['id' => $report->id, 'type' => 'pdf']) }}'" 
                     class="group bg-white rounded-xl border border-slate-200 hover:border-rose-400/50 hover:shadow-xl hover:shadow-rose-500/10 transition-all duration-300 cursor-pointer overflow-hidden flex flex-col relative h-[220px]">
                    
                    {{-- Status Dot --}}
                    <div class="absolute top-3 right-3 z-10">
                        @if($report->status == 'approved')
                            <div class="w-2 h-2 bg-emerald-500 rounded-full shadow-sm ring-2 ring-white" title="Approved"></div>
                        @elseif($report->status == 'submitted')
                            <div class="w-2 h-2 bg-amber-500 rounded-full shadow-sm ring-2 ring-white animate-pulse" title="Menunggu Review"></div>
                        @else
                            <div class="w-2 h-2 bg-rose-500 rounded-full shadow-sm ring-2 ring-white" title="Revisi"></div>
                        @endif
                    </div>

                    {{-- Card Body (Icon) --}}
                    <div class="flex-1 bg-slate-50/50 flex items-center justify-center group-hover:bg-rose-50/30 transition-colors duration-300">
                        <div class="w-16 h-20 bg-white rounded-lg shadow-sm border border-slate-200 flex items-center justify-center group-hover:scale-110 group-hover:-rotate-2 transition-transform duration-300">
                            <x-heroicon-s-document-text class="w-8 h-8 text-rose-500" />
                        </div>
                    </div>

                    {{-- Card Footer (Info) --}}
                    <div class="p-4 bg-white border-t border-slate-100 relative z-10">
                        <h4 class="text-sm font-bold text-slate-800 truncate group-hover:text-rose-600 transition-colors">
                            {{ $report->user->name }}
                        </h4>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-[10px] font-mono text-slate-400">{{ $report->report_date->format('d/m/Y') }}</span>
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 truncate max-w-[80px]">
                                {{ $report->location->name }}
                            </span>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $reports->links() }}
            </div>

        @else
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                <div class="bg-white p-4 rounded-full shadow-sm mb-4">
                    <x-heroicon-o-document-magnifying-glass class="w-10 h-10 text-slate-300" />
                </div>
                <h3 class="text-base font-bold text-slate-900">Tidak ada dokumen ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-xs mx-auto">
                    Coba ubah filter tanggal atau kata kunci pencarian Anda.
                </p>
            </div>
        @endif
    </div>

    {{-- PDF PREVIEW MODAL --}}
    <div x-show="showPdfModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         style="display: none;" x-cloak>
        
        {{-- Close Button --}}
        <button @click="showPdfModal = false; pdfUrl = ''" class="absolute top-5 right-5 text-white/80 hover:text-white transition z-50 p-2 rounded-full bg-black/20 hover:bg-black/40">
            <x-heroicon-o-x-mark class="w-6 h-6" />
        </button>

        <div class="bg-white w-full max-w-6xl h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.outside="showPdfModal = false">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-rose-50 text-rose-600 rounded-lg">
                        <x-heroicon-s-document-text class="w-5 h-5" />
                    </div>
                    <span class="font-bold text-slate-800">Pratinjau Dokumen</span>
                </div>
                <div class="flex gap-2">
                    <a :href="pdfUrl" download class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-50 border border-slate-200 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition flex items-center gap-2">
                        <x-heroicon-o-arrow-down-tray class="w-4 h-4" /> Unduh
                    </a>
                </div>
            </div>
            <div class="flex-1 bg-slate-100 relative">
                 <div class="absolute inset-0 flex items-center justify-center text-slate-400 z-0">
                    <svg class="animate-spin h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
                <iframe :src="pdfUrl" class="w-full h-full relative z-10" frameborder="0"></iframe>
            </div>
        </div>
    </div>

</div>