<x-layouts.app :tittle="__('Log Aktivitas')">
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
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1"></p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Log <span class="text-blue-600">Aktivitas</span>
                </h1>
                <div class="mt-2 flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase tracking-tight">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                        Live Monitoring
                    </span>
                    <span class="text-[11px] text-slate-400 font-bold italic">
                        Terakhir diperbarui: {{ now()->format('H:i') }} WIB
                    </span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-white border-l-4 border-blue-600 rounded-xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 animate-in fade-in slide-in-from-top-2 duration-500">
                <p class="text-sm font-bold text-slate-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Tabel Log dengan Visual yang Lebih Tajam --}}
        <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest w-16 text-center">No</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">User</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Aktivitas</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Waktu</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($data as $index => $log)
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-6 text-center font-bold text-slate-300 text-sm">
                                    {{ str_pad($data->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="h-11 w-11 rounded-[14px] bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white shadow-lg shadow-blue-100 group-hover:scale-110 transition-transform">
                                            <span class="text-sm font-black">{{ strtoupper(substr($log->user->name, 0, 1)) }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-900 leading-none group-hover:text-blue-600 transition-colors uppercase italic tracking-tighter">
                                                {{ $log->user->name }}
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase mt-1.5 tracking-widest">
                                                {{ $log->user->role ?? 'User' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-50 text-slate-700 border border-slate-100 group-hover:border-blue-100 group-hover:bg-white transition-all">
                                        <span class="text-xs font-bold leading-tight">{{ $log->aktivitas }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900 italic">
                                            {{ \Carbon\Carbon::parse($log->waktu_aktivitas)->format('d.m.Y') }}
                                        </span>
                                        <span class="text-[11px] font-bold text-blue-600/60 mt-0.5 tracking-tighter uppercase">
                                            {{ \Carbon\Carbon::parse($log->waktu_aktivitas)->format('H:i:s') }} WIB
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center justify-center">
                                        <form id="delete-form-{{ $log->id }}" action="{{ route('admin.log-aktivitas.destroy', $log) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $log->id }}')" 
                                                    class="h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-300 hover:text-red-500 hover:border-red-100 hover:bg-red-50 hover:shadow-sm transition-all duration-200">
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-24 w-24 bg-slate-50 rounded-[40%] flex items-center justify-center mb-6">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <h3 class="text-slate-900 font-black text-xl tracking-tight">System Halted.</h3>
                                        <p class="text-slate-400 text-sm font-medium mt-1">Belum ada jejak audit yang terekam dalam database.</p>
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
        function confirmDelete(id) {
            Swal.fire({
                title: '<span class="font-black text-slate-900 text-xl tracking-tight uppercase">Hapus Rekaman Log?</span>',
                html: '<p class="text-sm font-medium text-slate-500">Tindakan ini akan menghapus jejak audit secara permanen dari sistem.</p>',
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