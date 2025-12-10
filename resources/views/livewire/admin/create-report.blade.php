<div class="min-h-screen space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-indigo-600 w-2 h-8 rounded-full"></span>
                Input Laporan Baru
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Buat laporan operasional manual sebagai Admin.</p>
        </div>
    </div>

    <form wire:submit="save" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- KOLOM KIRI: INFO UTAMA --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 stagger-enter" style="animation-delay: 100ms">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <x-heroicon-o-information-circle class="w-5 h-5 text-indigo-500" />
                    Detail Tugas
                </h3>
                
                <div class="space-y-4">
                    {{-- Tanggal --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                        <input type="date" wire:model="report_date" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    {{-- Shift --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Shift</label>
                        <div class="relative">
                            <select wire:model="shift_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none appearance-none">
                                <option value="">Pilih Shift...</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                                @endforeach
                            </select>
                            <x-heroicon-m-chevron-down class="w-4 h-4 text-slate-400 absolute right-3 top-3 pointer-events-none" />
                        </div>
                        @error('shift_id') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Lokasi --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                        <div class="relative">
                            <select wire:model="location_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none appearance-none">
                                <option value="">Pilih Lokasi...</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                            <x-heroicon-m-map-pin class="w-4 h-4 text-slate-400 absolute right-3 top-3 pointer-events-none" />
                        </div>
                        @error('location_id') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Handover --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 stagger-enter" style="animation-delay: 200ms">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-indigo-500" />
                    Handover Notes
                </h3>
                <textarea wire:model="handover_notes" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm focus:ring-2 focus:ring-indigo-500 outline-none placeholder-slate-400" placeholder="Catatan penting untuk shift berikutnya..."></textarea>
            </div>
        </div>

        {{-- KOLOM KANAN: AKTIVITAS + UPLOAD --}}
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 stagger-enter" style="animation-delay: 300ms">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <x-heroicon-o-list-bullet class="w-5 h-5 text-indigo-500" />
                        Rincian Aktivitas
                    </h3>
                    <button type="button" wire:click="addActivityRow" class="text-xs font-bold bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition flex items-center gap-1">
                        <x-heroicon-s-plus class="w-4 h-4" /> Baris Baru
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach($activities as $index => $activity)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 relative group transition-all hover:border-indigo-300">
                        
                        {{-- Tombol Hapus --}}
                        @if(count($activities) > 1)
                            <button type="button" wire:click="removeActivityRow({{ $index }})" class="absolute -top-2 -right-2 bg-white text-rose-500 p-1 rounded-full shadow border border-slate-200 opacity-0 group-hover:opacity-100 transition hover:bg-rose-50">
                                <x-heroicon-s-x-mark class="w-4 h-4" />
                            </button>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            
                            {{-- Jam --}}
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 mb-1">JAM</label>
                                <input type="time" wire:model="activities.{{ $index }}.time" class="w-full bg-white border border-slate-200 rounded-lg px-2 py-2 text-xs font-bold focus:border-indigo-500 outline-none">
                            </div>

                            {{-- Status --}}
                            <div class="md:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-400 mb-1">KONDISI</label>
                                <select wire:model="activities.{{ $index }}.condition_status" class="w-full bg-white border border-slate-200 rounded-lg px-2 py-2 text-xs font-bold focus:border-indigo-500 outline-none">
                                    <option value="Normal">🟢 Normal</option>
                                    <option value="Rusak">🔴 Rusak</option>
                                    <option value="Perlu Perhatian">🟠 Warning</option>
                                </select>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="md:col-span-7">
                                <label class="block text-[10px] font-bold text-slate-400 mb-1">AKTIVITAS</label>
                                <input type="text" wire:model="activities.{{ $index }}.activity" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-indigo-500 outline-none placeholder-slate-300" placeholder="Deskripsi kegiatan...">
                                @error("activities.$index.activity") <span class="text-rose-500 text-[10px]">Wajib diisi</span> @enderror
                            </div>

                            {{-- File Upload --}}
                            <div class="md:col-span-12 pt-2 border-t border-slate-200 mt-2">
                                <div class="flex items-center gap-3">
                                    <label class="cursor-pointer flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-sm">
                                        <x-heroicon-o-paper-clip class="w-4 h-4 text-slate-500" />
                                        <span class="text-xs font-bold text-slate-600">Lampirkan File</span>
                                        <input type="file" wire:model="activities.{{ $index }}.file" class="hidden" accept="image/*,.pdf">
                                    </label>

                                    {{-- Preview Nama File --}}
                                    @if(isset($activities[$index]['file']) && $activities[$index]['file'])
                                        <div class="flex items-center gap-2 bg-indigo-50 px-2 py-1 rounded text-xs text-indigo-700 border border-indigo-100 animate-pulse">
                                            <x-heroicon-s-document-text class="w-3 h-3" />
                                            <span class="truncate max-w-[150px]">{{ $activities[$index]['file']->getClientOriginalName() }}</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 ml-1">Maks. 10MB (JPG, PNG, PDF, EXCEL, WORD)</p>
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="flex justify-end pt-4">
                <button type="submit" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2">
                    <span wire:loading.remove>SIMPAN LAPORAN</span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>

        </div>
    </form>
</div>