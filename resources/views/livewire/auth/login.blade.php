<div class="min-h-screen flex w-full bg-white" x-data="{ showPassword: false }">
    
    {{-- BAGIAN KIRI: Full Background Image Saja (Desktop Only) --}}
    {{-- Catatan: bg-blue-900 dan elemen flex-col/center dihapus karena tidak lagi menampung teks --}}
    <div class="hidden lg:block lg:w-1/2 relative overflow-hidden">
        
        {{-- Background Image --}}
        {{-- Pastikan gambar Anda memiliki resolusi tinggi agar tidak pecah --}}
        <div class="absolute inset-0 w-full h-full">
            {{-- GANTI 'images/login-bg.jpg' dengan path gambar background Anda --}}
            <img src="{{ asset('images/login-bg.jpg') }}" 
                 alt="Background Login" 
                 class="w-full h-full object-cover">
        </div>

    </div>

    {{-- BAGIAN KANAN: Form Login --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 lg:p-24 relative bg-white">
        
        {{-- Garis Dekorasi Mobile --}}
        <div class="lg:hidden absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-blue-900 to-blue-600"></div>

        <div class="w-full max-w-[400px] space-y-8 form-container opacity-0 translate-y-10">
            
            {{-- Header Mobile Logo --}}
            <div class="lg:hidden flex justify-center mb-6">
                 <div class="bg-blue-50 p-3 rounded-xl">
                    <x-heroicon-s-paper-airplane class="w-8 h-8 text-blue-900 transform -rotate-45" />
                </div>
            </div>

            {{-- Header Form --}}
            <div class="text-center lg:text-left">
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Selamat Datang</h2>
                <p class="mt-2 text-sm text-gray-500">Silakan masuk untuk mengakses dashboard operasional.</p>
            </div>

            {{-- Global Error Alert --}}
            @error('email')
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg flex items-start gap-3 animate-shake shadow-sm">
                <x-heroicon-s-exclamation-circle class="w-5 h-5 text-red-500 mt-0.5 shrink-0" />
                <div>
                    <h3 class="text-sm font-bold text-red-800">Login Gagal</h3>
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                </div>
            </div>
            @enderror

            {{-- Form Login (PENTING: gunakan .prevent) --}}
            <form class="mt-8 space-y-6" wire:submit.prevent="login">
                
                <div class="space-y-5">
                    
                    {{-- Input Email --}}
                    <div class="group relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <x-heroicon-o-envelope class="h-5 w-5 text-gray-400 group-focus-within:text-blue-600 transition-colors" />
                        </div>
                        <input wire:model="email" id="email" name="email" type="email" required 
                            class="peer w-full pl-11 pr-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all shadow-sm bg-gray-50 focus:bg-white" 
                            placeholder="Email">
                        <label for="email" 
                            class="absolute left-11 -top-2.5 bg-white px-2 text-xs font-medium text-gray-500 transition-all 
                                   peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:bg-transparent
                                   peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-blue-600 peer-focus:bg-white cursor-text rounded">
                            Alamat Email
                        </label>
                    </div>

                    {{-- Input Password --}}
                    <div class="group relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <x-heroicon-o-lock-closed class="h-5 w-5 text-gray-400 group-focus-within:text-blue-600 transition-colors" />
                        </div>
                        
                        <input wire:model="password" id="password" :type="showPassword ? 'text' : 'password'" required 
                            class="peer w-full pl-11 pr-12 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all shadow-sm bg-gray-50 focus:bg-white" 
                            placeholder="Password">
                        
                        <label for="password" 
                            class="absolute left-11 -top-2.5 bg-white px-2 text-xs font-medium text-gray-500 transition-all 
                                   peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:bg-transparent
                                   peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-blue-600 peer-focus:bg-white cursor-text rounded">
                            Kata Sandi
                        </label>

                        {{-- Toggle Show/Hide --}}
                        <button type="button" @click="showPassword = !showPassword" 
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                            <x-heroicon-o-eye x-cloak x-show="!showPassword" class="h-5 w-5" />
                            <x-heroicon-o-eye-slash x-cloak x-show="showPassword" class="h-5 w-5" />
                        </button>
                    </div>

                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input wire:model="remember" id="remember-me" name="remember-me" type="checkbox" 
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-600 cursor-pointer select-none">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-500">Lupa password?</a>
                </div>

                <div>
                    {{-- Tombol dengan Loading State --}}
                    <button type="submit" wire:loading.attr="disabled"
                        class="relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-blue-900 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-900 transition-all duration-300 shadow-lg hover:shadow-blue-900/30 overflow-hidden group">
                        
                        {{-- Efek Kilau --}}
                        <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:animate-shimmer"></div>

                        {{-- Text Normal --}}
                        <span wire:loading.remove class="flex items-center gap-2">
                            MASUK SISTEM
                            <x-heroicon-s-arrow-right class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                        </span>

                        {{-- Loading Spinner --}}
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">
                    &copy; {{ date('Y') }} PT Angsapura. Security & Compliance Protected.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Scripts Animasi GSAP --}}
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    function initAnimations() {
        // Hanya animasi form container, karena intro-element sudah dihapus
        gsap.set(".form-container", { y: 30, opacity: 0 });
        gsap.to(".form-container", {
            y: 0,
            opacity: 1,
            duration: 0.8,
            ease: "power3.out"
        });
    }

    // Jalankan saat load awal
    document.addEventListener('DOMContentLoaded', () => { initAnimations(); });
    
    // Jalankan saat navigasi Livewire (untuk fitur SPA)
    document.addEventListener('livewire:navigated', () => { initAnimations(); });
</script>

<style>
    @keyframes shimmer {
        100% { transform: translateX(100%); }
    }
    .group-hover\:animate-shimmer:hover {
        animation: shimmer 1.5s infinite;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-4px); }
        20%, 40%, 60%, 80% { transform: translateX(4px); }
    }
    .animate-shake {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
    }
</style>
@endpush