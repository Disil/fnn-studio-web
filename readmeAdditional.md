# Additional Information

## Akun Demo

Seeder menyediakan beberapa akun demo dengan password `password`:

| Peran | Email |
| --- | --- |
| Owner | `fajar@fnnstudio.com` |
| Staff | `rina@fnnstudio.com` |
| Staff | `doni@fnnstudio.com` |
| Freelance | `andi@freelance.com` |
| Freelance | `siti@freelance.com` |

Gunakan akun demo hanya pada lingkungan pengembangan atau pengujian.

## Routing Utama

| Route | Akses | Fungsi |
| --- | --- | --- |
| `/order` | Publik | Wizard pemesanan klien |
| `/login` | Tamu | Login pengguna internal |
| `/dashboard` | Internal | Ringkasan KPI dan aktivitas |
| `/proyek` | Owner, Staff, Freelance | Daftar proyek |
| `/katalog` | Owner, Staff | Manajemen layanan dan paket |
| `/klien` | Owner, Staff | Manajemen klien |
| `/booking` | Owner, Staff | Jadwal sesi Studio |
| `/pembayaran` | Owner, Staff | Manajemen dan verifikasi pembayaran |
| `/users` | Owner | Manajemen akun kru |

Aplikasi tidak menyediakan route registrasi publik. Akun internal dibuat oleh owner melalui modul manajemen pengguna.

## Perintah Pengembangan

```bash
# Menjalankan server Laravel dan Vite
composer run dev

# Menjalankan migrasi dan data awal
php artisan migrate:fresh --seed

# Menjalankan seluruh test
php artisan test

# Menjalankan test tertentu
php artisan test --compact tests/Feature/AuthAndRbacTest.php

# Membuat aset production
npm run build

# Memformat kode PHP
vendor/bin/pint --dirty --format agent
```

## Struktur Direktori

```text
app/
├── Http/          # Controller dan middleware
├── Livewire/      # Komponen UI interaktif
├── Models/        # Model Eloquent
├── Policies/      # Otorisasi
├── Providers/     # Service provider
└── Services/      # Logika bisnis dashboard dan modul

database/
├── migrations/    # Struktur tabel database
└── seeders/       # Data awal pengembangan

resources/
├── css/           # Styling aplikasi
├── js/            # Entry JavaScript
└── views/         # Blade view

routes/
└── web.php        # Route dan middleware aplikasi

tests/
├── Feature/       # Pengujian alur dan otorisasi
└── Unit/          # Pengujian unit
```

## Aturan Basis Data

`schema.sql` merupakan sumber struktur database utama dan harus dijadikan acuan saat mengubah skema. Pastikan perubahan tetap kompatibel dengan PostgreSQL, termasuk:

- Nama tabel dan kolom pada `schema.sql`
- `CHECK` constraint
- Foreign key dan aksi delete
- Partial unique index penugasan freelancer
- Tipe identitas PostgreSQL (`GENERATED ALWAYS AS IDENTITY`)

Migrasi Laravel juga harus mengikuti struktur dan aturan bisnis yang sama.

## Pengujian

Jalankan pengujian setelah perubahan fitur atau skema:

```bash
php artisan test
```

Pengujian mencakup autentikasi, RBAC, wizard pemesanan, CRUD master data, operasional proyek, dan batasan freelancer.
