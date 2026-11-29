<?php

namespace Tests\Feature;

use App\Models\Klien;
use App\Models\Paket;
use App\Models\Proyek;
use App\Models\User;
use App\Models\JenisLayanan;
use App\Models\UnitBisnis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FreelancerConstraintTest extends TestCase
{
    use RefreshDatabase;

    private User $freelancer;
    private Klien $klien;
    private Paket $paket;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat data pendukung
        $unit = UnitBisnis::create([
            'nama_unit' => 'Test Unit',
            'lokasi' => 'Test Lokasi',
        ]);

        $jenis = JenisLayanan::create([
            'unit_id' => $unit->id,
            'kode' => 'TST',
            'nama' => 'Test Layanan',
        ]);

        $this->paket = Paket::create([
            'jenis_layanan_id' => $jenis->id,
            'harga_dasar' => 1000000,
            'satuan' => 'paket',
            'deskripsi' => 'Paket test',
        ]);

        $this->klien = Klien::create([
            'nama' => 'Klien Test',
            'email' => 'klien@test.com',
        ]);

        $this->freelancer = User::create([
            'nama' => 'Freelancer Test',
            'password' => 'password',
            'role' => 'freelance',
            'email' => 'freelancer@test.com',
            'is_active' => true,
        ]);
    }

    /**
     * Test: Freelancer bisa di-assign ke proyek aktif pertama (in_progress).
     */
    public function test_freelancer_can_be_assigned_to_first_active_project(): void
    {
        $proyek = Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Test 1',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        $this->assertDatabaseHas('proyek', [
            'id' => $proyek->id,
            'assigned_user_id' => $this->freelancer->id,
            'status' => 'in_progress',
        ]);
    }

    /**
     * Test: Partial unique index menolak assign freelancer yg sama ke proyek in_progress kedua.
     */
    public function test_freelancer_cannot_hold_two_in_progress_projects(): void
    {
        // Proyek pertama in_progress
        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Test 1',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        // Proyek kedua in_progress — harus ditolak oleh PostgreSQL
        $this->expectException(\Illuminate\Database\QueryException::class);

        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-002',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Test 2',
            'kuantitas' => 1,
            'total_harga' => 500000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);
    }

    /**
     * Test: Partial unique index menolak assign freelancer ke proyek 'revisi' jika sudah punya 'in_progress'.
     */
    public function test_freelancer_cannot_hold_in_progress_and_revisi(): void
    {
        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek In Progress',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 3,
            'status' => 'in_progress',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-002',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Revisi',
            'kuantitas' => 1,
            'total_harga' => 500000,
            'maks_revisi' => 3,
            'status' => 'revisi',
        ]);
    }

    /**
     * Test: Freelancer BOLEH pegang proyek 'pending' dan 'in_progress' bersamaan
     * (partial index hanya berlaku untuk in_progress/revisi).
     */
    public function test_freelancer_can_hold_pending_and_active_project(): void
    {
        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Aktif',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        // Proyek pending — harus berhasil
        $proyek2 = Proyek::create([
            'kode_proyek' => 'PRJ-TEST-002',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Pending',
            'kuantitas' => 1,
            'total_harga' => 500000,
            'maks_revisi' => 0,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('proyek', [
            'id' => $proyek2->id,
            'status' => 'pending',
            'assigned_user_id' => $this->freelancer->id,
        ]);
    }

    /**
     * Test: Freelancer BOLEH pegang proyek 'selesai' dan 'in_progress' bersamaan.
     */
    public function test_freelancer_can_hold_completed_and_active_project(): void
    {
        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Selesai',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'selesai',
        ]);

        $proyekActive = Proyek::create([
            'kode_proyek' => 'PRJ-TEST-002',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Aktif Baru',
            'kuantitas' => 1,
            'total_harga' => 500000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        $this->assertDatabaseHas('proyek', [
            'id' => $proyekActive->id,
            'status' => 'in_progress',
            'assigned_user_id' => $this->freelancer->id,
        ]);
    }

    /**
     * Test: Scope availableFreelancers() exclude freelancer yg sedang in_progress/revisi.
     */
    public function test_available_freelancers_scope(): void
    {
        // freelancer baru yang available
        $freelancer2 = User::create([
            'nama' => 'Freelancer Available',
            'password' => 'password',
            'role' => 'freelance',
            'email' => 'available@test.com',
            'is_active' => true,
        ]);

        // freelancer non-aktif
        User::create([
            'nama' => 'Freelancer Inactive',
            'password' => 'password',
            'role' => 'freelance',
            'email' => 'inactive@test.com',
            'is_active' => false,
        ]);

        // Assign $this->freelancer ke proyek in_progress
        Proyek::create([
            'kode_proyek' => 'PRJ-TEST-001',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paket->id,
            'assigned_user_id' => $this->freelancer->id,
            'judul_proyek' => 'Proyek Aktif',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        $available = User::availableFreelancers()->get();

        // Hanya freelancer2 yang available
        $this->assertCount(1, $available);
        $this->assertEquals($freelancer2->id, $available->first()->id);

        // $this->freelancer TIDAK ada di daftar (sedang in_progress)
        $this->assertFalse($available->contains('id', $this->freelancer->id));
    }
}
