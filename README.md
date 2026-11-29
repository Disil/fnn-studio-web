# FNN Studio Website

Sistem web manajemen projek berbasis Laravel untuk mengelola klien, kontak, paket layanan, projek, PO, kru/freelancer, deliverable, revisi, kendala, dan pembayaran pada FNN Studio.

## Stack

- **Database**: PostgreSQL
- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: Livewire (Tailwind CSS)
- **Autentikasi & Otorisasi**: Laravel Auth dan Laravel Policies untuk kontrol akses

## Fitur

- Manajemen klien, paket, jenis layanan, dan unit bisnis.
- Manajemen proyek, penugasan kru/freelancer, status, tenggat waktu, dan revisi.
- Penjadwalan booking untuk layanan Studio.
- Pencatatan pembayaran DP, termin, dan pelunasan beserta status verifikasi.

## Instalasi
1. Clone repository dan masuk ke direktori proyek.

   ```bash
   git clone https://github.com/Disil/fnn-studio-web.git
   cd fnn-studio-web
   ```
2. Instal dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

3. Siapkan file lingkungan.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi PostgreSQL pada `.env`.

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=fnn_studio
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

5. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Jalankan aplikasi.

   ```bash
   composer run dev
   ```

   Aplikasi dapat diakses melalui URL yang ditampilkan oleh Laravel, umumnya `http://127.0.0.1:8000`.
