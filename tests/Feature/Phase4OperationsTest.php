<?php

namespace Tests\Feature;

use App\Livewire\Pembayaran\PembayaranIndex;
use App\Livewire\Proyek\ProyekDetail;
use App\Livewire\Proyek\ProyekIndex;
use App\Models\Booking;
use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\Revisi;
use App\Models\UnitBisnis;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class Phase4OperationsTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $staff;

    private User $freelanceA;

    private User $freelanceB;

    private Klien $klien;

    private Paket $paketStudio;

    private Paket $paketInnovation;

    protected function setUp(): void
    {
        parent::setUp();

        $studio = UnitBisnis::create([
            'nama_unit' => 'Raya Kreatif Studio',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);
        $innovation = UnitBisnis::create([
            'nama_unit' => 'Raya Kreatif Innovation',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);

        $layananStudio = JenisLayanan::create([
            'unit_id' => $studio->id,
            'kode' => 'FOTO-WISUDA',
            'nama' => 'Fotografi Wisuda',
        ]);
        $layananInnovation = JenisLayanan::create([
            'unit_id' => $innovation->id,
            'kode' => 'VID-ANIMASI',
            'nama' => 'Video Animasi 2D/3D',
        ]);

        $this->paketStudio = Paket::create([
            'jenis_layanan_id' => $layananStudio->id,
            'harga_dasar' => 750000,
            'satuan' => 'paket',
            'deskripsi' => 'Paket Wisuda',
        ]);
        $this->paketInnovation = Paket::create([
            'jenis_layanan_id' => $layananInnovation->id,
            'harga_dasar' => 1500000,
            'satuan' => 'menit',
            'deskripsi' => 'Paket Animasi',
        ]);

        $this->klien = Klien::create([
            'nama' => 'PT Klien Uji',
            'email' => 'klien@uji.test',
            'nomor_telepon' => '08123456789',
        ]);

        $this->owner = User::create([
            'nama' => 'Owner Uji',
            'email' => 'owner@uji.test',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->staff = User::create([
            'nama' => 'Staff Uji',
            'email' => 'staff@uji.test',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->freelanceA = User::create([
            'nama' => 'Freelance Alpha',
            'email' => 'alpha@uji.test',
            'password' => Hash::make('password'),
            'role' => 'freelance',
            'is_active' => true,
        ]);

        $this->freelanceB = User::create([
            'nama' => 'Freelance Beta',
            'email' => 'beta@uji.test',
            'password' => Hash::make('password'),
            'role' => 'freelance',
            'is_active' => true,
        ]);
    }

    public function test_proyek_index_filters_and_freelance_scope(): void
    {
        $proyekStudio = Proyek::create([
            'kode_proyek' => 'PRJ-STD-101',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketStudio->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Sesi Foto Studio Alpha',
            'kuantitas' => 1,
            'total_harga' => 750000,
            'maks_revisi' => 0,
            'status' => 'terjadwal',
        ]);

        $proyekInnovation = Proyek::create([
            'kode_proyek' => 'PRJ-INV-102',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceB->id,
            'judul_proyek' => 'Video Animasi Beta',
            'kuantitas' => 2,
            'total_harga' => 3000000,
            'maks_revisi' => 3,
            'status' => 'in_progress',
        ]);

        // Owner sees both and can filter by status & search
        Livewire::actingAs($this->owner)
            ->test(ProyekIndex::class)
            ->assertSee('PRJ-STD-101')
            ->assertSee('PRJ-INV-102')
            ->set('filterStatus', 'in_progress')
            ->assertDontSee('PRJ-STD-101')
            ->assertSee('PRJ-INV-102')
            ->set('filterStatus', '')
            ->set('search', 'PRJ-STD-101')
            ->assertSee('PRJ-STD-101')
            ->assertDontSee('PRJ-INV-102');

        // Freelance A only sees PRJ-STD-101
        Livewire::actingAs($this->freelanceA)
            ->test(ProyekIndex::class)
            ->assertSee('PRJ-STD-101')
            ->assertDontSee('PRJ-INV-102');

        // Freelance A cannot access Freelance B's project detail
        $this->actingAs($this->freelanceA)
            ->get(route('proyek.show', $proyekInnovation))
            ->assertForbidden();

        // Freelance A can access own project detail
        $this->actingAs($this->freelanceA)
            ->get(route('proyek.show', $proyekStudio))
            ->assertOk();
    }

    public function test_crew_assignment_filters_busy_users_and_handles_constraint(): void
    {
        // Freelance A already holds an in_progress project
        Proyek::create([
            'kode_proyek' => 'PRJ-INV-201',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Proyek Sibuk A',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'in_progress',
        ]);

        $pendingProject = Proyek::create([
            'kode_proyek' => 'PRJ-INV-202',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => null,
            'judul_proyek' => 'Proyek Baru',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'pending',
        ]);

        Livewire::actingAs($this->owner)
            ->test(ProyekDetail::class, ['proyek' => $pendingProject])
            ->assertDontSee('Freelance Alpha')
            ->assertSee('Freelance Beta')
            // Attempting to assign busy Freelance Alpha fails cleanly with validation error
            ->set('assigned_user_id', (string) $this->freelanceA->id)
            ->set('status', 'in_progress')
            ->call('updateProjectAssignment')
            ->assertHasErrors('assigned_user_id')
            // Assigning available Freelance Beta succeeds
            ->set('assigned_user_id', (string) $this->freelanceB->id)
            ->set('status', 'in_progress')
            ->call('updateProjectAssignment')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('proyek', [
            'id' => $pendingProject->id,
            'assigned_user_id' => $this->freelanceB->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_studio_booking_workflow_reschedule_and_status_update(): void
    {
        $proyekStudio = Proyek::create([
            'kode_proyek' => 'PRJ-STD-301',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketStudio->id,
            'judul_proyek' => 'Wisuda Studio',
            'kuantitas' => 1,
            'total_harga' => 750000,
            'maks_revisi' => 0,
            'status' => 'terjadwal',
        ]);

        Booking::create([
            'proyek_id' => $proyekStudio->id,
            'tanggal_sesi' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'lokasi_sesi' => 'Studio Ciracas, Jakarta Timur',
            'status_kehadiran' => 'dijadwalkan',
        ]);

        $newDate = now()->addDays(5)->toDateString();

        Livewire::actingAs($this->staff)
            ->test(ProyekDetail::class, ['proyek' => $proyekStudio])
            ->set('status_kehadiran', 'reschedule')
            ->set('tanggal_sesi', $newDate)
            ->set('jam_mulai', '13:00')
            ->set('jam_selesai', '15:00')
            ->set('catatan_booking', 'Reschedule permintaan klien')
            ->call('updateBooking')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('booking', [
            'proyek_id' => $proyekStudio->id,
            'status_kehadiran' => 'reschedule',
            'tanggal_sesi' => $newDate,
        ]);
        $this->assertDatabaseMissing('revisi', [
            'proyek_id' => $proyekStudio->id,
        ]);
    }

    public function test_innovation_revision_workflow_and_payment_verification(): void
    {
        $proyekInv = Proyek::create([
            'kode_proyek' => 'PRJ-INV-401',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Animasi Revisi Test',
            'kuantitas' => 2,
            'total_harga' => 3000000,
            'maks_revisi' => 2,
            'status' => 'in_progress',
        ]);

        // 1. Freelancer submits draft #1
        Livewire::actingAs($this->freelanceA)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->set('tautan_preview', 'https://drive.google.com/draft-1')
            ->call('submitDraftRevision')
            ->assertHasNoErrors();

        $rev1 = Revisi::where('proyek_id', $proyekInv->id)->where('revisi_ke', 1)->firstOrFail();
        $this->assertEquals($this->freelanceA->id, $rev1->submitted_by);
        $this->assertEquals('menunggu_review', $rev1->status_revisi);

        // 2. Owner reviews draft #1 as perlu_perbaikan -> project becomes revisi
        Livewire::actingAs($this->owner)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->set("reviewNotes.{$rev1->id}", 'Perbaiki warna intro')
            ->call('reviewRevision', $rev1->id, 'perlu_perbaikan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('revisi', [
            'id' => $rev1->id,
            'status_revisi' => 'perlu_perbaikan',
            'catatan_klien' => 'Perbaiki warna intro',
        ]);
        $this->assertDatabaseHas('proyek', [
            'id' => $proyekInv->id,
            'status' => 'revisi',
        ]);

        // 3. Freelancer submits draft #2 (auto-increment revisi_ke = 2)
        Livewire::actingAs($this->freelanceA)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->set('tautan_preview', 'https://drive.google.com/draft-2')
            ->call('submitDraftRevision')
            ->assertHasNoErrors();

        $rev2 = Revisi::where('proyek_id', $proyekInv->id)->where('revisi_ke', 2)->firstOrFail();

        Livewire::actingAs($this->freelanceA)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->set('tautan_preview', 'https://drive.google.com/draft-3')
            ->call('submitDraftRevision')
            ->assertHasErrors('tautan_preview');

        $this->assertDatabaseMissing('revisi', [
            'proyek_id' => $proyekInv->id,
            'revisi_ke' => 3,
        ]);

        // 4. Owner approves draft #2 -> project becomes selesai
        Livewire::actingAs($this->owner)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->call('reviewRevision', $rev2->id, 'disetujui')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('revisi', [
            'id' => $rev2->id,
            'status_revisi' => 'disetujui',
        ]);
        $this->assertDatabaseHas('proyek', [
            'id' => $proyekInv->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseMissing('booking', [
            'proyek_id' => $proyekInv->id,
        ]);

        // 5. Owner adds termin payment and verifies lunas
        Livewire::actingAs($this->owner)
            ->test(ProyekDetail::class, ['proyek' => $proyekInv])
            ->set('jenis_pembayaran', 'dp')
            ->set('jumlah_pembayaran', '1500000')
            ->set('metode_pembayaran', 'transfer_bank')
            ->call('addPayment')
            ->assertHasNoErrors();

        $payment = Pembayaran::where('proyek_id', $proyekInv->id)->firstOrFail();
        $this->assertEquals('belum_bayar', $payment->status_pembayaran);

        Livewire::actingAs($this->owner)
            ->test(PembayaranIndex::class)
            ->call('verifyPayment', $payment->id)
            ->assertHasNoErrors();

        $payment->refresh();
        $this->assertEquals('lunas', $payment->status_pembayaran);
        $this->assertNotNull($payment->tanggal_bayar);
        $this->assertEquals(1500000.0, $proyekInv->fresh()->sisaTagihan());
    }

    public function test_dashboard_service_and_page_render_kpis_and_analytics(): void
    {
        $proyek = Proyek::create([
            'kode_proyek' => 'PRJ-STD-501',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketStudio->id,
            'judul_proyek' => 'Dashboard Studio Test',
            'kuantitas' => 1,
            'total_harga' => 750000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        Booking::create([
            'proyek_id' => $proyek->id,
            'tanggal_sesi' => now()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
            'lokasi_sesi' => 'Studio Ciracas',
            'status_kehadiran' => 'dijadwalkan',
        ]);

        Pembayaran::create([
            'proyek_id' => $proyek->id,
            'nomor_invoice' => 'INV-DASH-001',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 375000,
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
        ]);

        $service = app(DashboardService::class);
        $kpis = $service->getKpis($this->owner);

        $this->assertEquals(1, $kpis['proyek_aktif']);
        $this->assertEquals(1, $kpis['booking_minggu_ini']);
        $this->assertEquals(1, $kpis['total_klien']);
        $this->assertEquals(375000.0, $kpis['pendapatan_lunas_bulan_ini']);

        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Proyek Aktif')
            ->assertSee('Booking Minggu Ini')
            ->assertSee('Pendapatan Lunas (Bulan Ini)')
            ->assertSee('PRJ-STD-501')
            ->assertSee('INV-DASH-001');
    }

    public function test_database_rejects_a_second_active_project_for_the_same_freelancer(): void
    {
        Proyek::create([
            'kode_proyek' => 'PRJ-INV-601',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Proyek Revisi Aktif',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'revisi',
        ]);

        $this->expectException(UniqueConstraintViolationException::class);

        Proyek::create([
            'kode_proyek' => 'PRJ-INV-602',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Proyek Aktif Kedua',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'in_progress',
        ]);
    }

    public function test_dashboard_kpis_are_scoped_to_each_role(): void
    {
        $freelanceProject = Proyek::create([
            'kode_proyek' => 'PRJ-INV-701',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'assigned_user_id' => $this->freelanceA->id,
            'judul_proyek' => 'Proyek Freelance Dashboard',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'in_progress',
        ]);
        $freelanceClient = Klien::create([
            'nama' => 'Klien Freelance Dashboard',
            'email' => 'dashboard.freelance@uji.test',
        ]);
        $staffProject = Proyek::create([
            'kode_proyek' => 'PRJ-STD-702',
            'klien_id' => $freelanceClient->id,
            'paket_id' => $this->paketStudio->id,
            'judul_proyek' => 'Proyek Staff Dashboard',
            'kuantitas' => 1,
            'total_harga' => 750000,
            'maks_revisi' => 0,
            'status' => 'in_progress',
        ]);

        foreach ([$freelanceProject, $staffProject] as $index => $project) {
            Booking::create([
                'proyek_id' => $project->id,
                'tanggal_sesi' => now()->startOfWeek()->addDays(2)->toDateString(),
                'jam_mulai' => $index === 0 ? '09:00' : '13:00',
                'jam_selesai' => $index === 0 ? '11:00' : '15:00',
                'lokasi_sesi' => 'Studio Ciracas',
                'status_kehadiran' => 'dijadwalkan',
            ]);

            Pembayaran::create([
                'proyek_id' => $project->id,
                'nomor_invoice' => "INV-DASH-ROLE-70{$index}",
                'jenis_pembayaran' => 'dp',
                'jumlah' => $index === 0 ? 100000 : 250000,
                'metode_pembayaran' => 'qris',
                'status_pembayaran' => 'lunas',
                'tanggal_bayar' => now(),
            ]);
        }

        $service = app(DashboardService::class);
        $ownerKpis = $service->getKpis($this->owner);
        $staffKpis = $service->getKpis($this->staff);
        $freelanceKpis = $service->getKpis($this->freelanceA);

        $this->assertSame(2, $ownerKpis['proyek_aktif']);
        $this->assertSame(2, $ownerKpis['booking_minggu_ini']);
        $this->assertSame(2, $ownerKpis['total_klien']);
        $this->assertSame(350000.0, $ownerKpis['pendapatan_lunas_bulan_ini']);
        $this->assertSame($ownerKpis, $staffKpis);
        $this->assertSame(1, $freelanceKpis['proyek_aktif']);
        $this->assertSame(1, $freelanceKpis['booking_minggu_ini']);
        $this->assertSame(1, $freelanceKpis['total_klien']);
        $this->assertSame(100000.0, $freelanceKpis['pendapatan_lunas_bulan_ini']);

        $this->actingAs($this->owner)->get(route('dashboard'))->assertOk();
        $this->actingAs($this->staff)->get(route('dashboard'))->assertOk();
        $this->actingAs($this->freelanceA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('PRJ-INV-701')
            ->assertDontSee('PRJ-STD-702');
    }

    public function test_failed_payment_cannot_be_verified_as_paid(): void
    {
        $project = Proyek::create([
            'kode_proyek' => 'PRJ-PAY-801',
            'klien_id' => $this->klien->id,
            'paket_id' => $this->paketInnovation->id,
            'judul_proyek' => 'Proyek Pembayaran Gagal',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'pending',
        ]);
        $payment = Pembayaran::create([
            'proyek_id' => $project->id,
            'nomor_invoice' => 'INV-PAY-801',
            'jenis_pembayaran' => 'dp',
            'jumlah' => 500000,
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'gagal',
        ]);

        Livewire::actingAs($this->owner)
            ->test(PembayaranIndex::class)
            ->call('verifyPayment', $payment->id)
            ->assertHasErrors('payment');

        $this->assertDatabaseHas('pembayaran', [
            'id' => $payment->id,
            'status_pembayaran' => 'gagal',
            'tanggal_bayar' => null,
        ]);
    }
}
