<x-layouts.app :title="__('Edit Area Parkir')">
    {{-- Force White Background untuk mencegah error tampilan dark mode --}}
    <style>
        body, main { background-color: #ffffff !important; }
    </style>

    <div class="relative font-sans">
        
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end py-6 gap-4">
            <div>    
                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-1">Manajemen Infrastruktur</p>
                {{-- Heading text diubah ke Slate-900 (Gelap kebiruan) --}}
                <flux:heading size="xl" class="font-black tracking-tighter text-slate-900">
                    Edit <span class="text-blue-600">Area Parkir</span> 
                    {{-- Badge ID diubah menjadi nuansa biru muda --}}
                    <span class="ml-2 text-xs font-bold bg-blue-50 text-blue-600 px-2 py-1 rounded-full border border-blue-100 uppercase tracking-widest">ID:#{{ $data->id }}</span>
                </flux:heading>
                <flux:subheading class="mt-1 font-medium text-slate-500 italic">
                    Konfigurasi kapasitas dan identitas zona parkir sistem.
                </flux:subheading>
            </div>
            
            {{-- Tombol Batal nuansa putih bersih --}}
            <flux:button href="{{ route('admin.area-parkir.index') }}"  icon="arrow-left" size="sm" class="font-bold tracking-widest text-[10px] border border-blue-500 text-white-500 shadow-sm rounded-xl px-4 py-2 hover:bg-white-50 hover:text-blue-600 transition-colors">
                Batal
            </flux:button>
        </div>

        {{-- Card Utama: Pure White & Blue Shadow --}}
        <div class="mt-2 bg-white rounded-[32px] border border-slate-100 p-8 md:p-12 shadow-[0_10px_40px_-10px_rgba(37,99,235,0.1)]">
            <form action="{{ route('admin.area-parkir.update', $data) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                    <div class="space-y-3">
                        {{-- Input Field nuansa Putih/Slate --}}
                        <flux:input 
                            label="NAMA AREA *" 
                            name="nama_area" 
                            icon="map-pin"
                            value="{{ old('nama_area', $data->nama_area) }}" 
                            placeholder="Masukkan nama area"
                            required
                            class="font-semibold py-3 px-4 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-slate-800 placeholder:text-slate-300"
                        />
                    </div>

                    <div class="space-y-3">
                        <flux:input 
                            type="number"
                            label="KAPASITAS (SLOT) *" 
                            name="kapasitas" 
                            icon="users"
                            value="{{ old('kapasitas', $data->kapasitas) }}" 
                            placeholder="0"
                            required
                            class="font-semibold py-3 px-4 bg-white border border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-slate-800 placeholder:text-slate-300"
                        />
                    </div>
                </div>

                <div class="flex flex-col md:flex-row items-center justify-between gap-6 mt-16 pt-8 border-t border-slate-50">
                    <div class="flex items-center gap-4 bg-blue-50 p-4 rounded-2xl border border-blue-100 max-w-md">
                        <flux:icon name="information-circle" class="text-blue-600 w-6 h-6" />
                        <p class="text-[11px] text-blue-800 font-bold uppercase tracking-wider leading-relaxed">
                            Pastikan data kapasitas sesuai dengan marka fisik yang tersedia di lapangan.
                        </p>
                    </div>
                    
                    <flux:button 
                        type="submit" 
                        variant="primary" 
                        icon="check"
                        class="w-full md:w-auto px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white shadow-xl shadow-blue-200 font-black uppercase tracking-[0.2em] text-[11px] rounded-2xl transition-all active:scale-95 border-none"
                    >
                        Simpan Perubahan
                    </flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>