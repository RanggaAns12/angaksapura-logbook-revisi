<div class="space-y-6 animate-enter">
    
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl p-5 text-white shadow-lg shadow-blue-600/20">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-blue-100 text-xs font-bold uppercase tracking-wider">Total Laporan</p>
                    <h3 class="text-3xl font-extrabold mt-1">{{ $totalReports }}</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                    <x-heroicon-o-document-text class="w-5 h-5 text-white" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Dalam Review</p>
                    <h3 class="text-3xl font-extrabold mt-1 text-amber-500">{{ $pendingReports }}</h3>
                </div>
                <div class="bg-amber-50 p-2 rounded-lg text-amber-500">
                    <x-heroicon-o-clock class="w-5 h-5" />
                </div>
            </div>
        </div>
    </div>

    @if(!$todayReport)
    <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-5 flex items-center justify-between">
        <div>
            <h4 class="font-bold text-indigo-900">Belum Lapor Hari Ini?</h4>
            <p class="text-xs text-indigo-600 mt-1">Segera isi logbook sebelum shift berakhir.</p>
        </div>
        <a href="{{ route('logbook.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition">
            Isi Sekarang
        </a>
    </div>
    @else
    <div class="bg-green-50 border border-green-100 rounded-2xl p-5 flex items-center gap-4">
        <div class="bg-green-100 text-green-600 p-2 rounded-full">
            <x-heroicon-s-check class="w-6 h-6" />
        </div>
        <div>
            <h4 class="font-bold text-green-800">Laporan Terkirim</h4>
            <p class="text-xs text-green-600">Anda sudah mengisi logbook hari ini.</p>
        </div>
    </div>
    @endif

    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-800 text-lg">Aktivitas Terakhir</h3>
            <a href="{{ route('logbook.history') }}" class="text-sm font-semibold text-blue-600">Lihat Semua</a>
        </div>

        <div class="space-y-3">
            @forelse($recentReports as $report)
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500 font-bold text-xs border border-slate-200">
                        {{ $report->report_date->format('d M') }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 text-sm">{{ $report->shift->name }}</p>
                        <p class="text-xs text-slate-500">{{ $report->location->name }}</p>
                    </div>
                </div>
                
                @if($report->status == 'approved')
                    <span class="text-green-500"><x-heroicon-s-check-circle class="w-6 h-6" /></span>
                @elseif($report->status == 'submitted')
                    <span class="text-amber-500"><x-heroicon-s-clock class="w-6 h-6" /></span>
                @else
                    <span class="text-red-500"><x-heroicon-s-exclamation-circle class="w-6 h-6" /></span>
                @endif
            </div>
            @empty
            <div class="text-center py-8 text-slate-400">
                <p>Belum ada riwayat laporan.</p>
            </div>
            @endforelse
        </div>
    </div>
    
    <div class="h-10"></div>
</div>