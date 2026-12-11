<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Smart AI for F&B</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        /* Design tokens — dark command-center theme (glassmorphism) */
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .hero-pattern { background-image: radial-gradient(rgba(34,197,94,.28) 1px, transparent 1px); background-size: 26px 26px; opacity: .18; }
        .glass { background: rgba(27,35,54,.6); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,.12); }
        .glass-soft { background: rgba(255,255,255,.06); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,.1); }
        a:focus-visible, button:focus-visible { outline: 2px solid #22C55E; outline-offset: 2px; border-radius: 8px; }
        @keyframes float-slow { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-10px, 15px); } }
        .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) {
            .animate-float-slow, [class*="animate-"] { animation: none !important; transition-duration: 1ms !important; }
        }
    </style>
</head>
<body class="font-sans text-slate-100 antialiased bg-[#0F172A]">
    <nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="scrolled ? 'bg-white/90 backdrop-blur-xl border-b border-emerald-500/20' : 'bg-emerald-900/90'"
         class="fixed top-0 w-full z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="#" class="flex items-center gap-3 group">
                    <x-application-logo class="h-10 w-auto group-hover:scale-110 transition-transform duration-300" />
                    <span :class="scrolled ? 'text-emerald-950' : 'text-white'" class="text-2xl font-black tracking-tighter transition-colors">Laris<span class="text-amber-400">AI</span></span>
                </a>

                <div class="hidden md:flex items-center gap-10">
                    <a href="#" :class="scrolled ? 'text-slate-600 hover:text-emerald-600' : 'text-slate-300/70 hover:text-white'" class="text-xs font-bold uppercase tracking-widest transition-colors">Beranda</a>
                    <a href="#fitur" :class="scrolled ? 'text-slate-600 hover:text-emerald-600' : 'text-slate-300/70 hover:text-white'" class="text-xs font-bold uppercase tracking-widest transition-colors">Fitur</a>
                    <a href="#cara-kerja" :class="scrolled ? 'text-slate-600 hover:text-emerald-600' : 'text-slate-300/70 hover:text-white'" class="text-xs font-bold uppercase tracking-widest transition-colors">Cara Kerja</a>
                    <a href="#tentang" :class="scrolled ? 'text-slate-600 hover:text-emerald-600' : 'text-slate-300/70 hover:text-white'" class="text-xs font-bold uppercase tracking-widest transition-colors">Tentang</a>
                </div>

                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-2xl bg-emerald-600 text-slate-900 font-bold text-xs uppercase tracking-widest hover:bg-emerald-500 transition-all shadow-lg shadow-emerald-500/20">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" :class="scrolled ? 'text-slate-600 hover:text-emerald-600' : 'text-slate-300/70 hover:text-white'" class="text-xs font-bold uppercase tracking-widest transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-2xl bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-widest hover:bg-amber-500 transition-all shadow-lg shadow-amber-500/20">Daftar</a>
                    @endauth
                </div>

                <button @click="mobileMenuOpen = !mobileMenuOpen" :class="scrolled ? 'text-slate-900' : 'text-slate-100'" class="md:hidden p-2">
                    <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 8h16M4 16h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="md:hidden mt-4 pb-6 space-y-4">
                <a href="#" class="block text-xs font-bold uppercase tracking-widest text-slate-300/70">Beranda</a>
                <a href="#fitur" class="block text-xs font-bold uppercase tracking-widest text-slate-300/70">Fitur</a>
                <a href="#cara-kerja" class="block text-xs font-bold uppercase tracking-widest text-slate-300/70">Cara Kerja</a>
                <a href="#tentang" class="block text-xs font-bold uppercase tracking-widest text-slate-300/70">Tentang</a>
                <div class="pt-4 border-t border-slate-600/30 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl border border-slate-600/30 text-xs font-bold uppercase tracking-widest text-center text-slate-300">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-3 rounded-xl bg-amber-400 text-slate-900 text-xs font-bold uppercase tracking-widest text-center">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="absolute inset-0 hero-pattern -z-10"></div>
            <div class="absolute top-1/4 left-0 w-96 h-96 bg-emerald-600/30 blur-[120px] rounded-full -z-10 animate-float-slow"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-amber-400/40 blur-[120px] rounded-full -z-10 animate-float-slow" style="animation-delay: 2s"></div>

            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="lg:grid lg:grid-cols-2 gap-20 items-center">
                    <div class="relative z-10 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/60 text-emerald-300 text-[10px] font-black uppercase tracking-[0.2em] mb-8 shadow-sm border border-emerald-500/20">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                            </span>
                            Smart Intelligence for UMKM
                        </div>
                        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black leading-[1.1] tracking-tight text-white mb-8">
                            Tumbuhkan usaha kulinermu <span class="relative inline-block">
                                <span class="relative z-10 text-amber-400 italic">lebih cepat</span>
                                <svg class="absolute -bottom-2 left-0 w-full h-3 text-amber-300/30 -z-10" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 25 0 50 5 T 100 5" fill="none" stroke="currentColor" stroke-width="8"/></svg>
                            </span>
                        </h1>
                        <p class="text-xl text-slate-300/80 leading-relaxed mb-10 max-w-xl mx-auto lg:mx-0">
                            Solusi asisten berbasis AI yang membantu pengelolaan stok otomatis, analitik penjualan real-time, hingga generator konten promosi instan.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('register') }}" class="px-10 py-5 rounded-2xl bg-emerald-600 text-slate-900 font-black uppercase tracking-widest text-sm hover:bg-emerald-500 hover:-translate-y-1 transition-all shadow-2xl shadow-emerald-500/30">
                                Mulai Gratis
                            </a>
                            <a href="#fitur" class="px-10 py-5 rounded-2xl bg-white/10 text-white font-black uppercase tracking-widest text-sm border border-emerald-500/30 hover:bg-white/10 hover:-translate-y-1 transition-all shadow-xl shadow-slate-900/20">
                                Lihat Fitur
                            </a>
                        </div>
                    </div>

                    <div class="mt-20 lg:mt-0 relative group">
                        <div class="absolute -inset-10 bg-gradient-to-r from-emerald-600/30 to-amber-400/30 opacity-30 blur-3xl rounded-full group-hover:opacity-50 transition-opacity"></div>
                        <x-mockup-dashboard class="relative z-10 transform lg:rotate-2 hover:rotate-0 transition-transform duration-700" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Fitur Section -->
        <section id="fitur" class="py-24 bg-white relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-20 gap-8">
                    <div class="max-w-2xl">
                        <div class="text-amber-500 font-black text-xs uppercase tracking-[0.3em] mb-4">Core Ecosystem</div>
                        <h2 class="text-4xl sm:text-5xl font-black text-emerald-950 tracking-tight">
                            Kelola bisnis kuliner jadi semudah menggeser layar
                        </h2>
                    </div>
                    <p class="text-lg text-emerald-900/60 max-w-md">
                        Semua teknologi yang kamu butuhkan sudah terintegrasi dalam satu sistem dashboard pintar yang kami bangun khusus untuk UMKM.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach([
                        ['chart', 'Analitik Penjualan', 'Visualisasi data transaksi otomatis untuk melihat tren menu terlaris setiap harinya.', 'emerald'],
                        ['folder', 'Stok Real-time', 'Sistem pengingat bahan baku yang berkurang otomatis saat terjadi transaksi di kasir.', 'amber'],
                        ['trending-up', 'Optimasi Harga', 'Rekomendasi margin harga paling menguntungkan berdasarkan modal resep terbaru.', 'teal'],
                        ['pen', 'Caption Kreatif', 'Buat narasi promosi media sosial berkualitas profesional menggunakan teknologi Gemini AI.', 'orange']
                    ] as [$icon, $title, $desc, $color])
                        <div class="group p-8 rounded-[2rem] border border-emerald-100 bg-emerald-50/40 hover:shadow-2xl hover:shadow-emerald-100 hover:-translate-y-2 hover:bg-white transition-all duration-500">
                            <div class="w-16 h-16 rounded-2xl bg-{{ $color }}-100 flex items-center justify-center text-{{ $color }}-600 mb-8 group-hover:scale-110 transition-transform">
                                @include('components.icons.' . $icon)
                            </div>
                            <h3 class="text-xl font-black text-emerald-950 mb-4">{{ $title }}</h3>
                            <p class="text-emerald-900/60 text-sm leading-relaxed">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Cara Kerja -->
        <section id="cara-kerja" class="py-24 bg-emerald-950 text-white overflow-hidden relative">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-emerald-900/20 skew-x-12 translate-x-32 -z-0"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="lg:grid lg:grid-cols-2 gap-20 items-center">
                    <div class="order-2 lg:order-1">
                        <x-mockup-kasir class="transform lg:-rotate-3" />
                    </div>
                    <div class="order-1 lg:order-2 mb-16 lg:mb-0">
                        <div class="text-amber-400 font-black text-xs uppercase tracking-[0.3em] mb-6">Workflow</div>
                        <h2 class="text-4xl sm:text-5xl font-black mb-10 tracking-tight leading-tight">
                            Automasi kerja harian, fokus ke rasa dan pelanggan
                        </h2>
                        
                        <div class="space-y-10">
                            @foreach([
                                ['01', 'Input Inventori', 'Daftarkan bahan baku dan komposisi resep menu kulinermu sekali saja.'],
                                ['02', 'Proses Transaksi', 'Catat pesanan pelanggan di modul kasir yang sangat responsif.'],
                                ['03', 'Insight Otomatis', 'AI kami langsung menghitung sisa stok dan potensi omzet secara presisi.'],
                                ['04', 'Saran Strategis', 'Dapatkan rekomendasi promo dan harga terbaik saat itu juga.']
                            ] as [$num, $title, $desc])
                                <div class="flex gap-6 group">
                                    <div class="text-3xl font-black text-emerald-800 group-hover:text-amber-400 transition-colors">{{ $num }}</div>
                                    <div>
                                        <h4 class="text-xl font-bold mb-2">{{ $title }}</h4>
                                        <p class="text-emerald-100/60 text-sm leading-relaxed">{{ $desc }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kenapa Section -->
        <section id="tentang" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-6">
                <div class="lg:grid lg:grid-cols-2 gap-20 items-center mb-24">
                    <div>
                        <div class="text-emerald-600 font-black text-xs uppercase tracking-[0.3em] mb-6">Why LarisAI</div>
                        <h2 class="text-4xl sm:text-5xl font-black text-emerald-950 mb-8 tracking-tight">
                            Berhenti menebak, mulai menghitung data
                        </h2>
                        <p class="text-lg text-emerald-950/70 mb-10 leading-relaxed">
                            Di Indonesia terdapat lebih dari 64 juta UMKM menurut data Kemenkop UKM. Tantangan terbesarnya adalah pengelolaan stok dan penetapan harga yang kurang akurat. LarisAI hadir menutup celah tersebut.
                        </p>
                        <div class="flex items-center gap-6">
                            <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-100 flex-1">
                                <div class="text-3xl font-black text-emerald-900 mb-1">92%</div>
                                <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">Akurasi Stok</div>
                            </div>
                            <div class="p-6 rounded-3xl bg-amber-50 border border-amber-100 flex-1">
                                <div class="text-3xl font-black text-amber-600 mb-1">+15%</div>
                                <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">Profit Margin</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-16 lg:mt-0 p-8 rounded-[3rem] bg-gradient-to-br from-emerald-900 to-emerald-950 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
                        <div class="relative z-10">
                            <h4 class="text-white font-bold mb-8 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                Real-time Optimization
                            </h4>
                            <div class="space-y-6">
                                @foreach([
                                    ['Problem', 'Harga bahan naik tapi harga jual tetap.', 'text-red-300'],
                                    ['Solution', 'AI mendeteksi kenaikan modal dan menyarankan harga jual baru.', 'text-emerald-300']
                                ] as [$label, $text, $color])
                                    <div class="bg-white/5 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                        <div class="text-[10px] font-black uppercase tracking-widest {{ $color }} mb-2">{{ $label }}</div>
                                        <p class="text-sm text-white/80">{{ $text }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="py-24 px-6 bg-emerald-900 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full hero-pattern opacity-20"></div>
            <div class="max-w-4xl mx-auto text-center relative z-10">
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-8 tracking-tight leading-tight">
                    Bangun kerajaan kulinermu sekarang
                </h2>
                <p class="text-emerald-100/70 text-lg mb-12 max-w-2xl mx-auto">
                    Gabung dengan ribuan pengusaha kuliner lainnya yang sudah naik level dengan automasi AI. Daftar dalam 2 menit tanpa kartu kredit.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-12 py-5 rounded-2xl bg-amber-400 text-emerald-950 font-black uppercase tracking-widest hover:bg-amber-500 transition-all shadow-2xl shadow-amber-900/20">
                        Buat Akun Gratis
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-emerald-50 pt-20 pb-10 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 mb-20">
                <div class="col-span-2">
                    <a href="#" class="flex items-center gap-3 mb-8">
                        <x-application-logo class="h-10 w-auto" />
                        <span class="text-2xl font-black tracking-tighter text-emerald-950">Laris<span class="text-amber-500">AI</span></span>
                    </a>
                    <p class="text-emerald-950/50 text-sm leading-relaxed max-w-sm mb-8">
                        Teknologi kecerdasan buatan terdepan yang dirancang khusus untuk memajukan sektor ekonomi mikro di bidang Food & Beverage Indonesia.
                    </p>
                </div>

                <div>
                    <h4 class="font-black text-emerald-950 text-xs uppercase tracking-[0.2em] mb-6">Navigasi</h4>
                    <ul class="space-y-4 text-sm font-bold text-emerald-950/40">
                        <li><a href="#fitur" class="hover:text-emerald-950 transition-colors uppercase tracking-widest text-[10px]">Fitur</a></li>
                        <li><a href="#cara-kerja" class="hover:text-emerald-950 transition-colors uppercase tracking-widest text-[10px]">Cara Kerja</a></li>
                        <li><a href="#tentang" class="hover:text-emerald-950 transition-colors uppercase tracking-widest text-[10px]">Tentang</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-black text-emerald-950 text-xs uppercase tracking-[0.2em] mb-6">Legalitas</h4>
                    <ul class="space-y-4 text-sm font-bold text-emerald-950/40">
                        <li><a href="https://github.com/DdullBedull/larisai" class="hover:text-emerald-950 transition-colors uppercase tracking-widest text-[10px]">GitHub Repository</a></li>
                        <li><span class="uppercase tracking-widest text-[10px]">Hak Cipta {{ date('Y') }}</span></li>
                    </ul>
                </div>
            </div>

            <div class="pt-10 border-t border-emerald-50 text-center">
                <p class="text-[10px] font-black text-emerald-950/20 uppercase tracking-[0.5em]">LarisAI Digital Ecosystem</p>
            </div>
        </div>
    </footer>
</body>
</html>