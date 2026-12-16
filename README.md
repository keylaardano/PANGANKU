# PANGANKU

**Marketplace Pangan Surplus Berbasis AI untuk Mengurangi Food Waste**

## Deskripsi Proyek

PANGANKU merupakan platform marketplace berbasis website yang menghubungkan penjual dan pembeli untuk mengurangi limbah pangan (food waste). Platform ini memfasilitasi penjualan kembali pangan berlebih yang masih layak dikonsumsi, seperti kelebihan stok, hasil panen berlebih, dan produk yang mendekati tanggal kedaluwarsa dengan harga yang lebih terjangkau.

PANGANKU memiliki dua jenis pengguna, yaitu pembeli dan penjual, dengan fitur yang disesuaikan berdasarkan perannya. Website ini dilengkapi AI Food Scanner berbasis Google Gemini AI untuk menganalisis kondisi visual pangan, memprediksi grade, serta memberikan rekomendasi penyimpanan. Melalui PANGANKU, pangan berlebih dapat dimanfaatkan kembali, memberikan nilai ekonomi, dan mendukung konsumsi pangan berkelanjutan.

## Fitur Utama

### Pembeli

- Login dan registrasi.
- Pencarian, filter, dan detail produk.
- Keranjang, checkout, dan pembayaran.
- Kontribusi, riwayat pesanan, dan ulasan.
- Pengelolaan profil.

### Penjual

- Login dan registrasi.
- Dashboard penjualan.
- Manajemen produk dan pesanan.
- AI Food Scanner dan hasil analisis.
- Manajemen keuangan dan profil toko.

## Teknologi

Laravel, HTML, CSS, Bootstrap, JavaScript, MySQL, Google Gemini AI API, Xendit, dan OpenStreetMap.

## Cara Menjalankan Website

Pastikan PHP, Composer, Node.js, npm, dan MySQL sudah tersedia.

1. Clone repository GitHub dan masuk ke folder proyek.
2. Jalankan `composer install` dan `npm install`.
3. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
4. Aktifkan MySQL, buat database `panganku`, dan sesuaikan konfigurasi database serta API pada `.env`.
5. Import file database SQL jika tersedia, atau jalankan `php artisan migrate` dan `php artisan db:seed`.
6. Jalankan `php artisan storage:link`.
7. Jalankan `php artisan serve` dan `npm run dev` pada terminal terpisah.
8. Akses http://localhost:8000.

## Tangkapan Layar Website

### Halaman Umum

#### Landing Page

![Landing Page](screenshots/landing.png)

#### Login Pembeli

![Login Pembeli](screenshots/login-pembeli.png)

#### Register Pembeli

![Register Pembeli](screenshots/register-pembeli.png)

#### Login Penjual

![Login Penjual](screenshots/login-penjual.png)

#### Register Penjual

![Register Penjual](screenshots/register-penjual.png)

### Pembeli

#### Beranda

![Beranda](screenshots/beranda.png)

#### Jelajah Marketplace

![Jelajah Marketplace](screenshots/jelajah.png)

#### Detail Produk

![Detail Produk](screenshots/detail-produk.png)

#### Keranjang

![Keranjang](screenshots/keranjang.png)

#### Konfirmasi Pesanan

![Konfirmasi Pesanan](screenshots/konfirmasi-pesanan.png)

#### Pembayaran Xendit

![Pembayaran Xendit](screenshots/pembayaran.png)

#### Kontribusi

![Kontribusi](screenshots/kontribusi.png)

### Penjual

#### Dashboard

![Dashboard](screenshots/dashboard-penjual.png)

#### Pesanan

#### Produk

![Produk](screenshots/produk-penjual.png)

#### AI Food Scanner

![AI Food Scanner](screenshots/scan-ai.png)

#### Hasil Analisis AI

#### Keuangan

![Keuangan](screenshots/keuangan.png)

#### Profil Toko

![Profil Toko](screenshots/profil-toko.png)

---

**PANGANKU — Pangan Berlebih Bukan Berarti Harus Terbuang!**