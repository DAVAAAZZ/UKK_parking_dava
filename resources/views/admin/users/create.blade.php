<x-layouts.app :tittle="__('Tambah User')">
    {{-- Anti-Background Guard --}}
    <style>
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }
    </style>

    {{-- Layer Dasar Putih --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="space-y-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-screen pb-10">
        {{-- Kontainer Konten Putih --}}
        <div class="absolute inset-0 -z-10 bg-white"></div>

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-6 gap-4">
            <div>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Manajemen Pengguna</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Tambah <span class="text-blue-600">User</span>
                </h1>
                <p class="mt-2 text-xs text-slate-400 font-bold italic flex items-center gap-2">
                    Daftarkan personil baru untuk mengelola sistem.
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('admin.users.index') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-slate-500 hover:text-blue-600 bg-slate-50 hover:bg-blue-50 text-xs font-black rounded-xl transition-all duration-300 uppercase tracking-tighter border border-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 p-8 sm:p-10 relative overflow-hidden">
            {{-- Aksen Dekoratif --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-bl-[100px] -z-0"></div>
            
            <form action="{{ route('admin.users.store') }}" method="POST" class="relative z-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    
                    {{-- Nama --}}
                    <div class="md:col-span-2">
                        <label for="name" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">
                            Nama Lengkap <span class="text-blue-600">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600/20 transition-all placeholder:text-slate-300"
                            placeholder="Contoh: Asep" />
                        @error('name')
                            <p class="mt-2 text-[10px] font-bold text-red-500 uppercase tracking-tighter px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">
                            Alamat Email <span class="text-blue-600">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600/20 transition-all placeholder:text-slate-300"
                            placeholder="alex@company.com" />
                        @error('email')
                            <p class="mt-2 text-[10px] font-bold text-red-500 uppercase tracking-tighter px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">
                            Hak Akses / Role <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <select name="role" id="role" required
                                class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600/20 transition-all appearance-none cursor-pointer">
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Jabatan</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>ADMIN</option>
                                <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>PETUGAS</option>
                                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>OWNER / PEMILIK</option>
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        @error('role')
                            <p class="mt-2 text-[10px] font-bold text-red-500 uppercase tracking-tighter px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="md:col-span-2">
                        <label for="password" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">
                            Password Akun <span class="text-blue-600">*</span>
                        </label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600/20 transition-all placeholder:text-slate-300"
                            placeholder="Minimal 8 karakter unik..." />
                        <p class="mt-2 text-[10px] text-slate-400 font-medium italic px-1">Gunakan kombinasi huruf, angka, dan simbol.</p>
                        @error('password')
                            <p class="mt-2 text-[10px] font-bold text-red-500 uppercase tracking-tighter px-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 mt-12 pt-8 border-t border-slate-50">
                    <button type="reset"
                        class="px-8 py-4 text-slate-400 hover:text-slate-600 text-xs font-black uppercase tracking-widest transition-all">
                        Reset
                    </button>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-200 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Akun Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>