<x-layouts.auth>
    <div class="relative min-h-[80vh] flex items-center justify-center overflow-hidden font-['Instrument_Sans']">
        
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-indigo-600/10 rounded-full blur-3xl"></div>

        <div class="relative w-full max-w-md flex flex-col gap-8 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-2xl rounded-[32px] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] p-10 border border-white/20">

            <div class="text-center space-y-2">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-xl shadow-blue-200 transition-transform hover:rotate-12">
                    <span class="text-3xl font-black tracking-tighter">P</span>
                </div>
                
                <h1 class="text-3xl font-black tracking-tighter text-zinc-900 dark:text-white uppercase">
                    Masuk <span class="text-blue-600">ParkirKu</span>
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 font-medium">
                    Selamat datang kembali! Silahkan login ke sistem.
                </p>
            </div>

            <x-auth-session-status class="text-center text-sm font-bold text-emerald-600 bg-emerald-50 py-2 rounded-lg" :status="session('status')" />

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
                @csrf

                <div class="space-y-1">
                    <flux:input
                        name="email"
                        label="Alamat Email"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@parkirku.com"
                        class="font-medium"
                    />
                </div>

                <div class="relative space-y-1">
                    <div class="flex justify-between items-center mb-1">
                        <flux:label>Password</flux:label>
                        @if (Route::has('password.request'))
                            <flux:link
                                class="text-[11px] font-bold text-blue-600 uppercase tracking-wider hover:text-blue-700"
                                :href="route('password.request')"
                                wire:navigate
                            >
                                Lupa password?
                            </flux:link>
                        @endif
                    </div>
                    <flux:input
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        viewable
                    />
                </div>

                <div class="flex items-center justify-between">
                    <flux:checkbox
                        name="remember"
                        label="Ingat sesi saya"
                        :checked="old('remember')"
                        class="text-xs font-semibold text-zinc-600"
                    />
                </div>

                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full py-4 text-sm font-black uppercase tracking-[0.1em] bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all active:scale-[0.98]"
                >
                    Masuk ke Dashboard
                </flux:button>
            </form>

            @if (Route::has('register'))
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 text-center">
                    <p class="text-xs text-zinc-500 font-bold uppercase tracking-widest">
                        Belum punya akun? 
                        <flux:link
                            :href="route('register')"
                            class="text-blue-600 ml-1 hover:underline"
                            wire:navigate
                        >
                            Daftar Sekarang
                        </flux:link>
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-layouts.auth>