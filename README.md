# Kuah Kuwi POS

Aplikasi **Point of Sale (POS)** dan manajemen kasir berbasis web yang dirancang khusus untuk mitra kuliner **Kuah Kuwi** di Surabaya Timur. Fokus utama aplikasi ini adalah mempercepat pelayanan kasir dan menjaga akurasi pencatatan transaksi harian.

## ✨ Fitur Utama
- **Pencatatan Pesanan Fleksibel:** Mendukung pencatatan pesanan *dine-in* maupun *takeaway*.
- **Catatan Pesanan Khusus:** Menambahkan catatan kustom untuk setiap item pesanan pelanggan.
- **Perhitungan Pembayaran Otomatis:** Kalkulasi total belanja dan kembalian secara otomatis untuk meminimalkan kesalahan hitung.
- **Cetak Struk:** Menghasilkan struk pembayaran transaksi untuk pelanggan.
- **Laporan Tutup Kasir Harian:** Rekapitulasi transaksi harian untuk memudahkan proses tutup kasir.

## 🛠️ Tech Stack
- **Backend:** PHP, Laravel
- **Frontend:** Blade, Tailwind CSS
- **Database:** MySQL
- **Deployment:** Railway

## 🚀 Cara Menjalankan di Lokal
1. Clone repository ini:
   ```bash
   git clone [https://github.com/chelseakeysandana20/kuah-kuwi-pos.git](https://github.com/chelseakeysandana20/kuah-kuwi-pos.git)
   cd kuah-kuwi-pos
   ```
2. Install dependensi PHP dan Node.js:
   ```bash
   composer install
   npm install
   ```
3. Duplikat file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi database:
   ```bash
   php artisan migrate
   ```
5. Jalankan build asset dan server lokal:
   ```bash
   npm run dev
   php artisan serve
   ```
   *(Atau akses langsung melalui virtual host Laragon jika tersedia).*

## 👤 Pengembang
Dikembangkan oleh **Mohammad Chelsea Keysandana** (Juli-Desember 2026).