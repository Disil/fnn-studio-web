# Project Instructions & Architecture Rules

## 1. Project Overview & Tech Stack
- **Domain:** FNN Studio Project & Booking DBMS (Raya Kreatif Studio & Raya Kreatif Innovation — Ciracas, Jakarta Timur).
- **Backend & Frontend:** Laravel 13 + Livewire (sesuai rekomendasi starter kit Laravel).
- **Database:** PostgreSQL 18 (Single Source of Truth: `@schema.sql`).
- **Local Environment:** Arch Linux.

## 2. Database & Schema Rules (CRITICAL)
- **Single Source of Truth:** Seluruh tabel (`unit_bisnis`, `jenis_layanan`, `paket`, `klien`, `users`, `proyek`, `booking`, `pembayaran`, `revisi`), nama kolom (misal `users.nama`), tipe data, `CHECK` constraint, partial unique index, dan relasi FK **WAJIB** mengikuti `@schema.sql` secara persis.
- **No Duplication / Invention:** Dilarang mengarang nama kolom atau tabel baru di luar `@schema.sql` tanpa persetujuan eksplisit user.
- **PostgreSQL Compatibility:** Gunakan encoding `UTF8`, `GENERATED ALWAYS AS IDENTITY`, dan aksi `ON DELETE RESTRICT` / `CASCADE` / `SET NULL` persis seperti di `@schema.sql`.
- **Query Optimization:** Selalu gunakan eager loading (`with()`) untuk mencegah N+1 query pada dashboard dan halaman index.

## 3. Business Logic & Dual-Workflow Rules
Sistem mengelola dua unit bisnis dalam satu tabel induk `proyek`:
1. **Raya Kreatif Studio (Fotografi — Alur Booking):**
   - Wajib memiliki 1 record di tabel `booking` (`proyek_id` unique) untuk mengunci `tanggal_sesi`, `jam_mulai`, `jam_selesai`, dan `lokasi_sesi`.
   - Tidak menggunakan siklus revisi (`maks_revisi = 0`).
   - Status proyek: `pending` → `terjadwal` → `in_progress` → `selesai` (atau `dibatalkan`).
2. **Raya Kreatif Innovation (Multimedia, Video, Animasi 2D/3D, LMS/HSSE — Alur Produksi & Revisi):**
   - Tidak membuat record `booking`; perhitungan harga berdasarkan `kuantitas` sesuai satuan `paket` (`paket`, `menit`, atau `modul`) dan `tenggat_waktu`.
   - Menggunakan tabel `revisi` untuk mencatat `revisi_ke`, `tautan_preview`, `catatan_klien`, dan `status_revisi` (`menunggu_review`, `perlu_perbaikan`, `disetujui`) hingga batas `maks_revisi`.
   - Status proyek: `pending` → `in_progress` ↔ `revisi` → `selesai` (atau `dibatalkan`).
3. **Aturan Penugasan Kru / Freelancer (HARD CONSTRAINT):**
   - Satu user/freelancer **hanya boleh memegang 1 proyek aktif** (`status IN ('in_progress', 'revisi')`) pada satu waktu (dikunci oleh `idx_one_active_project_per_freelancer`).
   - Dropdown penugasan kru di UI wajib memfilter `users` yang `is_active = TRUE` dan tidak sedang memegang proyek berstatus `in_progress` atau `revisi`.
4. **Pembayaran (`pembayaran`):**
   - Mendukung termin bertahap (`dp`, `termin`, `pelunasan`) per proyek dengan verifikasi status (`belum_bayar`, `menunggu_verifikasi`, `lunas`, `gagal`, `refund`).

## 4. Authentication & Role-Based Access Control (RBAC)
Autentikasi menggunakan tabel `users` (`email`, `password`, `role`, `is_active`). **Tidak ada form registrasi publik untuk internal user.**
- **`owner`:** Akses penuh ke seluruh modul CRUD, verifikasi pembayaran, laporan keuangan, dan **User Management** (`users`).
- **`staff`:** Mengelola operasional harian (`klien`, `proyek`, `booking`, `revisi`, `pembayaran`), namun tidak dapat mengelola/menghapus akun `owner` atau `staff` lain.
- **`freelance`:** Hanya dapat melihat daftar proyek yang ditugaskan kepadanya (`assigned_user_id = auth()->id()`), mengunggah tautan draft ke `revisi`, dan memperbarui progres status tugasnya.

## 5. UI/UX & Routing Standards
- **Master Layout (Internal):** Sidebar kiri tetap/collapsible (menu dinamis sesuai `role`) + Topbar (judul halaman, info user, logout).
- **Dashboard (`/dashboard`):**
  - *KPI Cards:* Proyek Aktif, Jadwal Booking Minggu Ini, Total Klien, Total Pendapatan Lunas (`status_pembayaran = 'lunas'`).
  - *Tengah:* Grafik/ringkasan distribusi status `proyek` + daftar jadwal `booking` terdekat (`tanggal_sesi >= today`).
  - *Bawah:* Tabel 5–10 aktivitas proyek/pembayaran/revisi terbaru dengan status badge.
- **Halaman CRUD (Livewire / Resource):**
  - *Index:* Search, filter status/unit bisnis, pagination, dan badge warna.
  - *Form Create/Edit:* Validasi server-side (Form Request / Livewire Rules), error di bawah field, dropdown relasi hanya mengambil data valid/aktif.
  - *Delete:* Wajib modal konfirmasi sebelum eksekusi.
- **Form Pemesanan Klien Publik (`/order` atau `/booking`):**
  - Wizard 4 langkah: **1. Pilih Unit & Paket** → **2. Detail Jadwal** (pilih tanggal & slot jam jika unit *Studio*, atau isi kuantitas & tenggat jika unit *Innovation*) → **3. Isi Data Klien** (`klien`) → **4. Konfirmasi & Ringkasan Invoice DP**.

## 6. Agent Execution & Workflow Rules
- **Plan First:** Rujuk atau perbarui `implementation_plan.md` sebelum menulis kode fitur baru.
- **Incremental Slices:** Selesaikan per modul secara utuh (Migration & Model → Logic/Service → Livewire/View → Feature Test) sebelum lanjut ke modul berikutnya.
- **Verification:** Jalankan `php artisan migrate:fresh --seed` dan `php artisan test` setelah setiap perubahan skema/fitur, serta cek tampilan di browser sebelum menutup tugas.
