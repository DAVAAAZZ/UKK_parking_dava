<x-layouts.app :tittle="__('Tambah Kendaraan')">
    {{-- Anti-Background Guard --}}
    <style>
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }
        /* Style khusus untuk plat nomor agar kapital otomatis */
        .plate-input { text-transform: uppercase; letter-spacing: 0.1em; }
    </style>

    {{-- Layer Dasar Putih --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-screen pb-20">
        <div class="absolute inset-0 -z-10 bg-white"></div>

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-8 gap-4 border-b border-slate-50">
            <div>    
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Registrasi</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900">Tambah <span class="text-blue-600">Kendaraan</span></h1>
                <p class="mt-2 text-xs text-slate-400 font-bold italic">
                    Pendaftaran unit baru ke dalam sistem database parkir.
                </p>
            </div>
            <div class="flex">
                <a href="{{ route('admin.kendaraan.index') }}" wire:navigate
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-slate-400 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 text-[11px] font-black rounded-xl transition-all uppercase tracking-widest border border-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
{{-- Alert Container --}}
<div class="mt-6">
    @if (session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl">
            <p class="text-xs font-black text-emerald-700 uppercase tracking-widest">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-2xl">
            <p class="text-xs font-black text-red-700 uppercase tracking-widest">{{ session('error') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded-2xl">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li class="text-[10px] font-bold text-amber-700 uppercase">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
        {{-- Form Card --}}
        <div class="mt-10 bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 p-8 sm:p-12">
            <form action="{{ route('admin.kendaraan.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                    
                    {{-- Plat Nomor --}}
                    <div class="space-y-3 md:col-span-2">
                        <label for="plat_nomor" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Plat Nomor <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h10a2 2 0 012 2v2a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM5 13a2 2 0 012-2h10a2 2 0 012 2v6a2 2 0 01-2 2H7a2 2 0 01-2-2v-6z"/></svg>
                            </div>
                            <input type="text" name="plat_nomor" id="plat_nomor" value="{{ old('plat_nomor') }}"
                                   placeholder="B 1234 ABC"
                                   class="w-full pl-14 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-black text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all plate-input" />
                        </div>
                        @error('plat_nomor')
                            <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div class="space-y-3">
                        <label for="jenis_kendaraan" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Jenis Unit <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <select name="jenis_kendaraan" id="jenis_kendaraan" 
                                    class="w-full pl-5 pr-12 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>Pilih Jenis...</option>
                                <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="lainnya" {{ old('jenis_kendaraan') == 'lainnya' ? 'selected' : '' }}>Lainnya(Truk/Bus)</option>
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Warna --}}
                    <div class="space-y-3">
                        <label for="warna" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Warna Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="warna" id="warna" value="{{ old('warna') }}"
                               placeholder="Contoh: Hitam Jawir"
                               class="w-full px-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" />
                    </div>

                    {{-- Pemilik --}}
                    <div class="space-y-3 md:col-span-2">
                        <label for="pemilik" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Nama Pemilik <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <input type="text" name="pemilik" id="pemilik" value="{{ old('pemilik') }}"
                                   placeholder="Nama lengkap sesuai STNK"
                                   class="w-full pl-14 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" />
                        </div>
                    </div>
                </div>

                {{-- Hidden User ID --}}
                <input type="hidden" name="id_user" value="{{ Auth::user()->id }}">

                {{-- Footer Actions --}}
                <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-slate-50 pt-10">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Validasi Aktif</p>
                    </div>

                    <button type="submit" 
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-100 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Data Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>