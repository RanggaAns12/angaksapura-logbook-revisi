<div class="min-h-screen space-y-6" x-data="{ showToast: true }">

    {{-- CUSTOM CSS --}}
    <style>
        .stagger-enter { opacity: 0; transform: translateY(10px); animation: fadeInUp 0.4s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 animate-enter">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="bg-blue-600 w-2 h-8 rounded-full"></span>
                Data Pegawai
            </h1>
            <p class="text-slate-500 mt-1 font-medium ml-4">Kelola akses user, jabatan, dan status kepegawaian.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto glass-panel p-2 rounded-2xl shadow-sm">
            <div class="relative w-full sm:w-64 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-heroicon-o-magnifying-glass class="h-5 w-5 text-slate-400 group-focus-within:text-blue-600 transition-colors" />
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" 
                       class="w-full pl-10 pr-4 py-2.5 bg-transparent border border-transparent rounded-xl text-sm focus:bg-white focus:border-slate-200 focus:ring-2 focus:ring-blue-500 transition-all placeholder-slate-400 font-medium"
                       placeholder="Cari Nama, NIP...">
            </div>

            <button wire:click="create" class="w-full sm:w-auto bg-slate-900 hover:bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 hover:shadow-blue-600/30 transition-all flex items-center justify-center gap-2">
                <x-heroicon-s-plus class="w-5 h-5" />
                <span>Tambah Pegawai</span>
            </button>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border-l-4 border-green-500">
            <x-heroicon-s-check-circle class="w-5 h-5 text-green-400" />
            <span class="font-medium text-sm">{{ session('message') }}</span>
        </div>
    @endif

    {{-- TABLE CONTENT --}}
    <div class="relative">
        <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Identitas</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Jabatan & Dept</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Role</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider">Status</th>
                        <th class="px-6 py-5 font-bold text-slate-700 uppercase text-xs tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $index => $user)
                    <tr class="hover:bg-blue-50/30 transition-colors duration-200 group stagger-enter" style="animation-delay: {{ $index * 50 }}ms">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-xs font-bold shadow-md">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-400 font-mono">{{ $user->email }}</p>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        <x-heroicon-m-identification class="w-3 h-3 text-slate-400" />
                                        <span class="text-[10px] text-slate-500 font-medium">{{ $user->nip }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">{{ $user->position }}</p>
                            <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                                <x-heroicon-m-building-office-2 class="w-3 h-3" />
                                {{ $user->department->name ?? 'Belum ada Dept' }}
                            </p>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->role === 'admin')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                    <x-heroicon-s-shield-check class="w-3 h-3" /> Admin
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    <x-heroicon-s-user class="w-3 h-3" /> Staff
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="toggleStatus({{ $user->id }})" 
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-200' }}">
                                <span class="translate-x-1 inline-block h-4 w-4 transform rounded-full bg-white transition-transform {{ $user->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="edit({{ $user->id }})" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                </button>
                                @if(auth()->id() !== $user->id)
                                    <button wire:click="confirmDelete({{ $user->id }})" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Hapus">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Tidak ada data pegawai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- MOBILE CARD VIEW --}}
        <div class="md:hidden grid grid-cols-1 gap-4">
            @forelse($users as $index => $user)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 stagger-enter relative overflow-hidden" 
                 style="animation-delay: {{ $index * 100 }}ms">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></div>
                <div class="flex items-center gap-4 mb-4 pl-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $user->name }}</h4>
                        <p class="text-xs text-slate-500">{{ $user->position }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mb-4 pl-3">
                    <div class="bg-slate-50 p-2 rounded-lg">
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Role</p>
                        <p class="text-xs font-semibold text-slate-700">{{ ucfirst($user->role) }}</p>
                    </div>
                    <div class="bg-slate-50 p-2 rounded-lg">
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Dept</p>
                        <p class="text-xs font-semibold text-slate-700 truncate">{{ $user->department->name ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-3 pl-3">
                    <button wire:click="toggleStatus({{ $user->id }})" class="text-xs font-bold {{ $user->is_active ? 'text-emerald-600 bg-emerald-50' : 'text-slate-500 bg-slate-100' }} px-3 py-1.5 rounded-lg">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </button>
                    <button wire:click="edit({{ $user->id }})" class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg">Edit</button>
                </div>
            </div>
            @empty
            <div class="text-center py-10 text-slate-400">Tidak ada data.</div>
            @endforelse
        </div>

        @if($users->hasPages())
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- MODAL CREATE / EDIT --}}
    @if($isModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity"
         x-data x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all scale-100"
             @click.away="$wire.closeModal()">
            
            {{-- Modal Header --}}
            <div class="bg-white/80 backdrop-blur px-6 py-5 border-b border-slate-100 flex justify-between items-center sticky top-0 z-20">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $userId ? 'Edit Pegawai' : 'Tambah Pegawai Baru' }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi form di bawah untuk mengelola data pegawai.</p>
                </div>
                <button wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                    <x-heroicon-o-x-mark class="w-6 h-6" />
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar bg-white">
                
                {{-- INFO PRIBADI --}}
                <div class="mb-8">
                    <h4 class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-5 flex items-center gap-2 border-b border-blue-50 pb-2">
                        <x-heroicon-s-user class="w-4 h-4" /> Informasi Pribadi
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama --}}
                        <div class="col-span-2 md:col-span-1 group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Nama Lengkap</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-user class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <input wire:model="name" type="text" placeholder="Masukkan nama lengkap..." 
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder:text-slate-400">
                            </div>
                            @error('name') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        
                        {{-- NIP --}}
                        <div class="col-span-2 md:col-span-1 group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">NIP (Nomor Induk)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-identification class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <input wire:model="nip" type="text" placeholder="Contoh: 12345678" 
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold font-mono text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder:text-slate-400">
                            </div>
                            @error('nip') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-span-2 group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Alamat Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-envelope class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <input wire:model="email" type="email" placeholder="pegawai@angsapura.co.id" 
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder:text-slate-400">
                            </div>
                            @error('email') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- DETAIL PEKERJAAN --}}
                <div class="mb-6">
                    <h4 class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-5 flex items-center gap-2 border-b border-blue-50 pb-2">
                        <x-heroicon-s-briefcase class="w-4 h-4" /> Detail Pekerjaan
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Jabatan --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Jabatan / Posisi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-briefcase class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <input wire:model="position" type="text" placeholder="Contoh: Staff IT" 
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder:text-slate-400">
                            </div>
                            @error('position') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        {{-- Departemen --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Departemen</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-building-office-2 class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <select wire:model="department_id" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none cursor-pointer">
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-500">
                                    <x-heroicon-m-chevron-down class="w-4 h-4" />
                                </div>
                            </div>
                            @error('department_id') <span class="text-rose-500 text-xs mt-1 block font-medium">Wajib dipilih.</span> @enderror
                        </div>

                        {{-- Role --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Role Akses</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer relative">
                                    <input type="radio" wire:model="role" value="staff" class="peer sr-only">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center transition-all peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 hover:bg-white hover:border-slate-300">
                                        <span class="block text-xs font-bold">STAFF</span>
                                    </div>
                                    <div class="absolute top-1/2 right-3 -translate-y-1/2 text-blue-600 opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <x-heroicon-s-check-circle class="w-4 h-4" />
                                    </div>
                                </label>
                                <label class="cursor-pointer relative">
                                    <input type="radio" wire:model="role" value="admin" class="peer sr-only">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center transition-all peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-700 hover:bg-white hover:border-slate-300">
                                        <span class="block text-xs font-bold">ADMIN</span>
                                    </div>
                                    <div class="absolute top-1/2 right-3 -translate-y-1/2 text-purple-600 opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <x-heroicon-s-check-circle class="w-4 h-4" />
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">
                                Password {{ $userId ? '(Opsional)' : '(Wajib)' }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <x-heroicon-o-lock-closed class="h-5 w-5 text-slate-400 transition-colors group-focus-within:text-blue-600" />
                                </div>
                                <input wire:model="password" type="password" placeholder="******" 
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder:text-slate-400">
                            </div>
                            @error('password') <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section: Status Account --}}
                <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 flex items-center justify-between group hover:border-blue-200 transition-colors">
                    <div class="flex gap-3 items-center">
                        <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                            <x-heroicon-o-power class="w-5 h-5" />
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-slate-800">Status Akun Aktif</h5>
                            <p class="text-xs text-slate-500">Nonaktifkan untuk memblokir akses login.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                        <div class="w-12 h-7 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end gap-3 sticky bottom-0 z-20">
                <button wire:click="closeModal" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-white hover:border-slate-400 transition-all shadow-sm">
                    Batal
                </button>
                <button wire:click="store" wire:loading.attr="disabled" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-600/20 transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="store">{{ $userId ? 'Simpan Perubahan' : 'Buat Akun' }}</span>
                    <span wire:loading wire:target="store" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL DELETE CONFIRM --}}
    @if($isDeleteModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-data x-transition>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center transform scale-100 transition-transform duration-300">
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-rose-100 animate-bounce">
                <x-heroicon-o-exclamation-triangle class="w-8 h-8" />
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Hapus Pegawai Ini?</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">
                Data yang dihapus tidak dapat dikembalikan. Laporan terkait mungkin akan kehilangan referensi.
            </p>
            
            <div class="grid grid-cols-2 gap-3">
                <button wire:click="closeModal" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">
                    Batalkan
                </button>
                <button wire:click="delete" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 text-white font-bold text-sm hover:bg-rose-700 shadow-lg shadow-rose-600/20 transition-all">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
    @endif

</div>