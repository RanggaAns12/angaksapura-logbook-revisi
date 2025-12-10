<div class="min-h-screen space-y-6 animate-enter" x-data="{ showImageModal: false, activeImageUrl: '' }">

    {{-- HEADER PAGE --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.reports') }}" wire:navigate class="text-slate-400 hover:text-blue-600 transition flex items-center gap-1 text-sm font-bold">
                    <x-heroicon-s-arrow-left class="w-4 h-4" /> Kembali
                </a>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="bg-blue-600 w-2 h-8 rounded-full"></span>
                Detail Laporan #{{ $report->id }}
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">
                Dikirim pada {{ \Carbon\Carbon::parse($report->created_at)->format('d F Y, H:i') }}
            </p>
        </div>

        {{-- ACTIONS BUTTONS --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('report.export', ['id' => $report->id, 'type' => 'pdf']) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50 hover:text-blue-600 transition shadow-sm flex items-center gap-2">
                <x-heroicon-o-printer class="w-4 h-4" /> Export PDF
            </a>

            @if($report->status === 'submitted')
                <button wire:click="reject" wire:loading.attr="disabled" class="px-5 py-2.5 rounded-xl bg-white border border-rose-200 text-rose-600 font-bold text-sm hover:bg-rose-50 hover:border-rose-300 transition shadow-sm flex items-center gap-2">
                    <x-heroicon-o-x-mark class="w-4 h-4" /> Tolak
                </button>
                <button wire:click="approve" wire:loading.attr="disabled" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-600/20 transition flex items-center gap-2">
                    <x-heroicon-s-check-badge class="w-5 h-5" /> Setujui Laporan
                </button>
            @endif
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if (session()->has('success'))
        <div class="bg-emerald-50 text-emerald-700 px-6 py-4 rounded-xl shadow-sm border border-emerald-100 flex items-center gap-3">
            <x-heroicon-s-check-circle class="w-6 h-6" />
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- CONTENT GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- KOLOM KIRI: INFO UTAMA --}}
        <div class="space-y-6">
            {{-- Card Status --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Status Validasi</h3>
                <div class="flex items-center justify-between">
                    @if($report->status == 'submitted') 
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-amber-500 rounded-full animate-pulse"></div>
                            <span class="text-lg font-bold text-amber-700">Menunggu Review</span>
                        </div>
                    @elseif($report->status == 'approved') 
                        <div class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-6 h-6 text-emerald-500" />
                            <span class="text-lg font-bold text-emerald-700">Disetujui</span>
                        </div>
                        @if($report->approver)
                            <p class="text-xs text-slate-400 mt-1 ml-9">Oleh: {{ $report->approver->name }}</p>
                        @endif
                    @else 
                        <div class="flex items-center gap-3">
                            <x-heroicon-s-exclamation-circle class="w-6 h-6 text-rose-500" />
                            <span class="text-lg font-bold text-rose-700">Perlu Revisi</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card Petugas --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Petugas Pelapor</h3>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xl shadow-md">
                        {{ substr($report->user->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 text-lg">{{ $report->user->name }}</p>
                        <p class="text-sm text-slate-500 font-mono bg-slate-100 px-2 py-0.5 rounded w-fit mt-1">{{ $report->user->nip }}</p>
                    </div>
                </div>
            </div>

            {{-- Card Lokasi & Shift --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Lokasi Bertugas</h3>
                    <div class="flex items-center gap-2 text-slate-800 font-bold">
                        <x-heroicon-s-map-pin class="w-5 h-5 text-indigo-500" />
                        {{ $report->location->name }}
                    </div>
                    <p class="text-xs text-slate-500 ml-7">{{ $report->location->area_code }}</p>
                </div>
                <hr class="border-slate-100">
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Jadwal Shift</h3>
                    <div class="flex items-center gap-2 text-slate-800 font-bold">
                        <x-heroicon-s-clock class="w-5 h-5 text-indigo-500" />
                        {{ $report->shift->name }}
                    </div>
                    {{-- FIX: Menggunakan Carbon::parse untuk keamanan --}}
                    <p class="text-xs text-slate-500 ml-7">
                        {{ \Carbon\Carbon::parse($report->shift->start_time)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($report->shift->end_time)->format('H:i') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DETAIL AKTIVITAS --}}
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
                    <x-heroicon-o-list-bullet class="w-5 h-5 text-blue-600" />
                    <h3 class="font-bold text-slate-800">Log Aktivitas & Dokumentasi</h3>
                </div>
                
                <div class="divide-y divide-slate-100">
                    @foreach($report->activities as $activity)
                    <div class="p-6 hover:bg-slate-50 transition duration-150">
                        <div class="flex flex-col sm:flex-row gap-6">
                            {{-- Waktu --}}
                            <div class="flex-none sm:w-24">
                                <div class="bg-slate-100 text-slate-600 rounded-lg px-3 py-2 text-center border border-slate-200">
                                    {{-- FIX: Menggunakan Carbon::parse --}}
                                    <span class="block text-lg font-bold font-mono">{{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}</span>
                                    <span class="text-[10px] uppercase font-bold text-slate-400">WIB</span>
                                </div>
                            </div>

                            {{-- Konten --}}
                            <div class="flex-1 space-y-3">
                                <div class="flex justify-between items-start">
                                    <p class="text-slate-800 font-medium leading-relaxed">{{ $activity->activity }}</p>
                                    
                                    {{-- Badge Kondisi --}}
                                    <div class="flex-none ml-4">
                                        @if($activity->condition_status == 'Normal') 
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Normal
                                            </span>
                                        @elseif($activity->condition_status == 'Rusak') 
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-100">
                                                <div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div> Rusak
                                            </span>
                                        @else 
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div> Warning
                                            </span> 
                                        @endif
                                    </div>
                                </div>

                                {{-- Attachments --}}
                                @if($activity->attachments->count() > 0)
                                    <div class="flex gap-3 pt-2">
                                        @foreach($activity->attachments as $att)
                                            @php $ext = pathinfo($att->file_path, PATHINFO_EXTENSION); @endphp
                                            @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                <div @click="showImageModal = true; activeImageUrl = '{{ asset('storage/' . $att->file_path) }}'" 
                                                     class="group relative w-20 h-20 rounded-xl overflow-hidden border border-slate-200 cursor-zoom-in shadow-sm hover:ring-2 hover:ring-blue-500 transition">
                                                    <img src="{{ asset('storage/' . $att->file_path) }}" class="w-full h-full object-cover transition duration-300 group-hover:scale-110">
                                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></div>
                                                </div>
                                            @else
                                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="flex flex-col items-center justify-center w-20 h-20 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-blue-600 transition">
                                                    <x-heroicon-o-document-text class="w-8 h-8" />
                                                    <span class="text-[9px] uppercase font-bold mt-1">{{ $ext }}</span>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($report->handover_notes)
            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-6 flex gap-4 shadow-sm">
                <div class="bg-amber-100 text-amber-600 p-3 rounded-xl h-fit">
                    <x-heroicon-o-clipboard-document-list class="w-6 h-6" />
                </div>
                <div>
                    <h5 class="text-sm font-bold text-amber-800 uppercase tracking-wide mb-2">Catatan Handover</h5>
                    <p class="text-slate-700 italic leading-relaxed text-sm">"{{ $report->handover_notes }}"</p>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- IMAGE MODAL --}}
    <div x-show="showImageModal" 
         class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-900/95 backdrop-blur-md"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         style="display: none;" x-cloak>
        
        <button @click="showImageModal = false" class="absolute top-6 right-6 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-3 rounded-full transition z-50">
            <x-heroicon-o-x-mark class="w-6 h-6" />
        </button>

        <img :src="activeImageUrl" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl border border-white/10" @click.outside="showImageModal = false">
    </div>

</div>