<x-layouts.app :tittle="__('Data Kendaraan')">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Penambahan class bg-white dan min-w-full untuk memastikan background menutup seluruh area --}}
    <div class="bg-white min-h-screen space-y-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative pb-10">
        
        {{-- Overlay Putih Mutlak untuk menutupi warna hijau dari layout induk --}}
        <div class="fixed inset-0 -z-20 bg-white"></div>
        
        {{-- Aksen abu-abu sangat muda agar tetap ada dimensi (opsional, bisa dihapus jika ingin putih polos) --}}
        <div class="absolute inset-0 -z-10 bg-[#FBFCFD]"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-6">
            <div>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Sistem Database</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Data <span class="text-blue-600">Kendaraan</span>
                </h1>
                <p class="mt-2 text-xs text-slate-500 font-medium flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                    Manajemen database kendaraan yang terdaftar dalam sistem.
                </p>
            </div>
            
            <div>
                <a href="{{ route('admin.kendaraan.create') }}" wire:navigate.hover
                   class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black rounded-2xl shadow-lg shadow-blue-200 transition-all duration-300 hover:-translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kendaraan
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-white border-l-4 border-emerald-500 rounded-xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] animate-in fade-in duration-500 border border-slate-100">
                <p class="text-sm font-bold text-slate-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Tabel dengan bayangan yang lebih lembut di atas background putih --}}
        <div class="bg-white rounded-[24px] shadow-[0_8px_40px_rgb(0,0,0,0.06)] border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest w-16 text-center">No</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Identitas</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Spesifikasi</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Pemilik</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($data as $index => $kendaraan)
                            <tr class="group hover:bg-blue-50/40 transition-all duration-200">
                                <td class="px-6 py-6 text-center font-bold text-slate-400 text-sm">
                                    {{ str_pad($data->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-6">
                                    <span class="inline-flex items-center px-4 py-1.5 bg-slate-900 text-white text-xs font-black tracking-widest rounded-lg border-b-4 border-slate-700 uppercase shadow-md">
                                        {{ $kendaraan->plat_nomor }}
                                    </span>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900 uppercase leading-none">
                                            {{ $kendaraan->jenis_kendaraan }}
                                        </span>
                                        <span class="text-[11px] font-bold text-blue-600 uppercase mt-1 tracking-tighter">
                                            Warna: {{ $kendaraan->warna }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 rounded-full bg-slate-300"></div>
                                        <span class="text-sm font-bold text-slate-700">
                                            {{ $kendaraan->pemilik }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.kendaraan.edit', $kendaraan) }}" wire:navigate.hover
                                           class="h-9 w-9 flex items-center justify-center rounded-xl border border-slate-100 text-blue-600 hover:bg-blue-600 hover:text-white hover:shadow-lg hover:shadow-blue-200 transition-all duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form id="delete-form-{{ $kendaraan->id }}" action="{{ route('admin.kendaraan.destroy', $kendaraan) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $kendaraan->id }}', '{{ $kendaraan->plat_nomor }}')" 
                                                    class="h-9 w-9 flex items-center justify-center rounded-xl border border-slate-100 text-slate-400 hover:text-red-500 hover:border-red-100 hover:bg-red-50 transition-all duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            {{-- State Kosong --}}
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Script CSS Tambahan untuk memaksa warna background pada layout induk --}}
    <style>
        /* Menimpa warna background gelap/hijau dari Flux UI atau layout app */
        body, #app, [data-flux-container], main {
            background-color: white !important;
        }
    </style>

    <script>
        // SweetAlert config tetap sama
    </script>
</x-layouts.app>