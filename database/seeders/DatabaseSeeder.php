<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // 1. UNIT BISNIS
        // =====================================================================
        $studioId = DB::table('unit_bisnis')->insertGetId([
            'nama_unit' => 'Raya Kreatif Studio',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);

        $innovationId = DB::table('unit_bisnis')->insertGetId([
            'nama_unit' => 'Raya Kreatif Innovation',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);

        // =====================================================================
        // 2. JENIS LAYANAN
        // =====================================================================
        $now = Carbon::now();

        $wisudaId = DB::table('jenis_layanan')->insertGetId([
            'unit_id' => $studioId,
            'kode' => 'FOTO-WISUDA',
            'nama' => 'Fotografi Wisuda',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $produkId = DB::table('jenis_layanan')->insertGetId([
            'unit_id' => $studioId,
            'kode' => 'FOTO-PRODUK',
            'nama' => 'Fotografi Produk',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $preweddingId = DB::table('jenis_layanan')->insertGetId([
            'unit_id' => $studioId,
            'kode' => 'FOTO-PREWED',
            'nama' => 'Prewedding',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $animasiId = DB::table('jenis_layanan')->insertGetId([
            'unit_id' => $innovationId,
            'kode' => 'VID-ANIMASI',
            'nama' => 'Video Animasi 2D/3D',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $hsseId = DB::table('jenis_layanan')->insertGetId([
            'unit_id' => $innovationId,
            'kode' => 'VID-HSSE-LMS',
            'nama' => 'Video HSSE & LMS Interaktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 3. PAKET
        // =====================================================================
        $paketWisudaId = DB::table('paket')->insertGetId([
            'jenis_layanan_id' => $wisudaId,
            'harga_dasar' => 750000.00,
            'satuan' => 'paket',
            'deskripsi' => 'Paket foto wisuda indoor studio, 20 foto edit, soft & hard copy.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $paketProdukId = DB::table('paket')->insertGetId([
            'jenis_layanan_id' => $produkId,
            'harga_dasar' => 500000.00,
            'satuan' => 'paket',
            'deskripsi' => 'Paket foto produk 10 item, background putih, edit warna.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $paketPrewedId = DB::table('paket')->insertGetId([
            'jenis_layanan_id' => $preweddingId,
            'harga_dasar' => 3500000.00,
            'satuan' => 'paket',
            'deskripsi' => 'Paket prewedding outdoor 1 lokasi, 50 foto edit, album.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $paketAnimasiId = DB::table('paket')->insertGetId([
            'jenis_layanan_id' => $animasiId,
            'harga_dasar' => 1500000.00,
            'satuan' => 'menit',
            'deskripsi' => 'Video animasi 2D/3D per menit, termasuk storyboard dan voice over.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $paketHsseId = DB::table('paket')->insertGetId([
            'jenis_layanan_id' => $hsseId,
            'harga_dasar' => 2000000.00,
            'satuan' => 'modul',
            'deskripsi' => 'Modul LMS interaktif HSSE, termasuk kuis dan sertifikat.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 4. KLIEN
        // =====================================================================
        $klien1Id = DB::table('klien')->insertGetId([
            'nama' => 'PT Maju Bersama',
            'email' => 'admin@majubersama.co.id',
            'nomor_telepon' => '081234567890',
            'instagram' => '@majubersama',
            'lokasi' => 'Jakarta Selatan',
            'catatan' => 'Klien korporat untuk video HSSE.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $klien2Id = DB::table('klien')->insertGetId([
            'nama' => 'Anisa Rahma',
            'email' => 'anisa.rahma@gmail.com',
            'nomor_telepon' => '085678901234',
            'instagram' => '@anisarahma_',
            'lokasi' => 'Depok',
            'catatan' => 'Mahasiswa, booking wisuda.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $klien3Id = DB::table('klien')->insertGetId([
            'nama' => 'Budi Santoso & Dewi',
            'email' => 'budidewi.wed@gmail.com',
            'nomor_telepon' => '087712345678',
            'instagram' => '@budidewi_prewed',
            'lokasi' => 'Bekasi',
            'catatan' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $klien4Id = DB::table('klien')->insertGetId([
            'nama' => 'CV Kreatif Mandiri',
            'email' => 'info@kreatifmandiri.com',
            'nomor_telepon' => '02187654321',
            'instagram' => '@kreatifmandiri',
            'lokasi' => 'Tangerang',
            'catatan' => 'Butuh video animasi company profile.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $klien5Id = DB::table('klien')->insertGetId([
            'nama' => 'Toko Berkah Jaya',
            'email' => 'toko@berkahjaya.id',
            'nomor_telepon' => '081398765432',
            'instagram' => '@berkahjaya_official',
            'lokasi' => 'Ciracas, Jakarta Timur',
            'catatan' => 'Foto produk untuk katalog online.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 5. USERS (1 owner, 2 staff, 3 freelance)
        // =====================================================================
        $ownerId = DB::table('users')->insertGetId([
            'nama' => 'Fajar Nugroho',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'email' => 'fajar@fnnstudio.com',
            'keahlian' => 'Manajemen & Fotografi',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $staff1Id = DB::table('users')->insertGetId([
            'nama' => 'Rina Kartika',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'email' => 'rina@fnnstudio.com',
            'keahlian' => 'Administrasi & Keuangan',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $staff2Id = DB::table('users')->insertGetId([
            'nama' => 'Doni Prasetyo',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'email' => 'doni@fnnstudio.com',
            'keahlian' => 'Koordinator Proyek',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Freelance 1 — aktif, akan ditugaskan ke proyek in_progress
        $freelance1Id = DB::table('users')->insertGetId([
            'nama' => 'Andi Setiawan',
            'password' => Hash::make('password'),
            'role' => 'freelance',
            'email' => 'andi@freelance.com',
            'keahlian' => 'Animasi 3D & Motion Graphics',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Freelance 2 — aktif, available (tidak pegang proyek aktif)
        $freelance2Id = DB::table('users')->insertGetId([
            'nama' => 'Siti Nurhaliza',
            'password' => Hash::make('password'),
            'role' => 'freelance',
            'email' => 'siti@freelance.com',
            'keahlian' => 'Video Editing & Animasi 2D',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Freelance 3 — non-aktif
        $freelance3Id = DB::table('users')->insertGetId([
            'nama' => 'Reza Mahendra',
            'password' => Hash::make('password'),
            'role' => 'freelance',
            'email' => 'reza@freelance.com',
            'keahlian' => 'Fotografi & Videografi',
            'is_active' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 6. PROYEK (5 proyek campuran Studio & Innovation)
        // =====================================================================

        // Proyek 1: Studio — Wisuda (terjadwal, punya booking)
        $proyek1Id = DB::table('proyek')->insertGetId([
            'kode_proyek' => 'PRJ-STD-001',
            'klien_id' => $klien2Id,
            'paket_id' => $paketWisudaId,
            'assigned_user_id' => null,
            'judul_proyek' => 'Foto Wisuda Anisa - UNJ 2026',
            'kuantitas' => 1,
            'total_harga' => 750000.00,
            'maks_revisi' => 0,
            'status' => 'terjadwal',
            'tenggat_waktu' => null,
            'catatan_brief' => 'Toga merah, background studio biru.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Proyek 2: Studio — Prewedding (selesai)
        $proyek2Id = DB::table('proyek')->insertGetId([
            'kode_proyek' => 'PRJ-STD-002',
            'klien_id' => $klien3Id,
            'paket_id' => $paketPrewedId,
            'assigned_user_id' => null,
            'judul_proyek' => 'Prewedding Budi & Dewi - Taman Mini',
            'kuantitas' => 1,
            'total_harga' => 3500000.00,
            'maks_revisi' => 0,
            'status' => 'selesai',
            'tenggat_waktu' => null,
            'catatan_brief' => 'Konsep outdoor taman, pagi hari.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Proyek 3: Innovation — Animasi (in_progress, assigned ke freelance1)
        $proyek3Id = DB::table('proyek')->insertGetId([
            'kode_proyek' => 'PRJ-INV-001',
            'klien_id' => $klien4Id,
            'paket_id' => $paketAnimasiId,
            'assigned_user_id' => $freelance1Id,
            'judul_proyek' => 'Video Animasi Company Profile CV Kreatif',
            'kuantitas' => 3,
            'total_harga' => 4500000.00,
            'maks_revisi' => 3,
            'status' => 'in_progress',
            'tenggat_waktu' => Carbon::now()->addDays(30)->toDateString(),
            'catatan_brief' => 'Durasi 3 menit, gaya flat design, warna brand biru-orange.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Proyek 4: Innovation — HSSE LMS (pending)
        $proyek4Id = DB::table('proyek')->insertGetId([
            'kode_proyek' => 'PRJ-INV-002',
            'klien_id' => $klien1Id,
            'paket_id' => $paketHsseId,
            'assigned_user_id' => null,
            'judul_proyek' => 'Modul LMS HSSE PT Maju Bersama',
            'kuantitas' => 5,
            'total_harga' => 10000000.00,
            'maks_revisi' => 2,
            'status' => 'pending',
            'tenggat_waktu' => Carbon::now()->addDays(60)->toDateString(),
            'catatan_brief' => '5 modul interaktif, kuis di tiap akhir modul.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Proyek 5: Studio — Foto Produk (in_progress, tanpa assigned freelance — dikerjakan staff)
        $proyek5Id = DB::table('proyek')->insertGetId([
            'kode_proyek' => 'PRJ-STD-003',
            'klien_id' => $klien5Id,
            'paket_id' => $paketProdukId,
            'assigned_user_id' => null,
            'judul_proyek' => 'Foto Katalog Produk Toko Berkah Jaya',
            'kuantitas' => 1,
            'total_harga' => 500000.00,
            'maks_revisi' => 0,
            'status' => 'in_progress',
            'tenggat_waktu' => null,
            'catatan_brief' => '10 item produk makanan, background putih.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 7. BOOKING (untuk proyek Studio)
        // =====================================================================
        DB::table('booking')->insert([
            'proyek_id' => $proyek1Id,
            'tanggal_sesi' => Carbon::now()->addDays(7)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
            'lokasi_sesi' => 'Studio Ciracas, Jakarta Timur',
            'status_kehadiran' => 'dijadwalkan',
            'catatan_booking' => 'Datang 30 menit sebelumnya untuk persiapan.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('booking')->insert([
            'proyek_id' => $proyek2Id,
            'tanggal_sesi' => Carbon::now()->subDays(14)->toDateString(),
            'jam_mulai' => '06:00',
            'jam_selesai' => '10:00',
            'lokasi_sesi' => 'Taman Mini Indonesia Indah',
            'status_kehadiran' => 'hadir',
            'catatan_booking' => 'Sesi berjalan lancar.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 8. PEMBAYARAN
        // =====================================================================

        // DP proyek 1 (wisuda)
        DB::table('pembayaran')->insert([
            'proyek_id' => $proyek1Id,
            'nomor_invoice' => 'INV-2026-001',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 375000.00,
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => $now,
            'bukti_bayar_path' => null,
            'catatan' => 'DP 50% foto wisuda.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Pelunasan proyek 2 (prewedding — selesai)
        DB::table('pembayaran')->insert([
            'proyek_id' => $proyek2Id,
            'nomor_invoice' => 'INV-2026-002',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 1750000.00,
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => Carbon::now()->subDays(30),
            'bukti_bayar_path' => null,
            'catatan' => 'DP 50% prewedding.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('pembayaran')->insert([
            'proyek_id' => $proyek2Id,
            'nomor_invoice' => 'INV-2026-003',
            'jenis_pembayaran' => 'pelunasan',
            'jumlah' => 1750000.00,
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => Carbon::now()->subDays(7),
            'bukti_bayar_path' => null,
            'catatan' => 'Pelunasan prewedding.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // DP proyek 3 (animasi)
        DB::table('pembayaran')->insert([
            'proyek_id' => $proyek3Id,
            'nomor_invoice' => 'INV-2026-004',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 2250000.00,
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => Carbon::now()->subDays(5),
            'bukti_bayar_path' => null,
            'catatan' => 'DP 50% video animasi.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Tagihan DP proyek 4 (HSSE — belum bayar)
        DB::table('pembayaran')->insert([
            'proyek_id' => $proyek4Id,
            'nomor_invoice' => 'INV-2026-005',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 5000000.00,
            'metode_pembayaran' => null,
            'status_pembayaran' => 'belum_bayar',
            'tanggal_bayar' => null,
            'bukti_bayar_path' => null,
            'catatan' => 'DP 50% modul LMS HSSE.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // =====================================================================
        // 9. REVISI (untuk proyek Innovation — animasi)
        // =====================================================================
        DB::table('revisi')->insert([
            'proyek_id' => $proyek3Id,
            'revisi_ke' => 1,
            'tautan_preview' => 'https://drive.google.com/file/d/draft-animasi-v1',
            'catatan_klien' => 'Warna terlalu gelap, tolong cerahkan. Logo di intro kurang besar.',
            'status_revisi' => 'perlu_perbaikan',
            'submitted_by' => $freelance1Id,
            'reviewed_at' => Carbon::now()->subDays(2),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
