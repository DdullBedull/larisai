<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Asisten AI untuk UMKM F&B</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-emerald-950 text-white antialiased">
    <header class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <x-application-logo class="h-9 w-auto" />
            <span class="text-xl font-bold tracking-tight">Laris<span class="text-amber-400">AI</span></span>
        </div>
        <nav class="flex items-center gap-3 text-sm">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-emerald-950 font-semibold">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg hover:bg-white/10">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-emerald-950 font-semibold">Daftar</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="max-w-6xl mx-auto px-6 pt-16 pb-20 text-center">
            <h1 class="text-4xl sm:text-6xl font-bold leading-tight">
                Usaha kulinermu makin <span class="text-amber-400">laris</span>,<br class="hidden sm:block"> tanpa pusing.
            </h1>
            <p class="mt-6 text-lg text-emerald-100/80 max-w-2xl mx-auto">
                Asisten AI untuk kedai kopi, warung makan, dan katering kecil. Baca penjualan, atur stok,
                tentukan harga, dan bikin konten promo dalam satu aplikasi.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl bg-amber-400 text-emerald-950 font-semibold">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-amber-400 text-emerald-950 font-semibold">Coba Gratis</a>
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl border border-white/30 hover:bg-white/10">Sudah punya akun</a>
                @endauth
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 pb-20 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['📈', 'Analitik Penjualan', 'Menu terlaris, jam ramai, dan insight otomatis dari data kasir.'],
                ['📦', 'Stok Real-time', 'Stok bahan berkurang otomatis tiap transaksi, plus rekomendasi belanja.'],
                ['🏷️', 'Saran Harga & Promo', 'Harga berdasar modal resep dan margin, lengkap dengan ide promo.'],
                ['✍️', 'Konten Otomatis', 'Caption promo siap posting dibuat AI dalam hitungan detik.'],
            ] as [$icon, $title, $desc])
                <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                    <div class="text-3xl mb-3">{{ $icon }}</div>
                    <h3 class="font-semibold">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-emerald-100/70">{{ $desc }}</p>
                </div>
            @endforeach
        </section>
    </main>

    <footer class="text-center text-xs text-emerald-100/50 pb-8">
        LarisAI · Proyek Technopreneurship Kelompok 6 · Prototype untuk demo
    </footer>
</body>
</html>