<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Angkasapura Logbook' }}</title>

    <!-- 1. Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- 2. Styles (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- 3. LIVEWIRE STYLES (WAJIB) -->
    @livewireStyles

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Menyembunyikan elemen Alpine sebelum dimuat agar tidak berkedip */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased text-gray-900 bg-white">
    
    <!-- Slot Utama (Tempat Login Muncul) -->
    {{ $slot }}

    <!-- 4. LIVEWIRE SCRIPTS (SANGAT PENTING: Agar tombol berfungsi) -->
    @livewireScripts

    <!-- Stack Scripts (Untuk GSAP animasi) -->
    @stack('scripts')
    
</body>
</html>