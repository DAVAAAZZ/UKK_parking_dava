<x-layouts.app :tittle="__('Tarif Parkir')">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Anti-Background Guard --}}
    <style>
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }
    </style>

    {{-- Layer Dasar Putih --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="space-y-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-screen pb-10">
        {{-- Kontainer Konten Putih --}}
        <div class="absolute inset-0 -z-10 bg-white"></div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-6">
            <div>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1 px-1">Finansial Setup</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Skema <span class="text-blue-600">Tarif</span>
                </h1>
                <p class="mt-2 text-[11px] text-slate-400 font-bold italic flex items-center gap-2">
                    Konfigurasi biaya parkir per jam berdasarkan kategori kendaraan.
                </p>
            </div>
            
            <div>
                <a href="{{ route('admin.tarif-parkir.create') }}" wire:navigate
                   class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-100 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah Skema
                </a>
            </div>
        </div>

        {{-- Letakkan kode ini untuk menangkap "with('success', ...)" --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl">
                <p class="text-sm font-bold text-emerald-700">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl">
                <p class="text-sm font-bold text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Table Container --}}
        <div class="bg-white rounded-[32px] shadow-[0_8px_40px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden mt-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest w-20 text-center">No</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Kategori Kendaraan</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Biaya / Jam</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($data as $index => $tarif)
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-8 py-7 text-center font-bold text-slate-300 text-sm">
                                    {{ str_pad($data->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-blue-600 group-hover:bg-white group-hover:shadow-md transition-all">
                                            @if(Str::lower($tarif->jenis_kendaraan) == 'mobil')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                            @elseif(Str::lower($tarif->jenis_kendaraan) == 'motor')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.99 7.99 0 0120 13a7.98 7.98 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14l3 3m-3-3l-3-3h1.5"/></svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                            @endif
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors uppercase italic tracking-tighter">
                                                {{ $tarif->jenis_kendaraan }}
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest tracking-widest">Billing Code: TRF-{{ $tarif->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-lg font-black text-slate-900 tracking-tighter">
                                            <span class="text-[10px] text-blue-600 mr-1 uppercase">Rp</span>{{ number_format($tarif->tarif_perjam, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest mt-0.5">Flat Rate / Hour</span>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.tarif-parkir.edit', $tarif->id) }}" 
                                           class="h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-300 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200" title="Edit Tarif">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form id="delete-form-{{ $tarif->id }}" action="{{ route('admin.tarif-parkir.destroy', $tarif->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $tarif->id }}', '{{ $tarif->jenis_kendaraan }}')" 
                                                    class="h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-300 hover:text-red-500 hover:bg-red-50 transition-all duration-200" title="Hapus Tarif">
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-20 w-20 bg-slate-50 rounded-[30%] flex items-center justify-center mb-6 border border-slate-100">
                                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <h3 class="text-slate-900 font-black text-xl tracking-tight uppercase px-4 text-center">No Pricing Found</h3>
                                        <p class="text-slate-400 text-xs font-bold uppercase mt-2 tracking-widest">Segera tentukan tarif untuk memulai operasional.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($data->hasPages())
                <div class="px-8 py-6 bg-white border-t border-slate-50">
                    {{ $data->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function confirmDelete(id, type) {
            Swal.fire({
                title: '<span class="font-black text-slate-900 text-xl tracking-tight uppercase px-4">Hapus Tarif ' + type + '?</span>',
                html: '<p class="text-sm font-medium text-slate-500">Tindakan ini akan mempengaruhi perhitungan biaya parkir untuk jenis kendaraan ini.</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb', 
                cancelButtonColor: '#f8fafc',
                confirmButtonText: '<span class="font-black px-4 uppercase text-xs">Ya, Hapus Tarif</span>',
                cancelButtonText: '<span class="font-black text-slate-400 px-4 uppercase text-xs">Batal</span>',
                background: '#ffffff',
                borderRadius: '24px',
                customClass: {
                    popup: 'rounded-[32px] border border-slate-100 shadow-2xl',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
</x-layouts.app>