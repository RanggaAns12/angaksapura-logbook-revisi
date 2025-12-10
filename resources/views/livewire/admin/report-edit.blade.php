<div class="min-h-screen space-y-6 animate-enter">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
        <div>
             <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.reports') }}" wire:navigate class="text-slate-400 hover:text-blue-600 transition flex items-center gap-1 text-sm font-bold">
                    <x-heroicon-s-arrow-left class="w-4 h-4" /> Kembali
                </a>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="bg-amber-500 w-2 h-8 rounded-full"></span>
                Edit Laporan #{{ $report->id }}
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Petugas: <span class="font-bold">{{ $report->user->name }}</span> | Lokasi: {{ $report->location->name }}</p>
        </div>
    </div>

    {{-- FORM CONTAINER --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
        <form wire:submit="save">

            {{-- BAGIAN 1: INFO UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                {{-- Tanggal Laporan --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Laporan</label>
                    <input type="date" wire:model="report_date" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-medium">
                    @error('report_date') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Laporan</label>
                    <select wire:model="status" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-medium">
                        <option value="submitted">⏳ Menunggu Review</option>
                        <option value="approved">✅ Disetujui</option>
                        <option value="revision_needed">⚠️ Perlu Revisi</option>
                    </select>
                    @error('status') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                 {{-- Shift (Readonly) --}}
                <div>
                    <label class="block text-sm font-bold text-slate-400 mb-2">Shift (Readonly)</label>
                     <input type="text" value="{{ $report->shift->name }} ({{ $report->shift->start_time->format('H:i') }} - {{ $report->shift->end_time->format('H:i') }})" class="w-full rounded-xl border-slate-100 bg-slate-50 text-slate-500 text-sm font-medium" readonly>
                </div>
            </div>

             {{-- BAGIAN 2: AKTIVITAS DINAMIS --}}
            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <x-heroicon-o-list-bullet class="w-5 h-5 text-blue-600" /> Log Aktivitas
                    </h3>
                    <button type="button" wire:click="addActivity" class="px-3 py-1.5 bg-blue-50 text-blue-600 text-sm font-bold rounded-lg border border-blue-100 hover:bg-blue-100 transition flex items-center gap-1">
                        <x-heroicon-s-plus class="w-4 h-4" /> Tambah Baris
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach($activityInputs as $index => $input)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 relative grid grid-cols-1 md:grid-cols-12 gap-4 animate-enter" wire:key="activity-field-{{ $index }}">
                        
                        {{-- Tombol Hapus Baris --}}
                        @if(count($activityInputs) > 1)
                        <button type="button" wire:click="removeActivity({{ $index }})" class="absolute top-2 right-2 text-slate-400 hover:text-rose-500 transition p-1 bg-white rounded-full border border-slate-200 shadow-sm">
                            <x-heroicon-s-x-mark class="w-4 h-4" />
                        </button>
                        @endif

                        {{-- Input Jam --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 mb-1">Jam</label>
                            <input type="time" wire:model="activityInputs.{{ $index }}.time" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-mono">
                            @error("activityInputs.{$index}.time") <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                         {{-- Input Aktivitas --}}
                        <div class="md:col-span-5">
                            <label class="block text-xs font-bold text-slate-500 mb-1">Uraian Kegiatan</label>
                            <textarea wire:model="activityInputs.{{ $index }}.activity" rows="2" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Deskripsi aktivitas..."></textarea>
                             @error("activityInputs.{$index}.activity") <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Input Kondisi --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 mb-1">Kondisi</label>
                             <select wire:model="activityInputs.{{ $index }}.condition" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="Normal">🟢 Normal</option>
                                <option value="Rusak">🔴 Rusak</option>
                                <option value="Perlu Perbaikan">🟠 Cek</option>
                            </select>
                             @error("activityInputs.{$index}.condition") <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Input File Upload --}}
                        <div class="md:col-span-3">
                            <label class="block text-xs font-bold text-slate-500 mb-1">Upload Bukti Baru (Opsional)</label>
                            <input type="file" wire:model="activityInputs.{{ $index }}.new_files" multiple class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                             @error("activityInputs.{$index}.new_files.*") <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                             
                             {{-- Preview File yang Sudah Ada --}}
                             @if(!empty($input['existing_attachments']) && $input['existing_attachments']->count() > 0)
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach($input['existing_attachments'] as $att)
                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-[10px] px-2 py-1 bg-white border border-slate-200 rounded-md text-blue-600 hover:underline flex items-center gap-1">
                                            <x-heroicon-o-paper-clip class="w-3 h-3" /> {{ Str::limit($att->file_name, 10) }}
                                        </a>
                                    @endforeach
                                </div>
                             @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- BAGIAN 3: CATATAN HANDOVER --}}
            <div class="mb-8">
                 <label class="block text-sm font-bold text-slate-700 mb-2">Catatan Handover (Opsional)</label>
                 <textarea wire:model="handover_notes" rows="3" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Tambahkan catatan untuk shift berikutnya..."></textarea>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('admin.reports') }}" wire:navigate class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition flex items-center gap-2">
                    <span wire:loading.remove wire:target="save"><x-heroicon-s-check class="w-5 h-5" /> Simpan Perubahan</span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2"><svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...</span>
                </button>
            </div>

        </form>
    </div>
</div>