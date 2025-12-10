<div class="space-y-6 max-w-2xl mx-auto">
    
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Input Laporan</h1>
        <p class="text-slate-500 text-sm mt-1">Isi logbook sesuai aktivitas shift Anda.</p>
    </div>

    {{-- Error Message & Success Message (Sama seperti sebelumnya) --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex gap-3 text-red-700">
            <x-heroicon-s-x-circle class="w-5 h-5 shrink-0" />
            <div class="text-sm">
                <p class="font-bold">Periksa input Anda:</p>
                <ul class="list-disc pl-4 mt-1 space-y-1 text-xs">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex gap-3 text-green-700 animate-enter">
            <x-heroicon-s-check-circle class="w-6 h-6 shrink-0" />
            <div><p class="font-bold text-sm">Berhasil!</p><p class="text-xs">{{ session('message') }}</p></div>
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        
        {{-- Header Data (Sama seperti sebelumnya) --}}
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest border-b border-slate-100 pb-2">Detail Tugas</h3>
            <div class="group">
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Tanggal Laporan</label>
                <input type="date" wire:model="report_date" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="group">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Shift</label>
                    <select wire:model="shift_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="">Pilih...</option>
                        @foreach($shifts as $shift) <option value="{{ $shift->id }}">{{ $shift->name }}</option> @endforeach
                    </select>
                </div>
                <div class="group">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Lokasi</label>
                    <select wire:model="location_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="">Pilih...</option>
                        @foreach($locations as $loc) <option value="{{ $loc->id }}">{{ $loc->name }}</option> @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Dynamic Activities Input --}}
        <div class="space-y-4">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Aktivitas & Bukti</h3>
                <button type="button" wire:click="addActivityRow" class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">+ Tambah Baris</button>
            </div>

            @foreach ($activities as $index => $activity)
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 relative group animate-enter" style="animation-delay: {{ $index * 100 }}ms">
                
                @if(count($activities) > 1)
                    <button type="button" wire:click="removeActivityRow({{ $index }})" class="absolute -top-2 -right-2 bg-red-100 text-red-500 p-1.5 rounded-full shadow-sm hover:bg-red-500 hover:text-white transition opacity-0 group-hover:opacity-100"><x-heroicon-s-trash class="w-4 h-4" /></button>
                @endif

                <div class="grid grid-cols-12 gap-3">
                    {{-- Baris 1: Jam & Status --}}
                    <div class="col-span-3">
                        <label class="block text-[10px] font-bold text-slate-400 mb-1">JAM</label>
                        <input type="time" wire:model="activities.{{ $index }}.time" class="w-full bg-slate-50 border-slate-200 rounded-lg text-xs font-bold px-2 py-2.5 focus:ring-blue-500">
                    </div>
                    <div class="col-span-9">
                        <label class="block text-[10px] font-bold text-slate-400 mb-1">STATUS KONDISI</label>
                        <select wire:model="activities.{{ $index }}.condition_status" class="w-full bg-slate-50 border-slate-200 rounded-lg text-xs font-bold px-2 py-2.5 focus:ring-blue-500">
                            <option value="Normal">🟢 Normal</option>
                            <option value="Rusak">🔴 Rusak / Error</option>
                            <option value="Perlu Perhatian">🟠 Perlu Perhatian</option>
                        </select>
                    </div>

                    {{-- Baris 2: Aktivitas Text --}}
                    <div class="col-span-12">
                        <input type="text" wire:model="activities.{{ $index }}.activity" placeholder="Deskripsi kegiatan..." class="w-full bg-white border-b-2 border-slate-100 px-0 py-2 text-sm focus:border-blue-500 focus:ring-0 outline-none transition placeholder:text-slate-300">
                    </div>

                    {{-- Baris 3: Upload File (BARU) --}}
                    <div class="col-span-12 mt-2">
                        <label class="flex items-center gap-3 w-full p-2 rounded-lg border border-dashed border-slate-300 hover:bg-slate-50 cursor-pointer transition">
                            <div class="bg-slate-100 p-1.5 rounded text-slate-500">
                                <x-heroicon-o-camera class="w-5 h-5" />
                            </div>
                            <div class="flex-1 min-w-0">
                                @if(isset($activities[$index]['file']))
                                    <p class="text-xs font-bold text-blue-600 truncate">
                                        {{ $activities[$index]['file']->getClientOriginalName() }}
                                    </p>
                                @else
                                    <p class="text-xs text-slate-400">Upload bukti foto (Opsional)</p>
                                @endif
                            </div>
                            {{-- Loading Spinner khusus upload ini --}}
                            <div wire:loading wire:target="activities.{{ $index }}.file">
                                <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                            <input type="file" wire:model="activities.{{ $index }}.file" class="hidden" accept="image/*">
                        </label>
                        @error("activities.$index.file") <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Handover Notes --}}
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest mb-3">Catatan Handover</h3>
            <textarea wire:model="handover_notes" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition placeholder-slate-400" placeholder="Pesan untuk shift berikutnya..."></textarea>
        </div>

        <button type="submit" wire:loading.attr="disabled" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-600/30 transition-all active:scale-95 flex justify-center items-center gap-2 mb-20">
            <span wire:loading.remove>KIRIM LAPORAN</span>
            <span wire:loading class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Mengirim...
            </span>
        </button>

    </form>
</div>