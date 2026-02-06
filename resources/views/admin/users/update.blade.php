<x-layouts.app :tittle="__('Edit User')">
    {{-- Anti-Background Guard --}}
    <style>
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }
    </style>

    {{-- Layer Dasar Putih --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-screen pb-20">
        <div class="absolute inset-0 -z-10 bg-white"></div>

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-8 gap-4 border-b border-slate-50">
            <div>    
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1 px-1">Manajemen Akses Indentitas</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-3">
                    Edit <span class="text-blue-600">Profile</span>
                    <span class="px-3 py-1 bg-slate-100 text-[10px] rounded-full text-slate-400 border border-slate-200 uppercase tracking-tighter">ID: #{{ $user->id }}</span>
                </h1>
                <p class="mt-2 text-xs text-slate-400 font-bold italic">
                    Perbarui informasi akun dan hak akses pengguna di dalam sistem.
                </p>
            </div>
            <div class="flex">
                <a href="{{ route('admin.users.index') }}" wire:navigate
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-slate-400 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 text-[11px] font-black rounded-xl transition-all uppercase tracking-widest border border-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Batal
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="mt-10 bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 p-8 sm:p-12">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                    
                    {{-- Nama Lengkap --}}
                    <div class="space-y-3">
                        <label for="name" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                   class="w-full pl-14 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" />
                        </div>
                        @error('name')
                            <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat Email --}}
                    <div class="space-y-3">
                        <label for="email" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                   class="w-full pl-14 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" />
                        </div>
                        @error('email')
                            <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hak Akses (Role) --}}
                    <div class="space-y-3">
                        <label for="role" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Hak Akses <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <select name="role" id="role" 
                                    class="w-full pl-5 pr-12 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all appearance-none cursor-pointer">
                                <option value="" disabled>Pilih Role...</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                                <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas (Operator)</option>
                                <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>Owner (Viewer)</option>
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        @error('role')
                            <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-3">
                        <div class="flex justify-between items-center ml-1">
                            <label for="password" class="text-[11px] font-black text-slate-900 uppercase tracking-widest">
                                Ganti Password
                            </label>
                            <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest bg-blue-50 px-2 py-0.5 rounded">Opsional</span>
                        </div>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input type="password" name="password" id="password"
                                   placeholder="Kosongkan jika tidak diganti"
                                   class="w-full pl-14 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all placeholder:text-slate-300 placeholder:font-medium" />
                        </div>
                        @error('password')
                            <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Footer Actions --}}
                <div class="mt-16 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-slate-50 pt-10">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-[10px] leading-relaxed font-bold text-slate-400 uppercase tracking-widest max-w-[240px]">Pastikan email pengguna tetap valid untuk keperluan reset password.</p>
                    </div>

                    <button type="submit" 
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-100 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>