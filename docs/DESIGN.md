# DESIGN.md: Grill Restaurant POS Dashboard

> Dokumen ini adalah sumber kebenaran visual untuk UI. Ikuti token, layout, dan spesifikasi komponen di bawah secara persis. Jangan menambah fitur atau gaya di luar dokumen ini. Referensi gambar: `design-reference.jpeg` (taruh di root atau `/docs`).

## 1. Overview

- **Produk**: Dashboard kasir dan pemesanan makanan (POS) untuk restoran, bernama "Grill Restaurant".
- **Platform**: Web desktop (landscape). Target utama lebar 1280px ke atas.
- **Gaya**: Clean, minimalis, banyak whitespace, card putih di atas latar abu sangat terang, satu warna aksen hijau teal.
- **Struktur**: 3 kolom tetap: Sidebar ikon (kiri), Konten menu (tengah), Panel pesanan "My Order" (kanan).
- **Bahasa UI**: English (sesuai desain). Mata uang `$` dengan 2 desimal.

## 2. Design Tokens

### 2.1 Warna

| Token | Hex | Penggunaan |
|---|---|---|
| `--color-primary` | `#1B9174` | Tombol utama, harga, chip aktif, link "View All", ikon aktif |
| `--color-primary-hover` | `#157A62` | Hover tombol primary |
| `--color-primary-soft` | `#E6F4F0` | Latar ikon sidebar aktif |
| `--color-dark` | `#1F2A37` | Tombol metode bayar aktif (Cash) |
| `--color-bg-app` | `#F5F6F7` | Latar area konten tengah dan sidebar |
| `--color-bg-page` | `#D9E7E3` | Latar luar (di belakang frame aplikasi) |
| `--color-surface` | `#FFFFFF` | Card, panel kanan, search bar |
| `--color-chip` | `#EDEFF1` | Chip kategori non-aktif |
| `--color-border` | `#E3E6E8` | Border tipis, divider, outline pill |
| `--color-text` | `#111827` | Judul, nama produk |
| `--color-text-muted` | `#6B7280` | Tanggal, deskripsi, label sekunder |
| `--color-star` | `#F5B301` | Ikon bintang rating |
| `--color-danger` | `#E5484D` | Nilai diskon negatif, ikon hapus |

### 2.2 Tipografi

- **Font utama**: `Inter`, fallback `system-ui, sans-serif`.
- **Font judul restoran**: boleh pakai font display humanis (contoh `Sofia Sans` atau `DM Sans` semibold), fallback ke Inter 600.

| Token | Ukuran / Berat | Dipakai untuk |
|---|---|---|
| `title-xl` | 22px / 600 | "Grill Restaurant" |
| `title-lg` | 16px / 600 | "Find The Best Food", "My Order" |
| `title-md` | 14px / 600 | "Payments" |
| `body-strong` | 13px / 600 | Nama produk |
| `price` | 14px / 600 | Harga produk (warna primary) |
| `body` | 12px / 400 | Teks umum, item order |
| `caption` | 10px / 400 | Deskripsi card, tanggal, subtitle |
| `button-sm` | 10px / 600 | "Add to cart" |
| `button-md` | 13px / 600 | "Checkout" |

### 2.3 Spacing, Radius, Shadow

- **Spacing scale**: 4, 8, 12, 16, 20, 24, 32 px.
- **Radius**: `sm` 6px (button kecil, chip), `md` 10px (card, search), `lg` 16px (frame aplikasi), `full` 999px (pill).
- **Shadow card**: `0 1px 3px rgba(16,24,40,0.06)`.
- **Shadow frame aplikasi**: `0 8px 24px rgba(16,24,40,0.10)`.
- **Border**: 1px solid `--color-border`.

### 2.4 Contoh CSS Variables / Tailwind

```css
:root {
  --color-primary: #1B9174;
  --color-primary-hover: #157A62;
  --color-primary-soft: #E6F4F0;
  --color-dark: #1F2A37;
  --color-bg-app: #F5F6F7;
  --color-bg-page: #D9E7E3;
  --color-surface: #FFFFFF;
  --color-chip: #EDEFF1;
  --color-border: #E3E6E8;
  --color-text: #111827;
  --color-text-muted: #6B7280;
  --color-star: #F5B301;
  --color-danger: #E5484D;
}
```

```js
// tailwind.config.js (extend)
colors: {
  primary: { DEFAULT: '#1B9174', hover: '#157A62', soft: '#E6F4F0' },
  dark: '#1F2A37',
  app: '#F5F6F7',
  page: '#D9E7E3',
  chip: '#EDEFF1',
  line: '#E3E6E8',
  muted: '#6B7280',
  star: '#F5B301',
  danger: '#E5484D',
}
```

## 3. Layout

Frame aplikasi: lebar maksimum 1280px, tengah halaman, radius 16px, overflow hidden, latar halaman `--color-bg-page` dengan padding 24px.

```
+-------+--------------------------------------------+--------------+
| Side  |  Header (date, title, search)              |  My Order    |
| bar   |  Find The Best Food        View All        |  (panel)     |
| 56px  |  [chips kategori]                          |  ~300px      |
|       |  Grid produk 3 kolom x 2 baris             |              |
|       |                                            |  Payments    |
|       |                                            |  Checkout    |
+-------+--------------------------------------------+--------------+
```

- **Grid**: `grid-template-columns: 56px 1fr 300px`.
- **Konten tengah**: padding 24px. Scroll vertikal internal jika produk lebih banyak.
- **Panel kanan**: latar putih, padding 16px, border kiri 1px `--color-border`, tinggi penuh. Bagian "Payments" dan "Checkout" menempel di bawah (flex column, `margin-top:auto`).
- **Responsif**: di bawah 1024px, panel kanan menjadi drawer dari kanan. Di bawah 768px, sidebar pindah jadi bottom nav dan grid produk jadi 2 kolom.

## 4. Komponen

### 4.1 Sidebar (kiri)

- Lebar 56px, latar `--color-bg-app`, ikon disusun vertikal, jarak antar ikon 20px.
- Paling atas: logo (ikon panci hijau, 28x28, warna primary).
- 6 menu ikon outline 20px (stroke 1.5), urutan dari atas:
  1. Home
  2. Menu / Grid (**aktif** pada desain)
  3. Timer / Riwayat order
  4. Diskon / Promo (badge persen)
  5. Bookmark / Favorit
  6. Settings
- State: default ikon `--color-text` opacity 0.75. Aktif ikon `--color-primary`. Hover latar `--color-primary-soft`, radius 8px, area klik 36x36.

### 4.2 Header

- Kiri: tanggal (`caption`, muted, contoh `June 15,2023`) di atas judul `Grill Restaurant` (`title-xl`).
- Kanan: Search bar lebar sekitar 300px, tinggi 36px, latar putih, border 1px, radius 10px, ikon search kiri, placeholder `Search Here`, ikon filter (funnel) di kanan.

### 4.3 Section "Find The Best Food"

- Baris judul: `Find The Best Food` (`title-lg`) kiri, link `View All` kanan (primary, 12px, 600).
- **Chip kategori** (scroll horizontal, gap 8px): `All`, `Pizza`, `Fast Food`, `Noodle`, `Desert`, `Sea Food`, `Sushi`, `Ramen`.
  - Tinggi 28px, padding horizontal 12px, radius 6px, font 11px/500.
  - Default: latar `--color-chip`, teks `--color-text`.
  - Aktif (`All`): latar `--color-primary`, teks putih.

### 4.4 Product Card

- Latar putih, radius 10px, shadow card, padding 12px. Ukuran sekitar 180x130 pada layout referensi.
- Susunan dari atas ke bawah:
  1. Foto makanan bulat/piring (tampil sebagai gambar bulat 80px, center) dengan ikon hati (outline, 16px) di pojok kanan atas.
  2. Baris nama dan harga: nama kiri (`body-strong`), harga kanan (`price`, primary).
  3. Deskripsi 2 baris (`caption`, muted): `With Onion, cheese, Olives And many more...`
  4. Baris bawah: kiri ikon bintang kuning + `5.0` (11px, 600), kanan tombol `Add to cart`.
- Tombol `Add to cart`: latar primary, teks putih `button-sm`, tinggi 20px, padding 0 8px, radius 4px. Hover `--color-primary-hover`.
- Ikon hati: toggle favorit, aktif berwarna `--color-danger` terisi.
- Grid: 3 kolom, gap 16px.

### 4.5 Panel "My Order" (kanan)

- **Header**: `My Order` (`title-lg`) kiri, tombol close (ikon X dalam kotak rounded 20px, border) kanan.
- **Order type pills** (gap 6px): `Dine` (aktif, latar primary, teks putih), `Pick Up`, `Delivery` (outline 1px primary, teks primary). Tinggi 22px, radius full, font 10px/500.
- **Order item card**: latar putih, border 1px, radius 10px, padding 8px, shadow card.
  - Kiri: thumbnail bulat 36px.
  - Tengah: nama (12px/600), varian (`Small Bowl` / `Small Size`, caption muted), harga (primary, 13px/600).
  - Kanan atas: ikon tempat sampah (danger/dark, 12px).
  - Kanan bawah: stepper `[+] 01 [-]`, tombol 16px bulat berborder, angka dua digit.
- **Ringkasan** (di bawah daftar item, divider tipis):
  - `Items` : nilai primary, 11px.
  - `Discount` : nilai `-$3.00` warna `--color-danger`.
  - Divider 1px.
  - `Total Amount` : nilai primary, 600.
  - Hitung nyata: `Total = Items - Discount`. (Pada gambar contoh angkanya belum konsisten, jangan ditiru. Gunakan rumus ini.)
- **Payments**:
  - Judul `Payments` (`title-md`).
  - 3 tombol sama lebar, tinggi 32px, radius 8px, font 11px/500: `Cash` (aktif, latar `--color-dark`, teks putih), `Debit`, `E-Wallet` (outline 1px `--color-border`, teks muted).
- **Checkout**: tombol penuh lebar, tinggi 40px, latar primary, teks putih `button-md`, radius 8px.

## 5. Data Contoh (mock)

```json
[
  { "id": 1, "name": "Onion Pizza",   "price": 60.00, "category": "Pizza",     "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." },
  { "id": 2, "name": "Mix Veg",       "price": 85.10, "category": "Fast Food", "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." },
  { "id": 3, "name": "noodle soup.",  "price": 50.00, "category": "Noodle",    "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." },
  { "id": 4, "name": "Salad",         "price": 15.00, "category": "Fast Food", "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." },
  { "id": 5, "name": "Makai Shorba",  "price": 65.50, "category": "Noodle",    "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." },
  { "id": 6, "name": "Egg Corn",      "price": 45.00, "category": "Fast Food", "rating": 5.0, "desc": "With Onion, cheese, Olives And many more..." }
]
```

Order awal pada desain: `chicken noodle soup.` (Small Bowl, $50, qty 1) dan `Onion Pizza` (Small Size, $120, qty 2).

## 6. Perilaku dan Interaksi

- Klik chip kategori: filter produk, hanya satu chip aktif. `All` menampilkan semua.
- Search: filter produk by nama (debounce 250ms).
- `Add to cart`: tambah item ke My Order. Jika sudah ada, qty bertambah 1.
- Stepper `+` / `-`: ubah qty, minimum 1. Ikon sampah menghapus item.
- Order type dan metode pembayaran: single select.
- `Checkout`: nonaktif (opacity 0.5) jika keranjang kosong.
- Transisi: 150ms ease untuk hover dan state aktif.

## 7. Aksesibilitas

- Kontras teks putih di atas `--color-primary` harus lolos AA untuk teks tebal. Jangan pakai teks 10px di atas primary tanpa weight 600.
- Semua tombol ikon wajib punya `aria-label` (contoh: "Add to favorites", "Remove item", "Close order panel").
- Fokus keyboard: outline 2px `--color-primary`, offset 2px.

## 8. Instruksi untuk Agent (opencode)

1. Baca dokumen ini penuh sebelum menulis kode UI.
2. Buat design token (CSS variables atau Tailwind config) lebih dulu, lalu komponen: `Sidebar`, `Header`, `CategoryChips`, `ProductCard`, `ProductGrid`, `OrderPanel`, `OrderItem`, `PaymentMethods`.
3. Jangan hardcode warna atau ukuran di komponen, selalu pakai token.
4. Gunakan data mock di bagian 5 sampai backend tersedia.
5. Jika ada detail yang tidak tercantum, ikuti gambar referensi, lalu pilih opsi paling sederhana yang konsisten dengan token.
6. Setelah selesai, bandingkan hasil dengan gambar referensi dan perbaiki selisih spacing, warna, serta ukuran font.
