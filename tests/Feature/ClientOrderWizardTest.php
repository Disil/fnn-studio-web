<?php

namespace Tests\Feature;

use App\Livewire\Order\ClientOrderWizard;
use App\Models\Booking;
use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\UnitBisnis;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClientOrderWizardTest extends TestCase
{
    use RefreshDatabase;

    private UnitBisnis $studio;
    private UnitBisnis $innovation;
    private JenisLayanan $layananStudio;
    private JenisLayanan $layananInnovation;
    private Paket $paketStudio;
    private Paket $paketInnovation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->studio = UnitBisnis::create([
            'nama_unit' => 'Raya Kreatif Studio',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);

        $this->innovation = UnitBisnis::create([
            'nama_unit' => 'Raya Kreatif Innovation',
            'lokasi' => 'Ciracas, Jakarta Timur',
        ]);

        $this->layananStudio = JenisLayanan::create([
            'unit_id' => $this->studio->id,
            'kode' => 'FOTO-WISUDA',
            'nama' => 'Fotografi Wisuda',
        ]);

        $this->layananInnovation = JenisLayanan::create([
            'unit_id' => $this->innovation->id,
            'kode' => 'VID-ANIMASI',
            'nama' => 'Video Animasi 2D/3D',
        ]);

        $this->paketStudio = Paket::create([
            'jenis_layanan_id' => $this->layananStudio->id,
            'harga_dasar' => 1000000.00,
            'satuan' => 'paket',
            'deskripsi' => 'Paket Wisuda Studio',
        ]);

        $this->paketInnovation = Paket::create([
            'jenis_layanan_id' => $this->layananInnovation->id,
            'harga_dasar' => 1500000.00,
            'satuan' => 'menit',
            'deskripsi' => 'Video Animasi per menit',
        ]);
    }

    public function test_public_order_route_is_accessible_without_login(): void
    {
        $this->get(route('order.create'))
            ->assertOk()
            ->assertSee('Form Pemesanan Layanan');
    }

    public function test_studio_order_wizard_creates_klien_proyek_booking_and_dp_pembayaran(): void
    {
        $sessionDate = Carbon::tomorrow()->format('Y-m-d');

        Livewire::test(ClientOrderWizard::class)
            // Step 1
            ->call('selectUnit', $this->studio->id)
            ->set('jenis_layanan_id', $this->layananStudio->id)
            ->set('paket_id', $this->paketStudio->id)
            ->call('nextStep')
            ->assertSet('step', 2)
            // Step 2 (Studio)
            ->set('tanggal_sesi', $sessionDate)
            ->set('jam_mulai', '09:00')
            ->set('jam_selesai', '11:00')
            ->set('lokasi_sesi', 'Studio Ciracas, Jakarta Timur')
            ->call('nextStep')
            ->assertSet('step', 3)
            // Step 3 (Klien)
            ->set('nama', 'Nadia Putri')
            ->set('email', 'nadia@example.com')
            ->set('nomor_telepon', '081234567890')
            ->set('instagram', '@nadiaputri')
            ->set('lokasi', 'Jakarta Timur')
            ->set('catatan_brief', 'Foto wisuda bersama keluarga.')
            ->call('nextStep')
            ->assertSet('step', 4)
            // Step 4 (Submit)
            ->call('submitOrder')
            ->assertSet('orderCompleted', true);

        $klien = Klien::where('email', 'nadia@example.com')->firstOrFail();
        $proyek = Proyek::where('klien_id', $klien->id)->firstOrFail();

        $this->assertEquals('pending', $proyek->status);
        $this->assertEquals(0, $proyek->maks_revisi);
        $this->assertEquals('1.00', $proyek->kuantitas);
        $this->assertEquals('1000000.00', $proyek->total_harga);

        $this->assertDatabaseHas('booking', [
            'proyek_id' => $proyek->id,
            'tanggal_sesi' => $sessionDate,
            'lokasi_sesi' => 'Studio Ciracas, Jakarta Timur',
            'status_kehadiran' => 'dijadwalkan',
        ]);

        $this->assertDatabaseHas('pembayaran', [
            'proyek_id' => $proyek->id,
            'jenis_pembayaran' => 'dp',
            'jumlah' => '500000.00',
            'status_pembayaran' => 'belum_bayar',
        ]);
    }

    public function test_studio_order_wizard_rejects_conflicting_booking_schedule(): void
    {
        $sessionDate = Carbon::tomorrow()->format('Y-m-d');

        $existingKlien = Klien::create([
            'nama' => 'Klien Pertama',
            'email' => 'pertama@example.com',
        ]);

        $existingProyek = Proyek::create([
            'kode_proyek' => 'PRJ-EXISTING-01',
            'klien_id' => $existingKlien->id,
            'paket_id' => $this->paketStudio->id,
            'judul_proyek' => 'Sesi Pertama',
            'kuantitas' => 1,
            'total_harga' => 1000000,
            'maks_revisi' => 0,
            'status' => 'terjadwal',
        ]);

        Booking::create([
            'proyek_id' => $existingProyek->id,
            'tanggal_sesi' => $sessionDate,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'lokasi_sesi' => 'Studio Ciracas, Jakarta Timur',
            'status_kehadiran' => 'dijadwalkan',
        ]);

        // Overlapping slot 11:00 - 13:00 should fail
        Livewire::test(ClientOrderWizard::class)
            ->call('selectUnit', $this->studio->id)
            ->set('jenis_layanan_id', $this->layananStudio->id)
            ->set('paket_id', $this->paketStudio->id)
            ->call('nextStep')
            ->set('tanggal_sesi', $sessionDate)
            ->set('jam_mulai', '11:00')
            ->set('jam_selesai', '13:00')
            ->set('lokasi_sesi', 'Studio Ciracas, Jakarta Timur')
            ->call('nextStep')
            ->assertHasErrors(['jam_mulai'])
            ->assertSet('step', 2);

        // Non-overlapping slot 12:00 - 14:00 should succeed
        Livewire::test(ClientOrderWizard::class)
            ->call('selectUnit', $this->studio->id)
            ->set('jenis_layanan_id', $this->layananStudio->id)
            ->set('paket_id', $this->paketStudio->id)
            ->call('nextStep')
            ->set('tanggal_sesi', $sessionDate)
            ->set('jam_mulai', '12:00')
            ->set('jam_selesai', '14:00')
            ->set('lokasi_sesi', 'Studio Ciracas, Jakarta Timur')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 3);
    }

    public function test_innovation_order_wizard_reuses_existing_klien_calculates_total_and_skips_booking(): void
    {
        $existingKlien = Klien::create([
            'nama' => 'PT Lama',
            'email' => 'korporat@example.com',
            'nomor_telepon' => '0811000011',
        ]);

        $deadline = Carbon::today()->addDays(14)->format('Y-m-d');

        Livewire::test(ClientOrderWizard::class)
            // Step 1
            ->call('selectUnit', $this->innovation->id)
            ->set('jenis_layanan_id', $this->layananInnovation->id)
            ->set('paket_id', $this->paketInnovation->id)
            ->call('nextStep')
            ->assertSet('step', 2)
            // Step 2 (Innovation)
            ->set('kuantitas', '3')
            ->set('tenggat_waktu', $deadline)
            ->call('nextStep')
            ->assertSet('step', 3)
            // Step 3 (Existing Klien Email)
            ->set('nama', 'PT Maju Bersama')
            ->set('email', 'korporat@example.com')
            ->set('nomor_telepon', '08119999888')
            ->set('catatan_brief', 'Video safety induction 3 menit.')
            ->call('nextStep')
            ->assertSet('step', 4)
            // Step 4 (Submit)
            ->call('submitOrder')
            ->assertSet('orderCompleted', true);

        // Klien count remains 1 and name/phone updated
        $this->assertEquals(1, Klien::where('email', 'korporat@example.com')->count());
        $this->assertEquals('PT Maju Bersama', $existingKlien->fresh()->nama);
        $this->assertEquals('08119999888', $existingKlien->fresh()->nomor_telepon);

        $proyek = Proyek::where('klien_id', $existingKlien->id)->firstOrFail();
        $this->assertEquals('pending', $proyek->status);
        $this->assertEquals('3.00', $proyek->kuantitas);
        $this->assertEquals('4500000.00', $proyek->total_harga);
        $this->assertEquals($deadline, $proyek->tenggat_waktu->format('Y-m-d'));

        // No booking row for Innovation
        $this->assertDatabaseMissing('booking', ['proyek_id' => $proyek->id]);

        // Automatic 50% DP invoice
        $this->assertDatabaseHas('pembayaran', [
            'proyek_id' => $proyek->id,
            'jenis_pembayaran' => 'dp',
            'jumlah' => '2250000.00',
            'status_pembayaran' => 'belum_bayar',
        ]);
    }
}
