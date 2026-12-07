# LarisAI

Asisten AI untuk pemasaran dan analisis penjualan UMKM F&B (kedai kopi, warung makan, katering kecil).
Proyek Technopreneurship Kelompok 6, Universitas Pamulang.

## Fitur

- **Kasir (POS mini)**: catat penjualan; stok bahan berkurang otomatis berdasarkan resep.
- **Dashboard live**: stok, omzet, dan transaksi ter-update otomatis tanpa refresh.
- **Analitik penjualan**: omzet harian, menu terlaris, jam ramai, insight otomatis, dan saran AI.
- **Rekomendasi stok**: prediksi kebutuhan bahan besok dari rata-rata penjualan hari yang sama.
- **Saran harga & promo**: harga dari modal resep dan target margin, plus ide promo AI.
- **Konten otomatis**: caption promo untuk Instagram, WhatsApp, dan TikTok dibuat AI.

## Teknologi

Laravel 12, MySQL, Blade, Alpine.js, Tailwind CSS, Laravel Breeze, Google Gemini API.

## Catatan teknis

- Prediksi stok dan insight otomatis berbasis aturan dan rata-rata historis (bukan machine learning).
- Caption, saran analitik, dan ide promo dibuat oleh Gemini dari ringkasan data penjualan.
- Real-time dashboard memakai polling tiap 3 detik.

## Cara menjalankan

Kebutuhan: PHP 8.2+, Composer, Node.js 20.19+ atau 22.12+, MySQL.

```bash
git clone https://github.com/DdullBedull/larisai.git
cd larisai
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `larisai` di MySQL, lalu atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=larisai
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=Asia/Jakarta
GEMINI_API_KEY=isi_dengan_api_key_dari_google_ai_studio
GEMINI_MODEL=gemini-flash-latest
```

Lanjutkan:

```bash
php artisan migrate
php artisan serve
npm run dev
```

Buka `http://127.0.0.1:8000`, daftar akun (nama akun = nama kedai), lalu isi Bahan, Menu, dan resep.

### Data penjualan contoh (untuk demo)

```bash
php artisan larisai:seed-sales email@akun.com --days=30 --fresh
```

Perintah ini membuat riwayat transaksi 30 hari tanpa mengurangi stok.

## Role & Hak Akses

| Role | Halaman yang bisa dibuka |
|---|---|
| Pemilik | Semua: dashboard, bahan, menu, kasir, analitik, konten, stok, harga, kelola staf |
| Kasir | Hanya halaman Kasir (POS) |
| Staf Gudang | Bahan dan Stok (papan stok real-time) |

**Cara mencoba:**
1. Daftar akun lewat halaman Register. Akun ini otomatis jadi **Pemilik** (nama akun = nama kedai).
2. Login sebagai pemilik, buka menu **Staf**, lalu buat akun Kasir dan Staf Gudang.
3. Login pakai akun staf di jendela/browser lain untuk melihat tampilan tiap role.
   Transaksi dari Kasir akan langsung mengurangi stok yang terlihat di Gudang dan Dashboard.

## Pengembangan lanjutan

- Posting otomatis ke Instagram
- Peramalan permintaan dengan machine learning
- Integrasi dengan POS dan platform food delivery