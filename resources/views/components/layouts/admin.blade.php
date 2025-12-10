<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel - Angsapura' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
        
        /* Glass Sidebar */
        .glass-sidebar {
            background: rgba(15, 23, 42, 0.95); /* Slate 900 */
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Glass Header */
        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
        }

        /* --- ACTIVE MENU STYLE --- */
        .menu-active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%);
            border-left: 3px solid #3b82f6;
            color: #ffffff !important;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.2);
        }
        
        .menu-active svg {
            color: #60a5fa !important;
            filter: drop-shadow(0 0 5px rgba(96, 165, 250, 0.5));
        }

        /* Page Animation */
        .animate-enter { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased"
      x-data="{ 
          sidebarOpen: false, 
          isMini: localStorage.getItem('sidebarMini') === 'true',
          toggleMini() {
              this.isMini = !this.isMini;
              localStorage.setItem('sidebarMini', this.isMini);
          }
      }">

    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition.opacity.duration.300ms
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
         x-cloak>
    </div>

    <aside class="fixed inset-y-0 left-0 z-50 glass-sidebar text-slate-400 transition-all duration-300 ease-[cubic-bezier(0.25,0.8,0.25,1)] shadow-2xl flex flex-col h-screen"
           :class="{
               '-translate-x-full': !sidebarOpen, 
               'translate-x-0': sidebarOpen,
               'lg:translate-x-0': true,
               'lg:w-[80px]': isMini,
               'lg:w-72': !isMini
           }">
        
        {{-- HEADER SIDEBAR (LOGO + TEXT) --}}
        <div class="h-20 flex items-center shrink-0 border-b border-white/5 relative transition-all duration-300"
             :class="isMini ? 'justify-center px-0' : 'justify-between px-6'">
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group overflow-hidden">
                {{-- Logo Image --}}
                <img src="{{ asset('images/logo.png') }}" 
                     alt="Logo" 
                     class="object-contain transition-all duration-300"
                     :class="isMini ? 'h-10 w-10 mx-auto' : 'h-10 w-10'" 
                />
                
                {{-- Teks Branding (Hilang saat mini) --}}
                <div class="transition-all duration-300 whitespace-nowrap flex flex-col"
                     :class="isMini ? 'w-0 opacity-0 hidden' : 'w-auto opacity-100 block'">
                    <h1 class="font-bold text-lg text-white leading-tight tracking-tight">Angkasa Pura Aviasi</h1>
                    <p class="text-[10px] text-blue-400 font-bold tracking-widest uppercase"></p>
                </div>
            </a>

            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white transition absolute right-4">
                <x-heroicon-o-x-mark class="w-6 h-6" />
            </button>
        </div>

        <nav class="flex-1 py-6 space-y-1.5 overflow-y-auto hover:overflow-y-auto custom-scrollbar px-3">
            
            {{-- GROUP 1: OVERVIEW --}}
            <div class="px-4 mt-2 mb-2 transition-opacity duration-300" :class="isMini ? 'opacity-0 hidden' : 'opacity-100 block'">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Overview</p>
            </div>
            
            <a href="{{ route('admin.dashboard') }}" wire:navigate 
               class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
               {{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">
                <x-heroicon-o-squares-2x2 class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Dashboard</span>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Dashboard</div>
            </a>

            {{-- GROUP 2: OPERASIONAL --}}
            <div class="px-4 mt-6 mb-2 transition-opacity duration-300" :class="isMini ? 'opacity-0 hidden' : 'opacity-100 block'">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Operasional</p>
            </div>
            <div x-show="isMini" class="h-px bg-white/5 mx-3 my-3"></div>

            <a href="{{ route('admin.reports') }}" wire:navigate 
               class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
               {{ request()->routeIs('admin.reports*') ? 'menu-active' : '' }}">
                <div class="relative shrink-0" :class="isMini ? 'mx-auto' : ''">
                    <x-heroicon-o-clipboard-document-check class="transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6' : 'w-5 h-5 mr-3'" />
                    @php $pCount = \App\Models\DailyReport::where('status', 'submitted')->count(); @endphp
                    @if($pCount > 0) <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-slate-900 animate-pulse"></span> @endif
                </div>
                <div class="flex-1 flex items-center justify-between overflow-hidden transition-all duration-300" :class="isMini ? 'w-0 hidden' : 'w-auto block'">
                    <span class="text-sm font-medium whitespace-nowrap">Laporan Masuk</span>
                    @if($pCount > 0) <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm shadow-rose-500/50">{{ $pCount }}</span> @endif
                </div>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Laporan Masuk</div>
            </a>

            <a href="{{ route('admin.rekap') }}" wire:navigate 
               class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
               {{ request()->routeIs('admin.rekap') ? 'menu-active' : '' }}">
                <x-heroicon-o-chart-bar-square class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Rekapitulasi</span>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Rekapitulasi</div>
            </a>

            {{-- GROUP 3: MASTER DATA --}}
            <div class="px-4 mt-6 mb-2 transition-opacity duration-300" :class="isMini ? 'opacity-0 hidden' : 'opacity-100 block'">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Master Data</p>
            </div>
            <div x-show="isMini" class="h-px bg-white/5 mx-3 my-3"></div>

            <a href="{{ route('admin.users') }}" wire:navigate 
               class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
               {{ request()->routeIs('admin.users*') ? 'menu-active' : '' }}">
                <x-heroicon-o-users class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Data Pegawai</span>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Data Pegawai</div>
            </a>

            <a href="{{ route('admin.create-report') }}" wire:navigate 
                class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
                {{ request()->routeIs('admin.create-report') ? 'menu-active' : '' }}">
                    <x-heroicon-o-pencil-square class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                    <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Input Laporan</span>
                    <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Input Laporan</div>
                </a>

            <a href="{{ route('admin.departments') }}" wire:navigate 
               class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
               {{ request()->routeIs('admin.departments*') ? 'menu-active' : '' }}">
                <x-heroicon-o-building-office-2 class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Divisi / Dept</span>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Divisi / Dept</div>
            </a>

           <a href="{{ route('admin.locations') }}" wire:navigate 
            class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
            {{ request()->routeIs('admin.locations*') ? 'menu-active' : '' }}">
                <x-heroicon-o-map-pin class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Lokasi & Area</span>
                <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Lokasi & Area</div>
            </a>    

            <a href="{{ route('admin.shifts') }}" wire:navigate 
                class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
                {{ request()->routeIs('admin.shifts*') ? 'menu-active' : '' }}">
                    <x-heroicon-o-clock class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                    <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Jadwal Shift</span>
                    <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Jadwal Shift</div>
            </a>

            {{-- GROUP 4: PENGATURAN --}}
            <div class="px-4 mt-6 mb-2 transition-opacity duration-300" :class="isMini ? 'opacity-0 hidden' : 'opacity-100 block'">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Lainnya</p>
            </div>
            <div x-show="isMini" class="h-px bg-white/5 mx-3 my-3"></div>

           <a href="{{ route('admin.settings') }}" wire:navigate 
                class="group flex items-center px-3 py-3 rounded-xl transition-all duration-200 relative mb-1 border-l-[3px] border-transparent hover:bg-white/5 hover:text-blue-300
                {{ request()->routeIs('admin.settings') ? 'menu-active' : '' }}">
                    <x-heroicon-o-cog-6-tooth class="shrink-0 transition-all duration-300" x-bind:class="isMini ? 'w-6 h-6 mx-auto' : 'w-5 h-5 mr-3'" />
                    <span class="text-sm font-medium whitespace-nowrap transition-all duration-300" :class="isMini ? 'hidden' : 'block'">Pengaturan Sistem</span>
                    <div x-show="isMini" class="fixed left-20 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-[60] ml-2" x-cloak>Pengaturan</div>
                </a>

        </nav>

        <div class="border-t border-white/5 bg-slate-950/40 shrink-0 transition-all duration-300 relative">
            <button @click="toggleMini()" 
                    class="hidden lg:flex absolute -top-3 -right-3 w-6 h-6 bg-blue-600 hover:bg-blue-500 text-white rounded-full items-center justify-center shadow-lg transition-transform hover:scale-110 z-50 ring-4 ring-[#0f172a]">
                <x-heroicon-m-chevron-left class="w-3 h-3 transition-transform duration-300" ::class="isMini ? 'rotate-180' : ''" />
            </button>

            <div class="p-4" :class="isMini ? 'flex justify-center' : ''">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-500 flex items-center justify-center text-xs font-bold ring-2 ring-white/10 text-white shrink-0 shadow-lg cursor-pointer"
                         title="Profil Saya">
                        {{ Auth::check() ? substr(Auth::user()->name, 0, 2) : 'A' }}
                    </div>

                    <div class="flex-1 min-w-0 overflow-hidden whitespace-nowrap transition-all duration-300"
                         :class="isMini ? 'w-0 opacity-0 hidden' : 'w-auto opacity-100 block'">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[10px] text-slate-400 font-medium tracking-wide">Administrator</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" :class="isMini ? 'hidden' : 'block'">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-rose-400 transition p-1.5 hover:bg-white/5 rounded-lg" title="Logout">
                            <x-heroicon-o-power class="w-5 h-5" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-h-screen transition-all duration-300 ease-[cubic-bezier(0.25,0.8,0.25,1)]"
         :class="isMini ? 'lg:ml-[80px]' : 'lg:ml-72'">
        
        <header class="glass-header h-16 sticky top-0 z-30 flex items-center justify-between px-4 lg:px-8 shadow-sm">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-blue-600 p-2 rounded-lg hover:bg-slate-100">
                    <x-heroicon-o-bars-3-bottom-left class="w-6 h-6" />
                </button>
                
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <span class="text-slate-400">Admin Panel</span>
                    <x-heroicon-m-chevron-right class="w-3 h-3 text-slate-300" />
                    <span class="font-bold text-slate-700">
                        @if(request()->routeIs('admin.dashboard')) Overview
                        @elseif(request()->routeIs('admin.reports*')) Laporan Masuk
                        @elseif(request()->routeIs('admin.rekap')) Rekapitulasi
                        @elseif(request()->routeIs('admin.users')) Data Pegawai
                        @elseif(request()->routeIs('admin.departments')) Departemen
                        @elseif(request()->routeIs('admin.locations')) Lokasi & Area
                        @elseif(request()->routeIs('admin.shifts')) Jadwal Shift
                        @elseif(request()->routeIs('admin.settings')) Pengaturan
                        @else Halaman @endif
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-700">{{ now()->format('l, d F Y') }}</p>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 overflow-x-hidden relative">
            <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-blue-50/50 to-transparent -z-10 pointer-events-none"></div>
            
            {{ $slot }}

            <div class="mt-12 pt-6 border-t border-slate-200/60 text-center">
                <p class="text-xs text-slate-400 font-medium">&copy; {{ date('Y') }} PT Angsapura Logbook System.</p>
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>