<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'Angsapura Logbook' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        [x-cloak] { display: none !important; }
        .glass-header { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        .glass-nav { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border-top: 1px solid rgba(0,0,0,0.05); box-shadow: 0 -4px 20px rgba(0,0,0,0.03); }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased pb-20 md:pb-0">

    {{-- NAVBAR DESKTOP --}}
    <header class="hidden md:flex glass-header fixed top-0 w-full z-40 h-16 items-center justify-between px-8 shadow-sm">
        <div class="flex items-center gap-3">
            {{-- LOGO & TEXT UPDATE --}}
            <img src="{{ asset('images/logo.png') }}" alt="Angkasa Pura Aviasi" class="h-8 w-auto">
            <span class="font-bold text-lg tracking-tight text-slate-800">Angkasa Pura <span class="text-blue-600">Aviasi</span></span>
        </div>
        <div class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('logbook.dashboard') }}" class="hover:text-blue-600 transition {{ request()->routeIs('logbook.dashboard') ? 'text-blue-600' : 'text-slate-500' }}">Dashboard</a>
            <a href="{{ route('logbook.create') }}" class="hover:text-blue-600 transition {{ request()->routeIs('logbook.create') ? 'text-blue-600' : 'text-slate-500' }}">Input Laporan</a>
            <a href="{{ route('logbook.history') }}" class="hover:text-blue-600 transition {{ request()->routeIs('logbook.history') ? 'text-blue-600' : 'text-slate-500' }}">Riwayat</a>
            
            <div class="h-5 w-px bg-slate-200"></div>
            
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500">{{ Auth::user()->nip }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 hover:bg-slate-100 rounded-full text-slate-400 hover:text-red-500 transition">
                        <x-heroicon-o-power class="w-5 h-5" />
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- HEADER MOBILE (Sticky Top) --}}
    <div class="md:hidden flex items-center justify-between px-5 py-4 bg-white sticky top-0 z-30 shadow-sm">
        <div class="flex items-center gap-3">
            {{-- Logo Mobile --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-auto">
            <div>
                <h3 class="text-sm font-extrabold text-slate-800 leading-tight">Angkasa Pura</h3>
                <p class="text-[10px] text-blue-600 font-bold tracking-widest uppercase">Aviasi</p>
            </div>
        </div>
        <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs ring-2 ring-blue-100">
            {{ substr(Auth::user()->name, 0, 2) }}
        </div>
    </div>

    <main class="container mx-auto px-4 md:px-8 py-6 md:pt-24 max-w-5xl">
        {{ $slot }}
    </main>

    {{-- BOTTOM NAV MOBILE --}}
    <nav class="md:hidden fixed bottom-0 left-0 w-full glass-nav z-50 pb-safe">
        <div class="grid grid-cols-3 h-16">
            
            <a href="{{ route('logbook.dashboard') }}" wire:navigate 
               class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('logbook.dashboard') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
                <x-heroicon-o-home class="w-6 h-6 {{ request()->routeIs('logbook.dashboard') ? 'fill-current' : '' }}" />
                <span class="text-[10px] font-bold">Home</span>
            </a>

            <a href="{{ route('logbook.create') }}" wire:navigate 
               class="relative flex flex-col items-center justify-center group">
                <div class="absolute -top-6 bg-blue-600 text-white p-3.5 rounded-full shadow-lg shadow-blue-600/30 ring-4 ring-slate-50 transition-transform active:scale-95">
                    <x-heroicon-s-plus class="w-7 h-7" />
                </div>
                <span class="text-[10px] font-bold text-blue-600 mt-8">Lapor</span>
            </a>

            <a href="{{ route('logbook.history') }}" wire:navigate 
               class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('logbook.history') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
                <x-heroicon-o-clock class="w-6 h-6 {{ request()->routeIs('logbook.history') ? 'fill-current' : '' }}" />
                <span class="text-[10px] font-bold">Riwayat</span>
            </a>

        </div>
    </nav>

    @livewireScripts
</body>
</html>