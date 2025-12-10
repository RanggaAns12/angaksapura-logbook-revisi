<div class="space-y-6 animate-enter">
    
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Laporan</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar semua laporan yang telah Anda kirim.</p>
    </div>

    <div class="space-y-4">
        @forelse($reports as $report)
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative overflow-hidden group">
            
            {{-- Status Bar Indikator --}}
            <div class="absolute left-0 top-0 bottom-0 w-1.5 
                {{ $report->status == 'approved' ? 'bg-green-500' : ($report->status == 'submitted' ? 'bg-amber-500' : 'bg-red-500') }}">
            </div>

            <div class="pl-3">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">{{ $report->report_date->format('l, d F Y') }}</span>
                        <h3 class="font-bold text-slate-800 text-lg">{{ $report->shift->name }}</h3>
                    </div>
                    
                    {{-- Status Badge --}}
                    @if($report->status == 'approved')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide border border-green-200">Disetujui</span>
                    @elseif($report->status == 'submitted')
                        <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide border border-amber-200">Review</span>
                    @else
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide border border-red-200">Revisi</span>
                    @endif
                </div>

                <div class="flex items-center gap-2 text-sm text-slate-600 mb-4">
                    <x-heroicon-o-map-pin class="w-4 h-4 text-slate-400" />
                    {{ $report->location->name }}
                </div>

                <div class="flex justify-end pt-3 border-t border-slate-100">
                    <a href="{{ route('report.export', ['id' => $report->id, 'type' => 'pdf']) }}" class="text-xs font-bold text-blue-600 flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
                        <x-heroicon-o-document-arrow-down class="w-4 h-4" /> Download PDF
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="bg-slate-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                <x-heroicon-o-document-text class="w-8 h-8" />
            </div>
            <p class="text-slate-500 font-medium">Belum ada laporan.</p>
            <a href="{{ route('logbook.create') }}" class="text-blue-600 text-sm font-bold mt-2 inline-block">Buat Laporan Baru</a>
        </div>
        @endforelse
    </div>

    <div class="pb-20">
        {{ $reports->links() }}
    </div>
</div>