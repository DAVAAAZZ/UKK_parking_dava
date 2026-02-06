<x-layouts.app :title="__('Kendaraan Masuk')">
    <style>
        /* Memaksa background utama menjadi putih bersih */
        body, main { background-color: #ffffff !important; }

        .form-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.05), 0 8px 10px -6px rgba(59, 130, 246, 0.05);
        }

        .custom-select, .custom-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.5em 1.5em;
            transition: all 0.2s ease;
        }
    </style>

    <div class="font-sans antialiased text-slate-600">
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end py-8 gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                    <span class="text-[11px] font-black text-blue-600 uppercase tracking-[0.3em]">Entry Point</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">
                    Check-In <span class="text-blue-600">Kendaraan</span>
                </h1>
                <p class="text-slate-500 text-sm mt-2 font-medium">
                    Input data registrasi kendaraan yang memasuki area parkir.
                </p>
            </div>

            <div>
                <a href="{{ route('petugas.transaksi.index') }}" 
                   class="group inline-flex items-center gap-3 px-6 py-3 bg-slate-50 text-slate-600 hover:bg-slate-100 text-[11px] font-black uppercase tracking-widest rounded-2xl transition-all border border-slate-200">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Log
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="max-w-4xl">
            <div class="form-card rounded-[2.5rem] p-8 md:p-12">
                <form action="{{ route('petugas.transaksi.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        
                        {{-- Sisi Kiri: Pilihan Utama --}}
                        <div class="space-y-8">
                            <div>
                                <label for="id_kendaraan" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    Identitas Kendaraan
                                </label>
                                <div class="relative">
                                    <select name="id_kendaraan" id="id_kendaraan" required
                                            class="custom-select w-full px-6 py-4 border border-slate-200 rounded-2xl bg-slate-50/50 text-slate-900 font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 focus:bg-white outline-none">
                                        <option value="">Cari Plat Nomor...</option>
                                        @foreach($kendaraans as $kendaraan)
                                            <option value="{{ $kendaraan->id }}" {{ old('id_kendaraan') == $kendaraan->id ? 'selected' : '' }}>
                                                {{ $kendaraan->plat_nomor }} — {{ ucfirst($kendaraan->jenis_kendaraan) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('id_kendaraan')
                                    <p class="mt-2 text-[11px] font-bold text-red-500 uppercase tracking-tight">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="id_tarif" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    Kategori & Tarif
                                </label>
                                <div class="relative">
                                    <select name="id_tarif" id="id_tarif" required
                                            class="custom-select w-full px-6 py-4 border border-slate-200 rounded-2xl bg-slate-50/50 text-slate-900 font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 focus:bg-white outline-none">
                                        <option value="">Tentukan Jenis Tarif...</option>
                                        @foreach($tarifs as $tarif)
                                            <option value="{{ $tarif->id }}" {{ old('id_tarif') == $tarif->id ? 'selected' : '' }}>
                                                {{ ucfirst($tarif->jenis_kendaraan) }} — Rp {{ number_format($tarif->tarif_perjam, 0, ',', '.') }}/jam
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('id_tarif')
                                    <p class="mt-2 text-[11px] font-bold text-red-500 uppercase tracking-tight">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Sisi Kanan: Lokasi --}}
                        <div class="space-y-8">
                            <div>
                                <label for="id_area" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    Penempatan Area
                                </label>
                                <div class="relative">
                                    <select name="id_area" id="id_area" required
                                            class="custom-select w-full px-6 py-4 border border-slate-200 rounded-2xl bg-slate-50/50 text-slate-900 font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 focus:bg-white outline-none">
                                        <option value="">Pilih Area Parkir...</option>
                                        @foreach($areas as $area)
                                            @php $isFull = $area->terisi >= $area->kapasitas; @endphp
                                            <option value="{{ $area->id }}" {{ old('id_area') == $area->id ? 'selected' : '' }} {{ $isFull ? 'disabled' : '' }}>
                                                {{ $area->nama_area }} ({{ $area->terisi }}/{{ $area->kapasitas }} Slot) {{ $isFull ? '— FULL' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('id_area')
                                    <p class="mt-2 text-[11px] font-bold text-red-500 uppercase tracking-tight">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Info Box --}}
                            <div class="bg-blue-50 rounded-3xl p-6 border border-blue-100/50">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="p-1.5 bg-blue-600 rounded-lg text-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <span class="text-[10px] font-black text-blue-900 uppercase tracking-widest">Sistem Otomatis</span>
                                </div>
                                <p class="text-xs text-blue-700 font-medium leading-relaxed">
                                    Waktu masuk akan dicatat secara otomatis saat Anda menekan tombol simpan. Pastikan data plat nomor sudah sesuai.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end items-center gap-6 mt-12 pt-10 border-t border-slate-100">
                        
                        <button type="submit" 
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-12 py-4 bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-blue-200 active:scale-95 border border-blue-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Konfirmasi Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>