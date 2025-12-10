{{-- file: resources/views/livewire/admin/report-list.blade.php --}}
<div class="min-h-screen space-y-6" x-data="{ showToast: true, showImageModal: false, activeImageUrl: '' }">

    {{-- HEADER & TOOLBAR --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-blue-600 w-2 h-8 rounded-full"></span>
                Monitoring Laporan
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Kelola laporan, validasi, dan eksport data operasional.</p>
        </div>
        
        {{-- Filter & Search --}}
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto glass-panel p-2 rounded-2xl shadow-sm bg-white border border-slate-200">
            <div class="relative w-full sm:w-48 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-heroicon-o-funnel class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                </div>
                <select wire:model.live="filterStatus" class="w-full pl-10 pr-8 py-2.5 bg-transparent border-none text-sm font-semibold text-slate-600 focus:ring-0 cursor-pointer outline-none">
                    <option value="">Semua Status</option>
                    <option value="submitted">⏳ Menunggu</option>
                    <option value="approved">✅ Disetujui</option>
                    <option value="revision_needed">⚠️ Revisi</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-slate-400">
                    <x-heroicon-m-chevron-down class="w-4 h-4" />
                </div>
            </div>
            <div class="w-px h-6 bg-slate-200 hidden sm:block"></div>
            <div class="relative w-full sm:w-64 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-heroicon-o-magnifying-glass class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-transparent border-none text-sm focus:ring-0 placeholder-slate-400 font-medium outline-none" placeholder="Cari Petugas / Lokasi...">
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-[110] bg-slate-900 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border-l-4 border-green-500 animate-enter">
            <x-heroicon-s-check-circle class="w-5 h-5 text-green-400" />
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- TABLE CONTENT --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto min-h-[400px]">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-4 font-bold text-slate-700 uppercase text-xs tracking-wider w-[220px]">Identitas & Lokasi</th>
                        <th class="px-4 py-4 font-bold text-slate-700 uppercase text-xs tracking-wider">Log Aktivitas & Bukti</th>
                        <th class="px-4 py-4 font-bold text-slate-700 uppercase text-xs tracking-wider text-center w-[120px]">Status</th>
                        <th class="px-4 py-4 font-bold text-slate-700 uppercase text-xs tracking-wider text-right w-[200px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $index => $report)
                    <tr class="hover:bg-slate-50/50 transition-colors group valign-top">
                        {{-- KOLOM 1: IDENTITAS --}}
                        <td class="px-4 py-5 align-top">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600 border border-slate-200 mt-1">
                                    {{ substr($report->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $report->user->name }}</p>
                                    <p class="text-xs text-slate-500 mb-2">{{ $report->report_date->format('d M Y') }}</p>
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100"><x-heroicon-s-map-pin class="w-3 h-3" /> {{ $report->location->name }}</span>
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200"><x-heroicon-s-clock class="w-3 h-3" /> {{ $report->shift->name }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        {{-- KOLOM 2: LOG AKTIVITAS --}}
                        <td class="px-4 py-5 align-top">
                            <div class="space-y-3">
                                @foreach($report->activities as $activity)
                                <div class="flex gap-3 text-sm border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                    <div class="w-12 shrink-0 font-mono text-xs font-bold text-slate-500 bg-slate-50 p-1 rounded text-center h-fit border border-slate-200">
                                        {{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-slate-800 font-medium leading-snug">{{ $activity->activity }}</p>
                                        <div class="mt-1 flex flex-wrap items-center gap-2">
                                            @if($activity->condition_status == 'Normal') <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1"><div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Normal</span>
                                            @elseif($activity->condition_status == 'Rusak') <span class="text-[10px] text-rose-600 font-bold flex items-center gap-1"><div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div> Rusak</span>
                                            @else <span class="text-[10px] text-amber-600 font-bold flex items-center gap-1"><div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div> Cek</span> @endif

                                            @if($activity->attachments->count() > 0)
                                                <span class="text-slate-300">|</span>
                                                @foreach($activity->attachments as $att)
                                                    @php 
                                                        $ext = pathinfo($att->file_path, PATHINFO_EXTENSION);
                                                        $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                        $displayName = $att->file_name ?? basename($att->file_path);
                                                        $shortName = \Illuminate\Support\Str::limit($displayName, 15);
                                                    @endphp
                                                    @if($isImage)
                                                        <button @click="showImageModal = true; activeImageUrl = '{{ asset('storage/' . $att->file_path) }}'" class="flex items-center gap-1 text-[10px] font-bold text-blue-600 hover:text-blue-800 hover:underline transition" title="{{ $displayName }}"><x-heroicon-o-photo class="w-3 h-3" /> {{ $shortName }}</button>
                                                    @else
                                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="flex items-center gap-1 text-[10px] font-bold text-slate-600 hover:text-blue-600 hover:underline transition" title="{{ $displayName }}"><x-heroicon-o-document class="w-3 h-3" /> {{ $shortName }}</a>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </td>
                        {{-- KOLOM 3: STATUS --}}
                        <td class="px-4 py-5 align-top text-center">
                            @if($report->status === 'approved')
                                <div class="inline-flex flex-col items-center gap-1">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200"><x-heroicon-s-check-badge class="w-3 h-3" /> Approved</span>
                                </div>
                            @elseif($report->status === 'submitted')
                                <div class="flex flex-col items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Review</span>
                                    <div class="flex gap-1">
                                        <button wire:click="approve({{ $report->id }})" class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white border border-emerald-200 transition" title="Setujui"><x-heroicon-s-check class="w-4 h-4" /></button>
                                        <button wire:click="reject({{ $report->id }})" class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white border border-rose-200 transition" title="Tolak"><x-heroicon-s-x-mark class="w-4 h-4" /></button>
                                    </div>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200"><x-heroicon-s-exclamation-circle class="w-3 h-3" /> Revisi</span>
                            @endif
                        </td>
                        {{-- KOLOM 4: AKSI LENGKAP --}}
                        <td class="px-4 py-5 align-top text-right">
                            <div class="flex flex-col gap-2 items-end">
                                <button wire:click="showHandover({{ $report->id }})" class="w-full flex items-center justify-center gap-2 px-3 py-1.5 bg-slate-50 hover:bg-white text-slate-600 hover:text-indigo-600 text-[11px] font-bold rounded-lg border border-slate-200 transition group/btn"><x-heroicon-o-clipboard-document-list class="w-4 h-4 text-slate-400 group-hover/btn:text-indigo-600" /> Detail</button>
                                <div x-data="{ open: false }" class="relative w-full">
                                    <button @click="open = !open" @click.outside="open = false" class="w-full flex items-center justify-center gap-2 px-3 py-1.5 bg-slate-50 hover:bg-white text-slate-600 hover:text-blue-600 text-[11px] font-bold rounded-lg border border-slate-200 transition group/exp">
                                        <x-heroicon-o-arrow-down-tray class="w-4 h-4 text-slate-400 group-hover/exp:text-blue-600" /> Export <x-heroicon-m-chevron-down class="w-3 h-3 ml-auto opacity-50" />
                                    </button>
                                    <div x-show="open" x-transition class="absolute right-0 mt-1 w-32 bg-white rounded-xl shadow-xl border border-slate-100 z-50 overflow-hidden" style="display: none;">
                                        <a href="{{ route('report.export', ['id' => $report->id, 'type' => 'pdf']) }}" target="_blank" class="block px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-red-600 text-left flex items-center gap-2"><x-heroicon-o-document-text class="w-4 h-4" /> PDF</a>
                                        <a href="{{ route('report.export', ['id' => $report->id, 'type' => 'excel']) }}" target="_blank" class="block px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-green-600 text-left flex items-center gap-2"><x-heroicon-o-table-cells class="w-4 h-4" /> Excel</a>
                                        <a href="{{ route('report.export', ['id' => $report->id, 'type' => 'word']) }}" target="_blank" class="block px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 text-left flex items-center gap-2"><x-heroicon-o-document class="w-4 h-4" /> Word</a>
                                    </div>
                                </div>
                                <div class="flex gap-1 w-full">
                                    {{-- TOMBOL EDIT YANG SUDAH DIPERBAIKI --}}
                                    <a href="{{ route('admin.reports.edit', $report->id) }}" wire:navigate class="flex-1 flex items-center justify-center p-1.5 bg-slate-50 hover:bg-amber-50 text-slate-400 hover:text-amber-600 rounded-lg border border-slate-200 hover:border-amber-200 transition" title="Edit Laporan">
                                        <x-heroicon-o-pencil-square class="w-4 h-4" />
                                    </a>
                                    <button wire:click="confirmDelete({{ $report->id }})" class="flex-1 flex items-center justify-center p-1.5 bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-lg border border-slate-200 hover:border-rose-200 transition" title="Hapus Laporan"><x-heroicon-o-trash class="w-4 h-4" /></button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Tidak ada data laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $reports->links() }}</div>
    </div>

    {{-- MODAL HANDOVER & DELETE (Kode sebelumnya tetap sama) --}}
    @if($isHandoverModalOpen)
    <div class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-data x-transition>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 animate-enter border border-slate-200 relative">
            <button wire:click="closeHandoverModal" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition"><x-heroicon-o-x-mark class="w-6 h-6" /></button>
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl"><x-heroicon-o-clipboard-document-list class="w-6 h-6" /></div>
                <div><h3 class="text-lg font-bold text-slate-900">Catatan Handover</h3><p class="text-xs text-slate-500">Detail catatan operasional shift.</p></div>
            </div>
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 text-sm text-slate-700 leading-relaxed italic h-48 overflow-y-auto custom-scrollbar">"{{ $selectedHandoverNotes }}"</div>
            <div class="mt-6 flex justify-end"><button wire:click="closeHandoverModal" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 transition">Tutup</button></div>
        </div>
    </div>
    @endif

    @if($isDeleteModalOpen)
    <div class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-data x-transition>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center animate-enter">
            <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-rose-100"><x-heroicon-o-trash class="w-7 h-7" /></div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">Hapus Laporan?</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">Laporan ini akan dihapus secara permanen beserta semua bukti fotonya. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="grid grid-cols-2 gap-3">
                <button wire:click="cancelDelete" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition">Batal</button>
                <button wire:click="delete" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 text-white font-bold text-sm hover:bg-rose-700 shadow-lg shadow-rose-600/20 transition">Ya, Hapus</button>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL 3: IMAGE LIGHTBOX (DIPERBAIKI Z-INDEX TINGGI) --}}
    <div x-show="showImageModal" 
         class="fixed inset-0 z-[1100] flex items-center justify-center p-4 bg-slate-950/95 backdrop-blur-sm"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         style="display: none;" x-cloak>
        
        <button @click="showImageModal = false" class="absolute top-6 right-6 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-3 rounded-full transition z-50">
            <x-heroicon-o-x-mark class="w-6 h-6" />
        </button>

        <img :src="activeImageUrl" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl border border-white/10" @click.outside="showImageModal = false">
    </div>
</div>