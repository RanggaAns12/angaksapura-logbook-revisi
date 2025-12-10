<div class="min-h-screen space-y-8" 
     x-data="{ 
        activeTab: 'general',
        showToast: false 
     }"
     x-on:setting-saved.window="showToast = true; setTimeout(() => showToast = false, 3000)">

    {{-- CUSTOM CSS --}}
    <style>
        .stagger-enter { opacity: 0; transform: translateY(10px); animation: fadeInUp 0.4s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .glass-panel { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .focus-ring-glow:focus-within { box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); border-color: #3b82f6; }
    </style>

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-slate-800 w-2 h-8 rounded-full"></span>
                Pengaturan Sistem
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Konfigurasi global aplikasi dan parameter operasional.</p>
        </div>
    </div>

    {{-- TOAST NOTIFICATION --}}
    <div x-show="showToast" style="display: none;"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 border-l-4 border-emerald-500">
        <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-400" />
        <span class="text-sm font-bold">Perubahan berhasil disimpan.</span>
    </div>

    {{-- CONTENT LAYOUT --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- SIDEBAR NAVIGATION --}}
        <div class="lg:col-span-3 space-y-3 stagger-enter" style="animation-delay: 100ms">
            
            <button @click="activeTab = 'general'" 
                    :class="activeTab === 'general' ? 'bg-white shadow-md ring-1 ring-slate-200' : 'hover:bg-white/60 hover:text-slate-800 text-slate-500'"
                    class="w-full text-left px-4 py-3.5 rounded-2xl font-bold text-sm transition-all flex items-center gap-3 group">
                <div :class="activeTab === 'general' ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-white group-hover:text-blue-600'" 
                     class="p-2 rounded-xl transition-colors shadow-sm">
                    <x-heroicon-o-computer-desktop class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <span class="block" :class="activeTab === 'general' ? 'text-slate-900' : ''">Umum</span>
                    <span class="text-[10px] font-medium opacity-60">Identitas Aplikasi</span>
                </div>
                <x-heroicon-m-chevron-right class="w-4 h-4 opacity-30" />
            </button>

            <button @click="activeTab = 'operational'" 
                    :class="activeTab === 'operational' ? 'bg-white shadow-md ring-1 ring-slate-200' : 'hover:bg-white/60 hover:text-slate-800 text-slate-500'"
                    class="w-full text-left px-4 py-3.5 rounded-2xl font-bold text-sm transition-all flex items-center gap-3 group">
                <div :class="activeTab === 'operational' ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-white group-hover:text-amber-500'" 
                     class="p-2 rounded-xl transition-colors shadow-sm">
                    <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <span class="block" :class="activeTab === 'operational' ? 'text-slate-900' : ''">Operasional</span>
                    <span class="text-[10px] font-medium opacity-60">Aturan & Logbook</span>
                </div>
                <x-heroicon-m-chevron-right class="w-4 h-4 opacity-30" />
            </button>

            <button @click="activeTab = 'system'" 
                    :class="activeTab === 'system' ? 'bg-white shadow-md ring-1 ring-slate-200' : 'hover:bg-white/60 hover:text-slate-800 text-slate-500'"
                    class="w-full text-left px-4 py-3.5 rounded-2xl font-bold text-sm transition-all flex items-center gap-3 group">
                <div :class="activeTab === 'system' ? 'bg-rose-500 text-white' : 'bg-slate-200 text-slate-500 group-hover:bg-white group-hover:text-rose-500'" 
                     class="p-2 rounded-xl transition-colors shadow-sm">
                    <x-heroicon-o-shield-check class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <span class="block" :class="activeTab === 'system' ? 'text-slate-900' : ''">Keamanan</span>
                    <span class="text-[10px] font-medium opacity-60">Maintenance Mode</span>
                </div>
                <x-heroicon-m-chevron-right class="w-4 h-4 opacity-30" />
            </button>

        </div>

        {{-- FORM CONTENT --}}
        <div class="lg:col-span-9">
            
            {{-- PANEL: GENERAL --}}
            <div x-show="activeTab === 'general'" class="glass-panel p-8 rounded-3xl shadow-sm space-y-8 stagger-enter" style="animation-delay: 200ms">
                <div class="border-b border-slate-100 pb-5">
                    <h2 class="text-xl font-extrabold text-slate-900">Identitas Aplikasi</h2>
                    <p class="text-sm text-slate-500 mt-1">Pengaturan nama dan branding yang tampil di sistem.</p>
                </div>

                @if(isset($groupedSettings['general']))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($groupedSettings['general'] as $setting)
                        <div class="group {{ strlen($setting->value) > 30 ? 'md:col-span-2' : '' }}">
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">{{ $setting->label }}</label>
                            
                            {{-- Premium Input Wrapper --}}
                            <div class="relative focus-ring-glow rounded-xl transition-all duration-300">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    {{-- Dynamic Icon Logic from Component --}}
                                    @php $icon = $this->getIconForKey($setting->key); @endphp
                                    @if($icon == 'identification') <x-heroicon-o-identification class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                                    @elseif($icon == 'envelope') <x-heroicon-o-envelope class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                                    @else <x-heroicon-o-pencil-square class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                                    @endif
                                </div>
                                <input type="text" 
                                       wire:change="updateSetting('{{ $setting->key }}', $event.target.value)"
                                       value="{{ $setting->value }}"
                                       class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:outline-none focus:bg-white transition-all placeholder-slate-300">
                                
                                {{-- Loading Spinner --}}
                                <div class="absolute right-4 top-3.5" wire:loading wire:target="updateSetting('{{ $setting->key }}')">
                                    <x-heroicon-o-arrow-path class="w-5 h-5 text-blue-500 animate-spin" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </div>
                @endif
            </div>

            {{-- PANEL: OPERATIONAL --}}
            <div x-show="activeTab === 'operational'" class="glass-panel p-8 rounded-3xl shadow-sm space-y-6 stagger-enter" style="animation-delay: 200ms" x-cloak>
                <div class="border-b border-slate-100 pb-5">
                    <h2 class="text-xl font-extrabold text-slate-900">Konfigurasi Operasional</h2>
                    <p class="text-sm text-slate-500 mt-1">Parameter teknis untuk input laporan harian.</p>
                </div>

                @if(isset($groupedSettings['operational']))
                    @foreach($groupedSettings['operational'] as $setting)
                        <div class="flex items-center justify-between p-5 bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-amber-300 hover:shadow-md transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl group-hover:scale-110 transition-transform">
                                    {{-- PERBAIKAN: Mengganti ikon toggle yang tidak ada --}}
                                    @if($setting->type == 'boolean') <x-heroicon-o-check-circle class="w-6 h-6" />
                                    @else <x-heroicon-o-adjustments-horizontal class="w-6 h-6" />
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm">{{ $setting->label }}</h4>
                                    <p class="text-[10px] text-slate-400 mt-0.5 font-mono">key: {{ $setting->key }}</p>
                                </div>
                            </div>

                            @if($setting->type === 'boolean')
                                {{-- Premium Toggle --}}
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" 
                                           {{ $setting->value == '1' ? 'checked' : '' }}
                                           wire:change="updateSetting('{{ $setting->key }}', $event.target.checked ? '1' : '0')">
                                    <div class="w-14 h-8 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-amber-500 shadow-inner transition-colors"></div>
                                </label>
                            @else
                                {{-- Number Input --}}
                                <div class="relative w-28">
                                    <input type="number" 
                                           wire:change="updateSetting('{{ $setting->key }}', $event.target.value)"
                                           value="{{ $setting->value }}"
                                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-center font-bold text-slate-800 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all">
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- PANEL: SYSTEM --}}
            <div x-show="activeTab === 'system'" class="glass-panel p-8 rounded-3xl shadow-sm space-y-6 stagger-enter" style="animation-delay: 200ms" x-cloak>
                <div class="border-b border-slate-100 pb-5">
                    <h2 class="text-xl font-extrabold text-slate-900">Keamanan Sistem</h2>
                    <p class="text-sm text-slate-500 mt-1">Kontrol akses darurat dan mode pemeliharaan.</p>
                </div>

                @if(isset($groupedSettings['system']))
                    @foreach($groupedSettings['system'] as $setting)
                        <div class="bg-rose-50 border border-rose-100 p-6 rounded-2xl flex items-center justify-between transition-all hover:shadow-lg hover:shadow-rose-100">
                            <div class="flex items-center gap-5">
                                <div class="bg-white p-3 rounded-xl text-rose-600 shadow-sm border border-rose-100">
                                    <x-heroicon-o-exclamation-triangle class="w-6 h-6" />
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $setting->label }}</h4>
                                    <p class="text-xs text-rose-600 mt-1 font-medium bg-rose-100 px-2 py-0.5 rounded-md w-fit">
                                        Perhatian: Pengaturan Sensitif
                                    </p>
                                </div>
                            </div>
                            
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" 
                                       {{ $setting->value == '1' ? 'checked' : '' }}
                                       wire:change="updateSetting('{{ $setting->key }}', $event.target.checked ? '1' : '0')">
                                <div class="w-14 h-8 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-rose-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-rose-600 shadow-inner"></div>
                            </label>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</div>