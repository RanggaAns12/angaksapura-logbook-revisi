<div class="min-h-screen space-y-8" x-data="{ showToast: true }">

    {{-- CUSTOM CSS --}}
    <style>
        .stagger-enter { opacity: 0; transform: translateY(10px); animation: fadeInUp 0.4s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .gradient-card-primary { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .gradient-card-accent { background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); }
    </style>

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-blue-600 w-2 h-8 rounded-full"></span>
                Dashboard Overview
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">
                Pantau operasional Angsapura hari ini, <span class="text-slate-800 font-bold">{{ now()->format('d F Y') }}</span>.
            </p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.reports') }}" class="glass-panel px-4 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white transition-all flex items-center gap-2 shadow-sm">
                <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
                Semua Laporan
            </a>
            <button class="bg-slate-900 hover:bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 hover:shadow-blue-600/30 transition-all flex items-center gap-2">
                <x-heroicon-s-arrow-down-tray class="w-5 h-5" />
                Export Harian
            </button>
        </div>
    </div>

    {{-- STATS CARDS GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="relative overflow-hidden gradient-card-primary rounded-2xl p-6 text-white shadow-xl shadow-blue-900/20 group hover:-translate-y-1 transition-all duration-300 stagger-enter" style="animation-delay: 0ms">
            <div class="absolute -right-6 -top-6 bg-white/10 w-32 h-32 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="relative z-10 flex flex-col justify-between h-full">
                <div class="flex items-start justify-between">
                    <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                        <x-heroicon-o-document-text class="w-6 h-6 text-white" />
                    </div>
                    <span class="bg-white/20 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide">Hari Ini</span>
                </div>
                <div class="mt-4">
                    <h3 class="text-4xl font-extrabold tracking-tight">{{ $total_reports }}</h3>
                    <p class="text-blue-100 text-xs font-medium mt-1">Total laporan masuk</p>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group stagger-enter" style="animation-delay: 100ms">
            <div class="absolute top-0 right-0 w-1.5 h-full bg-amber-500"></div>
            <div class="flex flex-col justify-between h-full">
                <div class="flex items-start justify-between">
                    <div class="p-2 bg-amber-50 rounded-xl text-amber-600 group-hover:rotate-12 transition-transform">
                        <x-heroicon-o-clock class="w-6 h-6" />
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ $pending_review }}</h3>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mt-1">Menunggu Review</p>
                </div>
                @if($pending_review > 0)
                    <div class="mt-3 flex items-center gap-1 text-amber-600 text-[10px] font-bold bg-amber-50 w-fit px-2 py-1 rounded-full animate-pulse">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Butuh Tindakan
                    </div>
                @endif
            </div>
        </div>

        <div class="relative overflow-hidden bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group stagger-enter" style="animation-delay: 200ms">
            <div class="absolute top-0 right-0 w-1.5 h-full bg-emerald-500"></div>
            <div class="flex flex-col justify-between h-full">
                <div class="flex items-start justify-between">
                    <div class="p-2 bg-emerald-50 rounded-xl text-emerald-600 group-hover:rotate-12 transition-transform">
                        <x-heroicon-o-users class="w-6 h-6" />
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ $active_staff }}</h3>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mt-1">Staff Aktif</p>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group stagger-enter" style="animation-delay: 300ms">
            <div class="absolute top-0 right-0 w-1.5 h-full bg-indigo-500"></div>
            <div class="flex flex-col justify-between h-full">
                <div class="flex items-start justify-between">
                    <div class="p-2 bg-indigo-50 rounded-xl text-indigo-600 group-hover:rotate-12 transition-transform">
                        <x-heroicon-o-map-pin class="w-6 h-6" />
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ $total_locations }}</h3>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mt-1">Titik Lokasi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- LEFT COLUMN: Laporan Terbaru --}}
        <div class="lg:col-span-2 space-y-6 stagger-enter" style="animation-delay: 400ms">
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                        <x-heroicon-o-table-cells class="w-5 h-5 text-slate-400" />
                        Laporan Terbaru
                    </h3>
                    <a href="{{ route('admin.reports') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline">Lihat Semua</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Petugas</th>
                                <th class="px-6 py-4">Info Tugas</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($latest_reports as $report)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-slate-200 to-slate-300 text-slate-600 flex items-center justify-center text-xs font-bold border-2 border-white shadow-sm">
                                            {{ substr($report->user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $report->user->name }}</p>
                                            <p class="text-[10px] text-slate-400 font-mono">{{ $report->user->nip }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-800 font-medium text-xs">{{ $report->location->name }}</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $report->shift->name }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if($report->status == 'submitted')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Review
                                        </span>
                                    @elseif($report->status == 'approved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                            <x-heroicon-s-check class="w-3 h-3" /> Approved
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-slate-400 font-medium">{{ $report->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    <p class="text-sm">Belum ada aktivitas hari ini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Quick Actions & Info --}}
        <div class="space-y-6 stagger-enter" style="animation-delay: 500ms">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <h3 class="font-bold text-lg text-slate-800 mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.users') }}" class="p-3 bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-200 rounded-xl flex flex-col items-center justify-center gap-2 transition-all group">
                        <div class="bg-white p-2 rounded-lg shadow-sm group-hover:scale-110 transition-transform">
                            <x-heroicon-o-user-plus class="w-5 h-5 text-blue-600" />
                        </div>
                        <span class="text-xs font-bold text-slate-600 group-hover:text-blue-700">Add Staff</span>
                    </a>
                    
                    <a href="{{ route('admin.reports') }}" class="p-3 bg-slate-50 hover:bg-amber-50 border border-slate-200 hover:border-amber-200 rounded-xl flex flex-col items-center justify-center gap-2 transition-all group">
                        <div class="bg-white p-2 rounded-lg shadow-sm group-hover:scale-110 transition-transform">
                            <x-heroicon-o-check-badge class="w-5 h-5 text-amber-600" />
                        </div>
                        <span class="text-xs font-bold text-slate-600 group-hover:text-amber-700">Approval</span>
                    </a>

                    <a href="{{ route('admin.shifts') }}" class="p-3 bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 rounded-xl flex flex-col items-center justify-center gap-2 transition-all group">
                        <div class="bg-white p-2 rounded-lg shadow-sm group-hover:scale-110 transition-transform">
                            <x-heroicon-o-clock class="w-5 h-5 text-indigo-600" />
                        </div>
                        <span class="text-xs font-bold text-slate-600 group-hover:text-indigo-700">Shift</span>
                    </a>

                    <a href="{{ route('admin.locations') }}" class="p-3 bg-slate-50 hover:bg-cyan-50 border border-slate-200 hover:border-cyan-200 rounded-xl flex flex-col items-center justify-center gap-2 transition-all group">
                        <div class="bg-white p-2 rounded-lg shadow-sm group-hover:scale-110 transition-transform">
                            <x-heroicon-o-map-pin class="w-5 h-5 text-cyan-600" />
                        </div>
                        <span class="text-xs font-bold text-slate-600 group-hover:text-cyan-700">Lokasi</span>
                    </a>
                </div>
            </div>

            <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-6 rounded-2xl text-white shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <x-heroicon-s-server class="w-24 h-24" />
                </div>
                <div class="relative z-10">
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Status Sistem</p>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
                        <h3 class="text-xl font-bold">Online</h3>
                    </div>
                    <p class="text-xs text-slate-400 mt-4 pt-4 border-t border-white/10">
                        Versi Aplikasi: v1.0.2 <br>
                        Server Time: {{ now()->format('H:i T') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>