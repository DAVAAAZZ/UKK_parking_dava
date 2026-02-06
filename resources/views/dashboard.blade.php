<x-layouts.app :title="__('Dashboard')">
    {{-- Refined Style with Force-White Background --}}
    <style>
        /* Memaksa background paling belakang menjadi putih bersih */
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }

        .dashboard-container {
            /* Gradient tetap dipertahankan tapi di atas base putih */
            background: 
                radial-gradient(circle at 0% 0%, rgba(59, 130, 246, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(30, 58, 138, 0.05) 0%, transparent 40%),
                #ffffff;
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 40px -10px rgba(31, 38, 135, 0.05);
        }

        .stat-card-blue {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            box-shadow: 0 15px 30px -5px rgba(37, 99, 235, 0.25);
        }

        .date-input-custom {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            font-weight: 700 !important;
        }
    </style>

    {{-- Layer putih absolut untuk menutupi warna hijau dari layout induk --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="dashboard-container -m-6 p-6 transition-all duration-500 relative">
        <div class="space-y-8 max-w-7xl mx-auto">
            
            {{-- Header & Date Filter Section --}}
            <div class="flex flex-col md:flex-row md:justify-between md:items-end py-4 gap-6">
                <div>
                    <span class="text-blue-700 font-black tracking-[0.3em] uppercase text-[10px]">Manajement</span>
                    <flux:heading size="xl" class="text-slate-900 font-black tracking-tight text-4xl">
                        Dashboard <span class="text-blue-600">Smart</span>Parking
                    </flux:heading>
                    <div class="mt-2 flex items-center gap-3">
                        <div class="flex items-center gap-1.5 px-3 py-1 bg-emerald-50 rounded-full border border-emerald-100">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            <span class="text-[10px] font-black text-emerald-700 uppercase">Live Monitoring</span>
                        </div>
                        <p class="text-xs font-bold text-slate-500 tracking-wide">Refreshed: {{ now()->format('H:i') }} WIB</p>
                    </div>
                </div>
                
                {{-- Date Filter --}}
                <div class="glass-card p-2.5 rounded-2xl flex items-center gap-2 border-slate-200">
                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="flex items-center bg-white rounded-xl border border-slate-100 px-2 shadow-sm">
                            <input type="date" name="start_date" value="{{ $startDate ?? now()->format('Y-m-d') }}"
                                class="bg-transparent border-none text-sm font-black text-slate-800 focus:ring-0 cursor-pointer py-2">
                            <span class="text-slate-400 font-bold px-1">to</span>
                            <input type="date" name="end_date" value="{{ $endDate ?? now()->format('Y-m-d') }}"
                                class="bg-transparent border-none text-sm font-black text-slate-800 focus:ring-0 cursor-pointer py-2">
                        </div>
                        <button type="submit" class="p-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all shadow-lg shadow-blue-600/20 active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Aktivitas --}}
                <div class="glass-card rounded-3xl p-6 group hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-center mb-4">
                        <div class="p-3 bg-blue-600 text-white rounded-2xl shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Aktivitas</span>
                    </div>
                    <p class="text-xs font-black text-slate-500 uppercase tracking-tighter">Total Transaksi</p>
                    <h3 class="text-4xl font-black text-slate-900 mt-1 tracking-tighter">{{ number_format($totalTransaksi ?? 0) }}</h3>
                    <div class="mt-5 flex items-center gap-2">
                        <div class="h-1.5 flex-1 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600" style="width: 75%"></div>
                        </div>
                        <span class="text-[10px] font-black text-blue-700">{{ $transaksiMasuk ?? 0 }} IN</span>
                    </div>
                </div>

                {{-- Pendapatan --}}
                <div class="stat-card-blue rounded-3xl p-6 group hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 opacity-10">
                        <svg class="w-32 h-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <p class="text-xs font-black text-blue-100/80 uppercase tracking-widest">Total Pendapatan</p>
                    <h3 class="text-2xl font-black text-white mt-1 tracking-tight">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
                    <div class="mt-8 flex items-center justify-between">
                        <span class="text-[10px] font-black text-blue-100 uppercase">Periode Aktif</span>
                        <div class="bg-white/20 px-2 py-1 rounded-lg backdrop-blur-md">
                            <span class="text-[9px] font-bold text-white uppercase">Validated</span>
                        </div>
                    </div>
                </div>

                {{-- Terparkir --}}
                <div class="glass-card rounded-3xl p-6 group hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-center mb-4">
                        <div class="p-3 bg-indigo-100 text-indigo-700 rounded-2xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Real-time</span>
                    </div>
                    <p class="text-xs font-black text-slate-500 uppercase tracking-tighter">Terparkir Saat Ini</p>
                    <h3 class="text-4xl font-black text-slate-900 mt-1">{{ number_format($totalTerisi ?? 0) }}</h3>
                    <p class="text-[10px] text-indigo-600 font-black mt-4 uppercase">Max: {{ $totalKapasitas ?? 0 }} Slots</p>
                </div>

                {{-- Okupansi --}}
                <div class="glass-card rounded-3xl p-6">
                    @php $percent = ($totalKapasitas ?? 0) > 0 ? min((($totalTerisi ?? 0) / $totalKapasitas) * 100, 100) : 0; @endphp
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-xs font-black text-slate-500 uppercase">Okupansi</p>
                            <h3 class="text-4xl font-black text-slate-900 mt-1">{{ round($percent) }}%</h3>
                        </div>
                        <div class="relative w-14 h-14">
                            <svg class="w-full h-full -rotate-90">
                                <circle cx="28" cy="28" r="24" stroke="currentColor" stroke-width="5" fill="transparent" class="text-slate-100" />
                                <circle cx="28" cy="28" r="24" stroke="currentColor" stroke-width="5" fill="transparent" class="text-blue-600" 
                                    stroke-dasharray="150.7" stroke-dashoffset="{{ 150.7 - (150.7 * $percent) / 100 }}" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 p-2 bg-blue-50 rounded-xl border border-blue-100">
                        <p class="text-[10px] font-black text-blue-700 uppercase text-center tracking-tighter">{{ $kapasitasTersedia ?? 0 }} Slot Tersedia</p>
                    </div>
                </div>
            </div>

            {{-- Main Content Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Live Transactions --}}
                <div class="lg:col-span-2 glass-card rounded-[2rem] overflow-hidden border-slate-200">
                    <div class="px-8 py-6 flex justify-between items-center border-b border-slate-100 bg-white">
                        <h3 class="font-black text-slate-900 uppercase text-sm tracking-widest flex items-center gap-3">
                            <span class="w-3 h-3 bg-blue-600 rounded-full animate-pulse shadow-lg shadow-blue-500/50"></span>
                            Transaksi Live
                        </h3>
                        @if (auth()->user()->role === 'owner')
                        <a href="{{ route('dashboard.cetak-rekap-transaksi', ['start_date' => $startDate ?? '', 'end_date' => $endDate ?? '']) }}"
                            class="text-[11px] font-black text-white bg-slate-900 px-4 py-2 rounded-xl hover:bg-blue-600 transition-all uppercase tracking-widest shadow-lg shadow-slate-900/20">
                            Export Report
                        </a>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-slate-50/80">
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-900 uppercase text-left tracking-widest">Kendaraan</th>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-900 uppercase text-left tracking-widest">Area</th>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-900 uppercase text-left tracking-widest text-center">Status</th>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-900 uppercase text-right tracking-widest">Tarif</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($transaksiTerbaru ?? [] as $transaksi)
                                    <tr class="hover:bg-blue-50/30 transition-all duration-200 group">
                                        <td class="px-8 py-5">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors">{{ $transaksi->kendaraan->plat_nomor ?? 'N/A' }}</span>
                                                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-tight">{{ $transaksi->kendaraan->tipe_kendaraan ?? 'Kendaraan' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="text-[11px] font-black text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                                {{ $transaksi->area->nama_area ?? 'Main Zone' }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase border {{ ($transaksi->status ?? '') == 'masuk' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                                {{ $transaksi->status ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-sm text-slate-900">
                                            {{ ($transaksi->biaya_total ?? 0) > 0 ? 'Rp '.number_format($transaksi->biaya_total,0,',','.') : '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-24 text-center text-slate-400 font-black italic tracking-widest uppercase text-xs">No Recent Activity Found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Side Section --}}
                <div class="space-y-8">
                    <div class="glass-card rounded-[2.5rem] p-8 border-slate-200">
                        <h3 class="font-black text-slate-900 uppercase text-xs tracking-[0.2em] mb-8">Area</h3>
                        <div class="space-y-8">
                            @foreach($statistikArea ?? [] as $area)
                                @php $areaPercent = $area->kapasitas > 0 ? ($area->terisi / $area->kapasitas) * 100 : 0; @endphp
                                <div>
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[11px] font-black text-slate-900 uppercase tracking-tighter">{{ $area->nama_area }}</span>
                                        <span class="text-xs font-black text-blue-700">{{ round($areaPercent) }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden p-0.5">
                                        <div class="bg-blue-600 h-full rounded-full transition-all duration-1000 shadow-[0_0_15px_rgba(37,99,235,0.4)]" 
                                            style="width: {{ $areaPercent }}%"></div>
                                    </div>
                                    <div class="flex justify-between mt-3">
                                        <span class="text-[10px] font-black text-slate-500 uppercase">{{ $area->terisi }} / {{ $area->kapasitas }} SLOTS</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Admin Stats --}}
                    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 shadow-2xl shadow-slate-900/40 relative overflow-hidden group">
                        <h3 class="font-black text-white uppercase text-[11px] tracking-[0.3em] mb-8 opacity-60">Peforma Petugas</h3>
                        <div class="space-y-6">
                            @foreach($statistikPerPetugas ?? [] as $petugas)
                                <div class="flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-xs font-black text-white shadow-lg shadow-blue-600/30">
                                        {{ substr($petugas->user->name ?? 'A', 0, 1) }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-center">
                                            <span class="text-xs font-black text-white uppercase tracking-tighter">{{ $petugas->user->name ?? 'Unknown' }}</span>
                                            <span class="text-[10px] font-black text-blue-400 tracking-widest">{{ $petugas->total_transaksi }} TX</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>