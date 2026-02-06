<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkirKu — Sistem Parkir Modern</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body id="home" class="bg-white text-slate-900 selection:bg-blue-100 selection:text-blue-700">

    <nav class="sticky top-0 z-50 glass border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2 text-2xl font-black tracking-tighter text-blue-600">
                <i class="ph-fill ph-car text-3xl"></i>
                <span>ParkirKu</span>
            </div>
            
            {{-- Menu Navigasi dengan Tombol Home Baru --}}
            <div class="hidden md:flex gap-8 text-sm font-bold uppercase tracking-widest">
                <a href="#home" class="text-black-600 hover:text-blue-700 transition-colors flex items-center gap-1">
                    <i class="ph-bold ph-house"></i> Home
                </a>
                <a href="#fitur" class="hover:text-blue-600 transition-colors">Fitur</a>
                <a href="#harga" class="hover:text-blue-600 transition-colors">Harga</a>
                <a href="#bantuan" class="hover:text-blue-600 transition-colors">Bantuan</a>
            </div>

            <div class="flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2.5 bg-blue-600 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all active:scale-95">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-5 py-2.5 bg-slate-900 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-800 transition-all active:scale-95">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="relative overflow-hidden pt-10 pb-20 md:pt-20 md:pb-32">
        <div class="absolute top-0 right-0 -z-10 w-[500px] h-[500px] bg-blue-50 rounded-full blur-3xl opacity-50 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 -z-10 w-[300px] h-[300px] bg-indigo-50 rounded-full blur-3xl opacity-50 -translate-x-1/2 translate-y-1/2"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div class="text-center md:text-left">
                <span class="inline-block px-4 py-1.5 mb-6 text-[10px] font-black uppercase tracking-[0.2em] bg-blue-50 text-blue-600 rounded-full">
                    Sistem Parkir V2.0
                </span>
                <h1 class="text-5xl md:text-7xl font-black leading-[1.1] mb-8 tracking-tight">
                    Kelola Parkir <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">
                        Tanpa Antrean.
                    </span>
                </h1>
                <p class="text-lg text-slate-500 font-medium leading-relaxed mb-10 max-w-lg mx-auto md:mx-0">
                    Sistem otomatisasi parkir real-time untuk efisiensi bisnismu. Pantau transaksi dan kapasitas dalam satu genggaman.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('login') }}"
                        class="px-8 py-4 bg-blue-600 text-white font-black rounded-2xl hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all hover:-translate-y-1 active:scale-95 text-center">
                        Mulai Sekarang
                    </a>
                    <a href="#fitur"
                        class="px-8 py-4 bg-white border-2 border-slate-100 text-slate-600 font-black rounded-2xl hover:bg-slate-50 transition-all text-center">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <div class="relative group">
                <div class="absolute -top-6 -left-6 z-10 glass p-4 rounded-2xl shadow-xl animate-float">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                            <i class="ph-bold ph-trend-up"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Pemasukan Hari ini</p>
                            <p class="text-sm font-black">+Rp 520.000</p>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[40px] shadow-2xl transition-transform duration-500 group-hover:scale-[1.02]">
                    <img src="{{ asset('images/imegg.png') }}" alt="Dashboard Preview" 
                         class="w-full h-full object-cover aspect-[4/3] bg-blue-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/20 to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-3xl md:text-4xl font-black mb-16 uppercase italic">Keunggulan ParkirKu</h3>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="group p-10 bg-white rounded-[32px] border border-slate-100 hover:border-blue-200 transition-all hover:shadow-2xl hover:shadow-blue-100 text-left">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <i class="ph-fill ph-chart-pie-slice text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black mb-4 uppercase tracking-tight">Analisa Real-Time</h4>
                    <p class="text-slate-400 font-medium leading-relaxed text-sm">
                        Data statistik kendaraan masuk dan keluar diperbarui setiap detik tanpa perlu refresh halaman.
                    </p>
                </div>

                <div class="group p-10 bg-white rounded-[32px] border border-slate-100 hover:border-blue-200 transition-all hover:shadow-2xl hover:shadow-blue-100 text-left">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                        <i class="ph-fill ph-shield-check text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black mb-4 uppercase tracking-tight">Keamanan Data</h4>
                    <p class="text-slate-400 font-medium leading-relaxed text-sm">
                        Seluruh data transaksi dan plat nomor terenkripsi dengan aman di server cloud kami.
                    </p>
                </div>

                <div class="group p-10 bg-white rounded-[32px] border border-slate-100 hover:border-blue-200 transition-all hover:shadow-2xl hover:shadow-blue-100 text-left">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <i class="ph-fill ph-calculator text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-black mb-4 uppercase tracking-tight">Tarif Otomatis</h4>
                    <p class="text-slate-400 font-medium leading-relaxed text-sm">
                        Perhitungan biaya berdasarkan jenis kendaraan dan durasi secara presisi hingga satuan detik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="harga" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h3 class="text-3xl md:text-4xl font-black italic tracking-tighter uppercase">Tarif Flat Parkir</h3>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="group relative p-10 bg-slate-900 rounded-[40px] transition-all hover:-translate-y-2 duration-500 shadow-2xl shadow-blue-100">
                    <div class="flex justify-between items-start mb-12">
                        <div class="w-16 h-16 bg-slate-100 text-slate-900 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="ph-fill ph-car"></i>
                        </div>
                        <span class="px-4 py-1 bg-white/10 text-white text-[10px] font-black uppercase tracking-widest rounded-full">Mobil</span>
                    </div>
                    <h4 class="text-white text-xl font-black uppercase tracking-widest mb-2">Kendaraan Roda 4</h4>
                    <div class="flex items-baseline gap-1 mt-6">
                        <span class="text-blue-400 text-lg font-black italic">Rp</span>
                        <span class="text-white text-6xl font-black tracking-tighter">10.000</span>
                    </div>
                    <p class="text-slate-500 text-sm font-bold uppercase mt-2 tracking-[0.2em]">Per Jam</p>
                </div>

                <div class="group relative p-10 bg-white border-4 border-slate-50 rounded-[40px] transition-all hover:-translate-y-2 duration-500 hover:border-blue-100 shadow-xl shadow-slate-100">
                    <div class="flex justify-between items-start mb-12">
                        <div class="w-16 h-16 bg-slate-100 text-slate-900 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="ph-fill ph-moped"></i>
                        </div>
                        <span class="px-4 py-1 bg-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-widest rounded-full">Motor</span>
                    </div>
                    <h4 class="text-slate-900 text-xl font-black uppercase tracking-widest mb-2 text-blue-600">Kendaraan Roda 2</h4>
                    <div class="flex items-baseline gap-1 mt-6">
                        <span class="text-blue-600 text-lg font-black italic">Rp</span>
                        <span class="text-slate-900 text-6xl font-black tracking-tighter">5.000</span>
                    </div>
                    <p class="text-slate-400 text-sm font-bold uppercase mt-2 tracking-[0.2em]">Per Jam</p>
                </div>
            </div>
        </div>
    </section>

    <section id="bantuan" class="py-24 bg-slate-50 border-t border-slate-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-3 px-6 py-2 bg-emerald-50 text-emerald-600 rounded-full mb-8">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                <p class="text-[10px] font-black uppercase tracking-[0.2em]">Support 24/7 Active</p>
            </div>
            <h2 class="text-4xl font-black tracking-tighter mb-6">Butuh Bantuan Teknis?</h2>
            <p class="text-slate-500 font-medium mb-12 max-w-lg mx-auto leading-relaxed">
                Ada kendala dengan sistem parkir atau ingin aktivasi akun? Hubungi kami langsung melalui WhatsApp.
            </p>
            <a href="https://wa.me/6285784922099?text=Halo%20ParkirKu,%20saya%20butuh%20bantuan%20terkait%20sistem." 
               target="_blank"
               class="inline-flex items-center gap-5 px-10 py-6 bg-[#25D366] text-white font-black rounded-[32px] hover:shadow-2xl hover:shadow-emerald-200 transition-all hover:-translate-y-1 active:scale-95 group">
                <i class="ph-fill ph-whatsapp-logo text-4xl"></i>
                <div class="text-left">
                    <p class="text-[10px] uppercase tracking-[0.2em] opacity-80">Klik untuk Chat</p>
                    <p class="text-xl leading-tight tracking-tight uppercase">0857-8492-2099</p>
                </div>
            </a>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-100 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center gap-2 text-xl font-black tracking-tighter text-slate-900">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                        <i class="ph-fill ph-car"></i>
                    </div>
                    <span>ParkirKu</span>
                </div>
                
                <div class="flex gap-8 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <a href="#" class="hover:text-blue-600">Privacy Policy</a>
                    <a href="#" class="hover:text-blue-600">Terms</a>
                </div>

                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    &copy; {{ date('Y') }} ParkirKu. Built by Dava.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>