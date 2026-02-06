<x-layouts.app :title="__('Edit Tarif Parkir')">
    {{-- Style Reset: Mencegah interferensi Dark Mode & Style Bawaan --}}
    <style>
        body, main { background-color: #ffffff !important; }
        input, select { 
            background-color: #ffffff; 
            border-color: #e2e8f0; 
            outline: none;
        }
        input:focus, select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
        }
    </style>

    <div class="relative font-sans max-w-4xl mx-auto">
        
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end py-8 gap-4">
            <div>    
                <div class="flex items-center gap-2 mb-2">
                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em]">Manajemen Keuangan</p>
                </div>
                <flux:heading size="xl" class="font-black tracking-tight text-slate-900 text-3xl">
                    Edit <span class="text-blue-600">Tarif Parkir</span>
                </flux:heading>
                <p class="mt-2 text-sm font-medium text-slate-500">
                    Perbarui skema harga dan jenis kendaraan.
                </p>
            </div>
            
            <a href="{{ route('admin.tarif-parkir.index') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all active:scale-95 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        {{-- Main Form Card --}}
        <div class="mt-2 bg-white rounded-[2.5rem] border border-slate-100 p-8 md:p-12 shadow-[0_20px_40px_-15px_rgba(37,99,235,0.1)]">
            <form action="{{ route('admin.tarif-parkir.update', $tarifParkir) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-10">
                    {{-- Jenis Kendaraan --}}
                    <div class="space-y-3">
                        <label for="jenis_kendaraan" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">
                            Jenis Kendaraan <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <select name="jenis_kendaraan" id="jenis_kendaraan" 
                                    class="w-full py-4 px-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all text-slate-800 font-bold appearance-none cursor-pointer">
                                <option value="">Pilih Jenis Kendaraan</option>
                                <option value="mobil" {{ old('jenis_kendaraan', $tarifParkir->jenis_kendaraan) == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="motor" {{ old('jenis_kendaraan', $tarifParkir->jenis_kendaraan) == 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="lainnya" {{ old('jenis_kendaraan', $tarifParkir->jenis_kendaraan) == 'lainnya' ? 'selected' : '' }}>Lainnya(Truk/Bus)</option>
                            </select>
                            {{-- Custom Arrow Icon --}}
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                        @error('jenis_kendaraan')
                            <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                        @enderror
                        <p class="ml-1 text-[10px] text-slate-400 font-medium">Kategori kendaraan yang dikenakan tarif ini.</p>
                    </div>

                    {{-- Tarif Per Jam --}}
                    <div class="space-y-3">
                        <label for="tarif_perjam" class="block text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">
                            Tarif per Jam (Rp) <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</div>
                            <input type="number" 
                                   name="tarif_perjam" 
                                   id="tarif_perjam"
                                   step="0.01"
                                   min="0"
                                   value="{{ old('tarif_perjam', $tarifParkir->tarif_per_jam) }}"
                                   placeholder="0"
                                   class="w-full py-4 pl-12 pr-5 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 transition-all text-slate-900 text-xl font-black placeholder:text-slate-200" />
                        </div>
                        @error('tarif_perjam')
                            <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                        @enderror
                        <p class="ml-1 text-[10px] text-slate-400 font-medium">Nominal tarif dasar yang dihitung per jam.</p>
                    </div>
                </div>

                {{-- Footer Action --}}
                <div class="flex flex-col md:flex-row items-center justify-between gap-8 mt-16 pt-10 border-t border-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-slate-50 rounded-lg text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                            Update: {{ $tarifParkir->updated_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="flex gap-4 w-full md:w-auto">
                        <a href="{{ route('admin.tarif-parkir.index') }}" 
                           class="w-full md:w-auto px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-500 hover:text-slate-800 text-center transition-colors">
                            Batal
                        </a>
                        <button type="submit" 
                                class="w-full md:w-auto inline-flex justify-center items-center gap-2 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl transition-all shadow-xl shadow-blue-200 active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-[11px] font-black uppercase tracking-[0.2em]">Update Tarif</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>