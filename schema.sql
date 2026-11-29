-- =========================================================================
-- FNN STUDIO DBMS SCHEMA
-- =========================================================================

-- =========================================================================
-- 1. MASTER KATALOG & UNIT BISNIS
-- =========================================================================

CREATE TABLE IF NOT EXISTS unit_bisnis (
    -- ada 2 toko
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_unit VARCHAR(100) NOT NULL,
    lokasi VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS jenis_layanan (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    unit_id INT NOT NULL REFERENCES unit_bisnis(id) ON DELETE RESTRICT,
    kode VARCHAR(50) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS paket (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    jenis_layanan_id INT NOT NULL REFERENCES jenis_layanan(id) ON DELETE RESTRICT,
    harga_dasar NUMERIC(15, 2) NOT NULL CHECK (harga_dasar > 0),
    satuan VARCHAR(20) CHECK (satuan IN ('paket', 'menit', 'modul')),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================================
-- 2. User management
-- =========================================================================

CREATE TABLE IF NOT EXISTS klien (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    nomor_telepon VARCHAR(20),
    instagram VARCHAR(150),
    lokasi TEXT,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
-- Users adalah owner, frelancer, atau staff
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama VARCHAR(250) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('owner', 'staff', 'freelance')),
    email VARCHAR(100) NOT NULL UNIQUE,
    keahlian VARCHAR(150),
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================================
-- 3. Inti aplikasi
-- =========================================================================
CREATE TABLE IF NOT EXISTS proyek (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    kode_proyek VARCHAR(30) NOT NULL UNIQUE,
    klien_id INT NOT NULL REFERENCES klien(id) ON DELETE RESTRICT,
    paket_id INT NOT NULL REFERENCES paket(id) ON DELETE RESTRICT,
    assigned_user_id INT REFERENCES users(id) ON DELETE SET NULL,
    judul_proyek VARCHAR(150) NOT NULL,
    kuantitas NUMERIC(10, 2) NOT NULL DEFAULT 1 CHECK (kuantitas > 0),
    total_harga NUMERIC(15, 2) NOT NULL CHECK (total_harga >= 0),
    maks_revisi INT NOT NULL DEFAULT 0 CHECK (maks_revisi >= 0),
    status VARCHAR(30) NOT NULL DEFAULT 'pending' CHECK (
        status IN ('pending', 'terjadwal', 'in_progress', 'revisi', 'selesai', 'dibatalkan')
    ),
    tenggat_waktu DATE,
    catatan_brief TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- ATURAN BISNIS KRITIS (PostgreSQL Partial Unique Index):
-- Memastikan 1 user/freelancer hanya bisa memegang 1 proyek aktif ('in_progress' atau 'revisi') pada satu waktu.
CREATE UNIQUE INDEX IF NOT EXISTS idx_one_active_project_per_freelancer
ON proyek (assigned_user_id)
WHERE status IN ('in_progress', 'revisi') AND assigned_user_id IS NOT NULL;

CREATE TABLE IF NOT EXISTS booking (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    proyek_id INT NOT NULL UNIQUE REFERENCES proyek(id) ON DELETE CASCADE,
    tanggal_sesi DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    lokasi_sesi VARCHAR(255) NOT NULL DEFAULT 'Studio Ciracas, Jakarta Timur',
    status_kehadiran VARCHAR(20) NOT NULL DEFAULT 'dijadwalkan' CHECK (
        status_kehadiran IN ('dijadwalkan', 'berlangsung', 'hadir', 'reschedule', 'batal')
    ),
    catatan_booking TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_waktu_sesi CHECK (jam_selesai > jam_mulai)
);

-- Mencegah bentrok jadwal di studio/lokasi yang sama pada tanggal dan jam yang sama
CREATE INDEX IF NOT EXISTS idx_booking_tanggal_jam ON booking (tanggal_sesi, jam_mulai, jam_selesai);

CREATE TABLE IF NOT EXISTS pembayaran (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    proyek_id INT NOT NULL REFERENCES proyek(id) ON DELETE RESTRICT,
    nomor_invoice VARCHAR(50) NOT NULL UNIQUE,
    jenis_pembayaran VARCHAR(20) NOT NULL CHECK (
        jenis_pembayaran IN ('dp', 'termin', 'pelunasan')
    ),
    jumlah NUMERIC(15, 2) NOT NULL CHECK (jumlah > 0),
    metode_pembayaran VARCHAR(30) CHECK (
        metode_pembayaran IN ('transfer_bank', 'qris', 'tunai')
    ),
    status_pembayaran VARCHAR(20) NOT NULL DEFAULT 'belum_bayar' CHECK (
        status_pembayaran IN ('belum_bayar', 'menunggu_verifikasi', 'lunas', 'gagal', 'refund')
    ),
    tanggal_bayar TIMESTAMP,
    bukti_bayar_path VARCHAR(255),
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS revisi (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    proyek_id INT NOT NULL REFERENCES proyek(id) ON DELETE CASCADE,
    revisi_ke INT NOT NULL CHECK (revisi_ke >= 1),
    tautan_preview TEXT NOT NULL, -- Link hasil render/draft untuk dicek klien
    catatan_klien TEXT,           -- Feedback bagian mana yang harus diubah
    status_revisi VARCHAR(25) NOT NULL DEFAULT 'menunggu_review' CHECK (
        status_revisi IN ('menunggu_review', 'perlu_perbaikan', 'disetujui')
    ),
    submitted_by INT REFERENCES users(id) ON DELETE SET NULL, -- Freelancer yang mengunggah draft
    reviewed_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_proyek_revisi_ke UNIQUE (proyek_id, revisi_ke)
);
