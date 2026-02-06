<x-layouts.app :tittle="__('Area Parkir')">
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
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1 px-1">Infrastruktur</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Area <span class="text-blue-600">Parkir</span>
                </h1>
                <div class="mt-2 flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-tight">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2 animate-pulse"></span>
                        Kapasitas
                    </span>
                    <span class="text-[11px] text-slate-400 font-bold italic">
                        Pantau okupansi lahan parkir secara langsung.
                    </span>
                </div>
            </div>
            
            <div>
                <a href="{{ route('admin.area-parkir.create') }}" wire:navigate
                   class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black rounded-2xl shadow-xl shadow-blue-100 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah Area
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-white border-l-4 border-emerald-500 rounded-xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 animate-in fade-in slide-in-from-top-2 duration-500">
                <p class="text-sm font-bold text-slate-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Table Container --}}
        <div class="bg-white rounded-[32px] shadow-[0_8px_40px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden mt-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest w-20 text-center">No</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Detail Area</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Total Slot</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Status Okupansi</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($data as $index => $area)
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-8 py-7 text-center font-bold text-slate-300 text-sm">
                                    {{ str_pad($data->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-blue-600 group-hover:bg-white group-hover:shadow-md transition-all">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors uppercase italic tracking-tighter">
                                                {{ $area->nama_area }}
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest">ID Log: #{{ $area->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    <span class="inline-block px-4 py-1.5 bg-slate-100 group-hover:bg-white text-slate-900 text-[11px] font-black rounded-full border border-slate-200 transition-colors">
                                        {{ $area->kapasitas }} SLOTS
                                    </span>
                                </td>
                                <td class="px-8 py-7">
                                    @php
                                        $persen = ($area->terisi / $area->kapasitas) * 100;
                                        $barColor = $persen > 85 ? 'bg-red-500' : ($persen > 50 ? 'bg-orange-400' : 'bg-blue-600');
                                        $textColor = $persen > 85 ? 'text-red-500' : 'text-slate-900';
                                    @endphp
                                    <div class="flex flex-col gap-2 min-w-[120px]">
                                        <div class="flex justify-between items-end">
                                            <span class="text-[10px] font-black {{ $textColor }} uppercase tracking-tighter">
                                                {{ $area->terisi }} Terisi
                                            </span>
                                            <span class="text-[10px] font-black text-slate-400">
                                                {{ number_format($persen, 0) }}%
                                            </span>
                                        </div>
                                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden p-[2px] border border-slate-200/50">
                                            <div class="{{ $barColor }} h-full rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(0,0,0,0.1)]" 
                                                 style="width: {{ $persen }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.area-parkir.edit', $area) }}" 
                                           class="h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-300 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200" title="Edit Area">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form id="delete-form-{{ $area->id }}" action="{{ route('admin.area-parkir.destroy', $area) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $area->id }}', '{{ $area->nama_area }}')" 
                                                    class="h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-300 hover:text-red-500 hover:bg-red-50 transition-all duration-200" title="Hapus Area">
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-20 w-20 bg-slate-50 rounded-[30%] flex items-center justify-center mb-6 border border-slate-100">
                                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        </div>
                                        <h3 class="text-slate-900 font-black text-xl tracking-tight uppercase">No Areas Defined</h3>
                                        <p class="text-slate-400 text-sm font-medium mt-1">Belum ada konfigurasi area parkir yang dibuat.</p>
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
        function confirmDelete(id, name) {
            Swal.fire({
                title: '<span class="font-black text-slate-900 text-xl tracking-tight uppercase px-4">Hapus Area Parkir?</span>',
                html: '<p class="text-sm font-medium text-slate-500">Menghapus <b>' + name + '</b> akan menghilangkan semua data kapasitas terkait secara permanen.</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb', 
                cancelButtonColor: '#f8fafc',
                confirmButtonText: '<span class="font-black px-4 uppercase text-xs">Konfirmasi Hapus</span>',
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