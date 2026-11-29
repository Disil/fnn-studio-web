# Implementation Plan — FNN Studio

---

## Landing Page Publik

- `GET /` menampilkan landing page FNN Studio untuk seluruh pengunjung.
- Landing page memperkenalkan Raya Kreatif Studio dan Raya Kreatif Innovation.
- Landing page menampilkan ringkasan portofolio dan layanan.
- Aksi utama mengarah ke `/order` untuk booking.
- Portal owner/staff mengarah ke `/login` tanpa membuat registration publik.
- Pengujian endpoint memastikan `/` dapat diakses, tidak melakukan redirect ke login, dan menyertakan tautan booking serta login.

**Stack:** Laravel 13 + Livewire + Tailwind CSS + PostgreSQL 18
**Single Source of Truth:** `@schema.sql` & `@instructions.md`

---

## Phase 1: Database Foundation, Models & Seeding
**Tujuan:** Membangun fondasi skema PostgreSQL, relasi Eloquent ORM yang akurat, dan data awal yang realistis untuk unit Studio & Innovation.

### 1.1 Database Migrations (Wajib 100% Identik dengan `@schema.sql`)
- Buat migrasi berurutan sesuai ketergantungan Foreign Key:
  1. `unit_bisnis` (`id`, `nama_unit`, `lokasi`)
  2. `jenis_layanan` (`id`, `unit_id` FK `RESTRICT`, `kode`, `nama`, `timestamps`)
  3. `paket` (`id`, `jenis_layanan_id` FK `RESTRICT`, `harga_dasar`, `satuan` CHECK `paket/menit/modul`, `deskripsi`, `timestamps`)
  4. `klien` (`id`, `nama`, `email` UNIQUE, `nomor_telepon`, `instagram`, `lokasi`, `catatan`, `timestamps`)
  5. `users` (`id`, `nama`, `password`, `role` CHECK `owner/staff/freelance`, `email` UNIQUE, `keahlian`, `is_active`, `remember_token`, `timestamps`)
  6. `proyek` (`id`, `kode_proyek` UNIQUE, `klien_id` FK `RESTRICT`, `paket_id` FK `RESTRICT`, `assigned_user_id` FK `SET NULL`, `judul_proyek`, `kuantitas`, `total_harga`, `maks_revisi`, `status` CHECK, `tenggat_waktu`, `catatan_brief`, `timestamps`)
     - **PostgreSQL Raw Statement:** Buat partial unique index `idx_one_active_project_per_freelancer` pada `(assigned_user_id)` `WHERE status IN ('in_progress', 'revisi') AND assigned_user_id IS NOT NULL`.
  7. `booking` (`id`, `proyek_id` UNIQUE FK `CASCADE`, `tanggal_sesi`, `jam_mulai`, `jam_selesai`, `lokasi_sesi`, `status_kehadiran` CHECK, `catatan_booking`, `timestamps`) + constraint `jam_selesai > jam_mulai` + index `(tanggal_sesi, jam_mulai, jam_selesai)`.
  8. `pembayaran` (`id`, `proyek_id` FK `RESTRICT`, `nomor_invoice` UNIQUE, `jenis_pembayaran`, `jumlah`, `metode_pembayaran`, `status_pembayaran`, `tanggal_bayar`, `bukti_bayar_path`, `catatan`, `timestamps`).
  9. `revisi` (`id`, `proyek_id` FK `CASCADE`, `revisi_ke`, `tautan_preview`, `catatan_klien`, `status_revisi`, `submitted_by` FK `SET NULL`, `reviewed_at`, `timestamps`) + unique `(proyek_id, revisi_ke)`.

### 1.2 Eloquent Models & Relationships
- Konfigurasi `$fillable` dan `$casts` (decimal, date, datetime, boolean) di semua model:
  - `UnitBisnis` (`hasMany` JenisLayanan)
  - `JenisLayanan` (`belongsTo` UnitBisnis, `hasMany` Paket)
  - `Paket` (`belongsTo` JenisLayanan, `hasMany` Proyek)
  - `Klien` (`hasMany` Proyek)
  - `User` (`hasMany` Proyek sebagai `assignedProjects`, scope `availableFreelancers()` yang memfilter `role = 'freelance'`, `is_active = true`, dan tidak memiliki proyek aktif `in_progress`/`revisi`)
  - `Proyek` (`belongsTo` Klien, Paket, User; `hasOne` Booking; `hasMany` Pembayaran, Revisi)
  - `Booking` (`belongsTo` Proyek)
  - `Pembayaran` (`belongsTo` Proyek)
  - `Revisi` (`belongsTo` Proyek, User sebagai `submitter`)

### 1.3 Seeders (`DatabaseSeeder.php`)
- **Unit Bisnis:** `Raya Kreatif Studio` & `Raya Kreatif Innovation` (Ciracas, Jakarta Timur).
- **Jenis Layanan & Paket:**
  - *Studio:* Fotografi Wisuda, Fotografi Produk, Prewedding (satuan: `paket`).
  - *Innovation:* Video Animasi 2D/3D, Video HSSE & LMS Interaktif (satuan: `menit` & `modul`).
- **Users:** 1 `owner`, 2 `staff`, 3 `freelance` (dengan variasi status aktif/sibuk).
- **Dummy Transaksi:** 5 proyek contoh (campuran Studio dengan `booking` dan Innovation dengan siklus `revisi`) beserta data `pembayaran` DP/pelunasan.

### 1.4 Verification Gate Phase 1
- Jalankan `php artisan migrate:fresh --seed` di PostgreSQL tanpa error.
- Buat Unit/Feature Test untuk memastikan constraint `idx_one_active_project_per_freelancer` menolak penugasan ganda pada freelancer yang sedang `in_progress` atau `revisi`.

---

## Phase 2: Authentication, RBAC & Master Layout
**Tujuan:** Mengamankan akses sistem, memisahkan hak akses 3 role internal, dan membangun kerangka UI Dashboard.

### 2.1 Auth & Security
- Hapus/nonaktifkan seluruh rute dan tampilan registrasi publik (`/register`).
- Gunakan halaman `/login` bawaan starter kit yang terhubung dengan kolom `email`, `password`, dan validasi `is_active = true`.
- Buat `RoleMiddleware` + Laravel Gates/Policies (`ProyekPolicy`, `UserPolicy`, `PembayaranPolicy`):
  - `owner`: full access + menu **Manajemen Kru/User**.
  - `staff`: blokir akses ke manajemen akun `owner` dan sesama `staff`.
  - `freelance`: batasi query proyek hanya `where('assigned_user_id', auth()->id())`.

### 2.2 Master Layout (Blade + Livewire + Tailwind)
- Buat layout utama `resources/views/layouts/app.blade.php`:
  - **Sidebar Kiri (Fixed/Collapsible):** Navigasi berbasis role (Dashboard, Katalog Layanan, Klien, Proyek, Jadwal Booking, Pembayaran, Manajemen Kru [owner only]).
  - **Topbar:** Breadcrumb/judul halaman aktif, badge role user, dan dropdown profil/logout.

### 2.3 Verification Gate Phase 2
- Feature test login untuk `owner`, `staff`, `freelance`, serta penolakan login jika `is_active = false`.
- Test otorisasi: `staff` dan `freelance` mendapat `403 Forbidden` saat mengakses rute manajemen `users`.

---

## Phase 3: Master Data CRUD & Public Client Booking Wizard
**Tujuan:** Menyediakan manajemen katalog layanan, klien, user internal, dan form pemesanan publik 4 langkah untuk klien.

### 3.1 Master Data CRUD (Livewire Components)
- **Katalog (`unit_bisnis`, `jenis_layanan`, `paket`):** CRUD lengkap dengan filter unit bisnis dan satuan harga (`paket`, `menit`, `modul`).
- **Klien (`klien`):** Index (search nama/email/instagram, pagination), Create/Edit modal/form, Delete dengan konfirmasi.
- **Manajemen Kru (`users` — Owner Only):** Tambah akun `staff`/`freelance`, atur `keahlian`, toggle status `is_active`.

### 3.2 Public Client Order Wizard (`/order`)
Bangun komponen Livewire multi-step `ClientOrderWizard` tanpa perlu login:
- **Step 1 — Pilih Unit & Paket:** Pilih unit (*Studio* atau *Innovation*), lalu pilih jenis layanan dan paket.
- **Step 2 — Konfigurasi Layanan (Conditional UI):**
  - *Jika Unit Studio:* Tampilkan input `tanggal_sesi`, `jam_mulai`, `jam_selesai`, `lokasi_sesi`. Lakukan pengecekan bentrok jadwal terhadap tabel `booking` secara real-time.
  - *Jika Unit Innovation:* Tampilkan input `kuantitas` (menit/modul) dan target `tenggat_waktu`.
- **Step 3 — Data Klien:** Input `nama`, `email`, `nomor_telepon`, `instagram`, `lokasi`, `catatan_brief`. (Jika `email` sudah ada di tabel `klien`, gunakan `klien_id` yang ada dan perbarui info kontaknya).
- **Step 4 — Konfirmasi & Generate Transaksi:**
  - Bungkus dalam `DB::transaction()`: simpan/update `klien` → buat `proyek` (status `pending`, generate `kode_proyek` otomatis) → buat `booking` (jika Studio) → buat tagihan DP otomatis di `pembayaran` (misal 50% dari `total_harga`, status `belum_bayar`).
  - Tampilkan halaman ringkasan nomor proyek (`kode_proyek`) dan nomor invoice DP (`nomor_invoice`).

### 3.3 Verification Gate Phase 3
- Feature test alur wizard lengkap untuk pesanan Fotografi (memastikan row `booking` tercipta) dan pesanan Animasi (memastikan `booking` kosong dan `total_harga = harga_dasar * kuantitas`).

---

## Phase 4: Core Project Operations (Booking, Revisi, Pembayaran) & Dashboard
**Tujuan:** Menyelesaikan operasional inti dua alur kerja (Studio vs Innovation), manajemen pembayaran, dan analitik dashboard.

### 4.1 Manajemen Proyek & Penugasan Kru (`ProyekIndex` & `ProyekDetail`)
- **Index:** Filter berdasarkan Unit Bisnis, Status (`pending`, `terjadwal`, `in_progress`, `revisi`, `selesai`, `dibatalkan`), dan pencarian `kode_proyek` / nama klien.
- **Assign Kru:** Dropdown hanya menampilkan `User::availableFreelancers()` (atau `staff`). Tangkap `UniqueConstraintViolationException` dari PostgreSQL sebagai pengaman lapis kedua dengan pesan validasi ramah pengguna.

### 4.2 Dual-Workflow Execution di Halaman Detail Proyek
- **Panel Fotografi (Unit Studio):**
  - Kelola status `booking` (`dijadwalkan`, `berlangsung`, `hadir`, `reschedule`, `batal`) dan ubah jadwal jika terjadi *reschedule*.
- **Panel Animasi & LMS (Unit Innovation):**
  - Form unggah draft untuk Freelancer (`revisi_ke` otomatis increment, `tautan_preview`, `submitted_by = auth()->id()`).
  - Form review untuk Staff/Owner: ubah `status_revisi` menjadi `perlu_perbaikan` (otomatis ubah status `proyek` ke `revisi` selama `revisi_ke <= maks_revisi`) atau `disetujui` (otomatis ubah status `proyek` ke `selesai`).

### 4.3 Manajemen Pembayaran (`PembayaranManager`)
- Tambah termin pembayaran (`dp`, `termin`, `pelunasan`) per proyek.
- Verifikasi pembayaran oleh `owner`/`staff`: ubah status menjadi `lunas` beserta pencatatan `tanggal_bayar` dan kalkulasi sisa tagihan proyek.

### 4.4 Dashboard Analitik (`/dashboard`)
Pisahkan query agregasi ke `App\Services\DashboardService`:
- **KPI Cards:** Total Proyek Aktif (`in_progress` + `revisi`), Jadwal Booking Minggu Ini, Total Klien Terdaftar, Total Pendapatan Lunas Bulan Ini.
- **Baris Tengah:** Ringkasan distribusi status proyek (perbandingan Studio vs Innovation) + Tabel *Upcoming Bookings* terdekat.
- **Baris Bawah:** 10 aktivitas terbaru (proyek baru, submit revisi, dan pembayaran lunas) dengan status badge warna.

### 4.5 Verification Gate Phase 4
- Jalankan seluruh test suite (`php artisan test`).
- Verifikasi alur end-to-end via browser agent: Login sebagai `owner` → cek KPI Dashboard → buka detail proyek Innovation → uji siklus revisi & pembayaran lunas.
