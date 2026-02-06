<x-layouts.app :title="__('Tambah Area Parkir')">
    <style>
        /* Memaksa background utama menjadi putih bersih */
        body, #app, [data-flux-container], main {
            background-color: white !important;
        }

        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.05);
        }

        .input-field {
            border: 1px solid #cbd5e1 !important;
            transition: all 0.2s ease;
        }

        .input-field:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
        }
    </style>

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end py-6 gap-4 border-b border-slate-100 mb-8">
        <div>
            <span class="text-blue-600 font-black tracking-[0.2em] uppercase text-[10px]">Manajemen Data</span>
            <flux:heading size="xl" class="text-slate-900 font-black tracking-tight text-3xl">
                Tambah <span class="text-blue-600">Area Parkir</span>
            </flux:heading>
            <p class="mt-1 text-sm text-slate-500 font-medium">
                Alokasikan kapasitas slot untuk lokasi parkir baru Anda.
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.area-parkir.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 text-slate-600 hover:bg-slate-100 text-xs font-black uppercase tracking-widest rounded-xl transition-all border border-slate-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- Form Section --}}
    <div class="max-w-3xl mx-auto">
        <div class="form-card rounded-[2rem] p-8 md:p-10">
            <form action="{{ route('admin.area-parkir.store') }}" method="POST">
                @csrf
                <div class="space-y-8">
                    {{-- Nama Area --}}
                    <div>
                        <label for="nama_area" class="block text-xs font-black text-slate-700 uppercase tracking-widest mb-3">
                            Nama Area <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative group">
                            <input type="text" 
                                   name="nama_area" 
                                   id="nama_area"
                                   value="{{ old('nama_area') }}"
                                   placeholder="Contoh: Land of D"
                                   class="input-field w-full px-5 py-4 rounded-2xl bg-white text-slate-900 font-bold placeholder:text-slate-400 placeholder:font-medium focus:outline-none" />
                        </div>
                        @error('nama_area')
                            <p class="mt-2 text-xs font-bold text-red-500 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Kapasitas --}}
                    <div>
                        <label for="kapasitas" class="block text-xs font-black text-slate-700 uppercase tracking-widest mb-3">
                            Total Kapasitas Slot <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="kapasitas" 
                                   id="kapasitas"
                                   min="0"
                                   value="{{ old('kapasitas') }}"
                                   placeholder="0"
                                   class="input-field w-full px-5 py-4 rounded-2xl bg-white text-slate-900 font-black text-xl placeholder:text-slate-300 focus:outline-none" />
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                Unit Kendaraan
                            </div>
                        </div>
                        @error('kapasitas')
                            <p class="mt-2 text-xs font-bold text-red-500 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-4 mt-12 pt-8 border-t border-slate-100">
                    <a href="{{ route('admin.area-parkir.index') }}" 
                       class="px-8 py-4 text-xs font-black text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] text-center transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-blue-200 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Area
                    </button>
                </div>
            </form>
        </div>

        {{-- Info Box --}}
        <div class="mt-8 p-6 bg-blue-50 rounded-3xl border border-blue-100 flex items-start gap-4">
            <div class="p-2 bg-blue-600 text-white rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-xs font-black text-blue-900 uppercase tracking-widest mb-1">Informasi</h4>
                <p class="text-[11px] text-blue-700 font-medium leading-relaxed">
                    Pastikan kapasitas yang diinput sesuai dengan jumlah fisik slot yang tersedia di lapangan untuk akurasi data monitoring real-time.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>