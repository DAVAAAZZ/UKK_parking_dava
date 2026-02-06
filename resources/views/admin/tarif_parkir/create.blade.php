<x-layouts.app :tittle="__('Tambah Tarif Parkir')">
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
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Step 01: Konfigurasi Harga</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900">Tambah <span class="text-blue-600">Tarif</span></h1>
                <p class="mt-2 text-xs text-slate-400 font-bold italic">
                    Tentukan unit biaya parkir berdasarkan kategori kendaraan.
                </p>
            </div>
            <div class="flex">
                <a href="{{ route('admin.tarif-parkir.index') }}" wire:navigate
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-slate-400 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 text-[11px] font-black rounded-xl transition-all uppercase tracking-widest border border-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Batal & Kembali
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="mt-10 bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 p-8 sm:p-12">
            <form action="{{route('admin.tarif-parkir.store')}}" method="POST" id="pricingForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    
                    {{-- Select Jenis Kendaraan --}}
                    <div class="space-y-4">
                        <label for="jenis_kendaraan" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Kategori Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <select name="jenis_kendaraan" id="jenis_kendaraan" 
                                    class="w-full pl-5 pr-12 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori...</option>
                                <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="lainnya" {{ old('jenis_kendaraan') == 'lainnya' ? 'selected' : '' }}>Lainnya(Truk/Bus)</option>
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        @error('jenis_kendaraan')
                            <p class="text-[10px] font-bold text-red-500 mt-2 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Tarif --}}
                    <div class="space-y-4">
                        <label for="tarif_display" class="inline-block text-[11px] font-black text-slate-900 uppercase tracking-widest ml-1">
                            Tarif Unit / Jam <span class="text-red-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-sm font-black text-blue-600 group-focus-within:scale-110 transition-transform">
                                Rp
                            </div>
                            <input type="text" 
                                   id="tarif_display"
                                   placeholder="0"
                                   class="w-full pl-12 pr-5 py-4 border-2 border-slate-50 rounded-2xl bg-slate-50/50 text-sm font-black text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" />
                            
                            {{-- Hidden input for original numeric value --}}
                            <input type="hidden" name="tarif_perjam" id="tarif_perjam" value="{{ old('tarif_perjam') }}">
                        </div>
                        @error('tarif_perjam')
                            <p class="text-[10px] font-bold text-red-500 mt-2 uppercase tracking-tight ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-16 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-slate-50 pt-10">
                    <div class="flex items-center gap-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-[10px] font-bold uppercase tracking-widest italic">Data akan langsung aktif setelah disimpan.</p>
                    </div>

                    <button type="submit" 
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-100 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Skema Tarif
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script untuk Currency Formatter --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const displayInput = document.getElementById('tarif_display');
            const hiddenInput = document.getElementById('tarif_perjam');

            function formatNumber(n) {
                return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            displayInput.addEventListener('input', function(e) {
                let value = e.target.value;
                let cleanValue = value.replace(/\D/g, "");
                
                // Update display with dots
                e.target.value = formatNumber(cleanValue);
                
                // Update hidden input with pure numbers
                hiddenInput.value = cleanValue;
            });

            // Initialize if old value exists
            if(hiddenInput.value) {
                displayInput.value = formatNumber(hiddenInput.value);
            }
        });
    </script>
</x-layouts.app>