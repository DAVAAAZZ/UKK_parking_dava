<x-layouts.app :tittle="__('Data User')">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Script CSS untuk memaksa semua background layout induk menjadi putih --}}
    <style>
        body, #app, [data-flux-container], main {
            background-color: white !important;
            background-image: none !important;
        }
    </style>

    {{-- Layer putih absolut paling belakang --}}
    <div class="fixed inset-0 -z-20 bg-white"></div>

    <div class="space-y-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-screen pb-10">
        {{-- Background konten putih mutlak --}}
        <div class="absolute inset-0 -z-10 bg-white"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-6">
            <div>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Manajemen Akses</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
                    Data <span class="text-blue-600">User</span>
                </h1>
                <p class="mt-2 text-xs text-slate-500 font-medium flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                    Kelola akses dan hak pengguna dalam sistem.
                </p>
            </div>
            
            <div>
                <a href="{{ route('admin.users.create') }}" wire:navigate.hover
                   class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black rounded-2xl shadow-lg shadow-blue-200 transition-all duration-300 hover:-translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah User
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-white border-l-4 border-emerald-500 rounded-xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 animate-in fade-in duration-500">
                <p class="text-sm font-bold text-slate-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Tabel dengan desain Glass-Clean (Putih Bersih) --}}
        <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest w-16 text-center">No</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Nama & Email</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Role</th>
                            <th class="px-6 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($users as $index => $user)
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-6 text-center font-bold text-slate-400 text-sm">
                                    {{ str_pad($users->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors uppercase leading-none">
                                            {{ $user->name }}
                                        </span>
                                        <span class="text-[11px] font-bold text-slate-400 mt-1 tracking-tighter">
                                            {{ $user->email }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    @php
                                        $roleStyles = $user->role === 'admin' 
                                            ? 'bg-blue-50 text-blue-700 border-blue-100' 
                                            : ($user->role === 'owner' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-100 text-slate-600 border-slate-200');
                                    @endphp
                                    <span class="inline-flex items-center px-4 py-1.5 {{ $roleStyles }} text-[10px] font-black uppercase rounded-lg border shadow-sm">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" wire:navigate.hover
                                           class="h-9 w-9 flex items-center justify-center rounded-xl border border-slate-100 text-blue-600 hover:bg-blue-600 hover:text-white hover:shadow-lg hover:shadow-blue-200 transition-all duration-200" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')" 
                                                    class="h-9 w-9 flex items-center justify-center rounded-xl border border-slate-100 text-slate-400 hover:text-red-500 hover:border-red-100 hover:bg-red-50 transition-all duration-200" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-20 w-20 bg-slate-50 rounded-[30%] flex items-center justify-center mb-4">
                                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        </div>
                                        <h3 class="text-slate-900 font-black text-lg">Tidak Ada Data</h3>
                                        <p class="text-slate-400 text-sm font-medium">Belum ada user yang terdaftar dalam sistem.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            Swal.fire({
                title: '<span class="font-black text-slate-900 text-xl">Hapus Akses User?</span>',
                html: '<p class="text-sm font-medium text-slate-500">Akses login untuk <span class="text-blue-600 font-bold">' + name + '</span> akan dicabut selamanya.</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb', 
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: '<span class="font-bold px-4">Ya, Hapus!</span>',
                cancelButtonText: '<span class="font-bold text-slate-600 px-4">Batal</span>',
                background: '#ffffff',
                borderRadius: '24px',
                customClass: {
                    popup: 'rounded-[32px] border-none shadow-2xl',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
</x-layouts.app>