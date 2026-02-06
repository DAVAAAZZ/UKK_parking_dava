<x-layouts.app :title="__('Transaksi')">
    {{-- Style Reset untuk memastikan background putih bersih --}}
    <style>
        body, main { background-color: #ffffff !important; }
    </style>

    <div class="font-sans antialiased text-slate-600">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-end py-10 gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-6 h-0.5 bg-blue-600 rounded-full"></span>
                    <span class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em]">Operasional Dashboard</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">
                    Log <span class="text-blue-600">Transaksi</span>
                </h1>
                <p class="text-slate-500 text-sm mt-2 font-medium">
                    Monitor area dan pendapatan parkir secara real-time.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('petugas.transaksi.create', ['id_area' => request()->query('area')]) }}" 
                   class="group flex items-center gap-3 bg-blue-600 hover:bg-blue-700 text-white pl-5 pr-6 py-3.5 rounded-2xl shadow-xl shadow-blue-100 transition-all active:scale-95 border border-blue-500">
                    <div class="bg-blue-500/50 p-1 rounded-lg group-hover:bg-blue-500 transition-colors">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-[0.15em]">Input Kendaraan</span>
                </a>
            </div>
        </div>

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="mb-8 p-4 bg-blue-50 border border-blue-100 text-blue-800 rounded-2xl flex items-center gap-4 animate-fade-in shadow-sm">
                <div class="bg-blue-600 p-1.5 rounded-full text-white shadow-md shadow-blue-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-blue-400 uppercase tracking-wider">Berhasil</p>
                    <p class="text-sm font-bold">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Table Card --}}
        <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-6 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">ID</th>
                            <th class="px-6 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kendaraan</th>
                            <th class="px-6 py-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Area</th>
                            <th class="px-6 py-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Tagihan</th>
                            <th class="px-6 py-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Status</th>
                            <th class="px-6 py-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transaksis as $index => $transaksi)
                        <tr class="group hover:bg-blue-50/40 transition-colors duration-200">
                            {{-- ID --}}
                            <td class="px-6 py-5 text-xs font-bold text-slate-300 font-mono">
                                #{{ str_pad($transaksis->firstItem() + $index, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            
                            {{-- Info Kendaraan --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-white border border-slate-100 text-blue-600 flex items-center justify-center font-black text-lg shadow-sm group-hover:border-blue-200 group-hover:scale-105 transition-all">
                                        {{ substr($transaksi->kendaraan->plat_nomor, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-base font-black text-slate-800 tracking-tight uppercase group-hover:text-blue-700 transition-colors">
                                            {{ $transaksi->kendaraan->plat_nomor }}
                                        </span>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50 px-2 py-0.5 rounded-md border border-slate-100">
                                                {{ $transaksi->kendaraan->jenis_kendaraan }}
                                            </span>
                                            <span class="text-[10px] font-medium text-slate-400 capitalize">
                                                {{ $transaksi->kendaraan->warna }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Lokasi --}}
                            <td class="px-6 py-5 text-center">
                                <div class="inline-block px-4 py-2 rounded-xl border border-slate-100 text-slate-500 text-[10px] font-bold uppercase tracking-wide bg-slate-50">
                                    {{ $transaksi->area->nama_area ?? '-' }}
                                </div>
                            </td>
                            
                            {{-- Durasi & Biaya --}}
                            <td class="px-6 py-5 text-center">
                                @if ($transaksi->status == 'keluar')
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-blue-900">
                                            Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">
                                            {{ $transaksi->durasi_jam }} Jam
                                        </span>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center gap-1">
                                        <div class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></div>
                                        <span class="text-[9px] font-bold text-slate-400 italic">
                                            Masuk: {{ $transaksi->waktu_masuk->format('H:i') }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-5 text-center">
                                @if($transaksi->status == 'masuk')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-[9px] font-black uppercase tracking-widest border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-500 text-[9px] font-black uppercase tracking-widest border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Keluar
                                    </span>
                                @endif
                            </td>

                            {{-- Opsi --}}
                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="flex justify-end items-center gap-3">
                                    @if ($transaksi->status == 'masuk')
                                        <form action="{{ route('petugas.transaksi.update', $transaksi->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button type="submit" 
                                                class="bg-blue-600 text-white hover:bg-blue-700 border border-transparent font-bold uppercase text-[9px] tracking-widest px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95"
                                                onclick="return confirm('Proses Check-out kendaraan ini?')">
                                                Checkout
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('petugas.transaksi.cetak-struk', $transaksi->id) }}" target="_blank" 
                                           class="group/btn relative flex items-center justify-center w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[9px] py-1 px-2 rounded opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none">Struk</span>
                                        </a>
                                    @endif

                                    <form action="{{ route('petugas.transaksi.destroy', $transaksi->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="group/del p-2 text-slate-300 hover:text-red-500 transition-colors" onclick="return confirm('Hapus data transaksi ini?')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="bg-slate-50 p-4 rounded-full mb-3">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <p class="text-slate-400 font-bold uppercase tracking-[0.2em] text-xs">Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transaksis->hasPages())
                <div class="px-8 py-6 bg-white border-t border-slate-50">
                    {{ $transaksis->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>