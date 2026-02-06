<?php
use Illuminate\Support\Facades\Auth;
use App\Models\AreaParkir;

$user = Auth::user();
$role = $user ? $user->role : null;
$areaParkir = AreaParkir::all();
?>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-slate-50 dark:bg-zinc-950 font-sans antialiased">
    {{-- SIDEBAR: Warna dibuat lebih solid & profesional --}}
    <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">

        <flux:sidebar.header class="flex items-center gap-3 px-4 py-6">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 group">
                <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200 dark:shadow-none transition-transform group-hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h8M6 21h12a2 2 0 002-2V7l-4-4H6a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-xl font-black tracking-tighter text-slate-900 dark:text-white uppercase">Parkirku</span>
            </a>
            <flux:sidebar.collapse class="lg:hidden ms-auto" />
        </flux:sidebar.header>

        <flux:sidebar.nav class="px-2 space-y-1">
            {{-- Bagian Admin --}}
            @if ($role === 'admin')
                <div class="px-3 mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Management</span>
                </div>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>Dashboard</flux:sidebar.item>
                <flux:sidebar.item icon="users" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')" wire:navigate>Users</flux:sidebar.item>
                
                <flux:sidebar.group expandable :expanded="request()->routeIs('admin.area-parkir.*') || request()->routeIs('admin.tarif-parkir.*')" heading="Data Master" icon="server">
                    <flux:sidebar.item icon="map-pin" :href="route('admin.area-parkir.index')" :current="request()->routeIs('admin.area-parkir.*')" wire:navigate>Area Parkir</flux:sidebar.item>
                    <flux:sidebar.item icon="currency-dollar" :href="route('admin.tarif-parkir.index')" :current="request()->routeIs('admin.tarif-parkir.*')" wire:navigate>Tarif Parkir</flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.item icon="truck" :href="route('admin.kendaraan.index')" :current="request()->routeIs('admin.kendaraan.*')" wire:navigate>Kendaraan</flux:sidebar.item>
                <flux:sidebar.item icon="circle-stack" :href="route('admin.log-aktivitas.index')" :current="request()->routeIs('admin.log-aktivitas.*')" wire:navigate>Log Aktivitas</flux:sidebar.item>
            @endif

            {{-- Bagian Petugas: FIX TEXT AREA --}}
            @if ($role === 'petugas')
                <div class="px-3 mb-2 mt-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Petugas Lapangan</span>
                </div>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>Dashboard</flux:sidebar.item>

                <flux:sidebar.group expandable :expanded="request()->routeIs('petugas.transaksi.*')" heading="Area Parkir" icon="map-pin">
                    <div class="space-y-0.5">
                        @forelse ($areaParkir as $area)
                            <flux:sidebar.item 
                                :href="route('petugas.transaksi.index', ['area' => $area->id])"
                                :current="request()->routeIs('petugas.transaksi.index') && request()->query('area') == $area->id" 
                                wire:navigate
                            >
                                {{-- FIX: Pakai truncate dan max-width agar tidak jebol keluar --}}
                                <span class="truncate block max-w-[130px] text-sm font-medium" title="{{ $area->nama_area }}">
                                    {{ $area->nama_area }}
                                </span>
                            </flux:sidebar.item>
                        @empty
                            <p class="text-[10px] p-3 text-slate-400 italic">Belum ada area.</p>
                        @endforelse
                    </div>
                </flux:sidebar.group>
            @endif
        </flux:sidebar.nav>

        <flux:spacer />

        {{-- Versi & Branding --}}
        <div class="px-4 py-4 space-y-1">
            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg bg-slate-50 dark:bg-zinc-800/50 border border-slate-100 dark:border-zinc-800">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter tracking-widest">v1.0 Stable</span>
            </div>
            <x-desktop-user-menu class="hidden lg:block w-full mt-2" :name="auth()->user()->name" />
        </div>
    </flux:sidebar>

    {{-- Header Mobile --}}
    <flux:header class="lg:hidden border-b border-slate-100 bg-white/80 backdrop-blur-md">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:spacer />
        <x-desktop-user-menu :name="auth()->user()->name" />
    </flux:header>

    {{-- Konten Utama: Ditambahkan flux:main agar layout tidak jatuh/rusak --}}
    <flux:main>
        <div class="px-4 py-6 md:px-8">
            {{ $slot }}
        </div>
    </flux:main>

    @fluxScripts
</body>
</html>