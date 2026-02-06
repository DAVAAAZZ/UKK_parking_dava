<x-layouts.app :title="__('Edit Kendaraan')">
    {{-- Style Reset: Mencegah background gelap/tabrakan style --}}
    <style>
        body, main { background-color: #ffffff !important; }
        /* Memastikan input terlihat bersih */
        input, select, textarea { 
            background-color: #ffffff; 
            border-color: #e2e8f0; 
        }
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
        }
    </style>

    <div class="relative font-sans max-w-5xl mx-auto">
        
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end py-8 gap-4">
            <div>    
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em]">Sistem Database</p>
                </div>
                <flux:heading size="xl" class="font-black tracking-tight text-slate-900 text-3xl">
                    Edit <span class="text-blue-600">Kendaraan</span> 
                    <span class="ml-2 text-[10px] align-middle font-black bg-blue-50 text-blue-600 px-3 py-1 rounded-lg border border-blue-100 uppercase tracking-widest">
                        ID: {{ $data->id }}
                    </span>
                </flux:heading>
                <flux:subheading class="mt-2 font-medium text-slate-500">
                    Perbarui informasi detail data kendaraan dalam sistem database.
                </flux:subheading>
            </div>
            
            <flux:button href="{{ route('admin.kendaraan.index') }}" variant="ghost" size="sm" class="font-bold uppercase tracking-widest text-[10px] border border-slate-200 text-slate-500 shadow-sm rounded-xl px-6 py-3 hover:bg-slate-50 hover:text-blue-600 transition-all active:scale-95">
                <flux:icon name="arrow-left" class="w-4 h-4 mr-2" />
                Batal
            </flux:button>
        </div>

        {{-- Main Form Card --}}
        <div class="mt-2 bg-white rounded-[2.5rem] border border-slate-100 p-8 md:p-12 shadow-[0_20px_40px_-15px_rgba(37,99,235,0.1)]">
            <form action="{{ route('admin.kendaraan.update', $data) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                    {{-- Plat Nomor --}}
                    <div class="space-y-3">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Plat Nomor</label>
                        <flux:input 
                            name="plat_nomor" 
                            icon="identification"
                            value="{{ old('plat_nomor', $data->plat_nomor) }}" 
                            placeholder="B 1234 ABC"
                            required
                            class="font-black text-xl py-4 px-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all uppercase text-slate-800 tracking-wide"
                        />
                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div class="space-y-3">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Jenis Kendaraan</label>
                        <flux:select name="jenis_kendaraan" icon="truck" required class="font-semibold py-4 px-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all text-slate-800">
                            <option value="mobil" {{ old('jenis_kendaraan', $data->jenis_kendaraan) == 'mobil' ? 'selected' : '' }}>Mobil (Roda 4)</option>
                            <option value="motor" {{ old('jenis_kendaraan', $data->jenis_kendaraan) == 'motor' ? 'selected' : '' }}>Motor (Roda 2)</option>
                            <option value="lainnya" {{ old('jenis_kendaraan', $data->jenis_kendaraan) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </flux:select>
                    </div>

                    {{-- Warna Kendaraan --}}
                    <div class="space-y-3">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Warna Fisik</label>
                        <flux:input 
                            name="warna" 
                            icon="paint-brush"
                            value="{{ old('warna', $data->warna) }}" 
                            placeholder="Misal: Hitam Metalik"
                            required
                            class="font-semibold py-4 px-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all text-slate-800 placeholder:text-slate-300"
                        />
                    </div>

                    {{-- Nama Pemilik --}}
                    <div class="space-y-3">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Pemilik (Sesuai STNK)</label>
                        <flux:input 
                            name="pemilik" 
                            icon="user"
                            value="{{ old('pemilik', $data->pemilik) }}" 
                            placeholder="Nama Lengkap"
                            required
                            class="font-semibold py-4 px-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all text-slate-800 placeholder:text-slate-300"
                        />
                    </div>
                </div>

                {{-- Hidden Inputs --}}
                <input type="hidden" name="id_user" value="{{ $data->id_user ?? Auth::user()->id }}">

                {{-- Footer Action --}}
                <div class="flex flex-col md:flex-row items-center justify-between gap-8 mt-16 pt-10 border-t border-slate-50">
                    <div class="flex items-start gap-4 bg-blue-50/50 p-5 rounded-2xl border border-blue-100 max-w-md">
                        <div class="mt-1">
                            <flux:icon name="shield-check" class="text-blue-600 w-5 h-5" />
                        </div>
                        <p class="text-[11px] text-blue-800 font-bold uppercase tracking-wide leading-relaxed">
                            Data kendaraan diverifikasi otomatis oleh sistem identifikasi parkir.
                        </p>
                    </div>
                    
                    <flux:button 
                        type="submit" 
                        variant="primary" 
                        class="w-full md:w-auto px-12 py-5 bg-blue-600 hover:bg-blue-700 shadow-xl shadow-blue-200 text-white font-black uppercase tracking-[0.2em] text-[11px] rounded-2xl transition-all active:scale-95 border-none"
                    >
                        <flux:icon name="check" class="w-4 h-4 mr-2" />
                        Simpan Perubahan
                    </flux:button>
                </div>
            </form>
        </div>

        <p class="mt-10 mb-6 text-center text-[10px] text-slate-300 font-black uppercase tracking-[0.3em]">
             Terakhir diperbarui: {{ $data->updated_at->format('d M Y H:i') }}
        </p>
    </div>
</x-layouts.app>