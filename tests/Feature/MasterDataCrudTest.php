<?php

namespace Tests\Feature;

use App\Livewire\Katalog\KatalogIndex;
use App\Livewire\Klien\KlienIndex;
use App\Livewire\Users\UsersIndex;
use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Proyek;
use App\Models\UnitBisnis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;
    private User $freelance;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'nama' => 'Owner FNN',
            'email' => 'owner@fnnstudio.com',
            'password' => 'password',
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->staff = User::create([
            'nama' => 'Staff FNN',
            'email' => 'staff@fnnstudio.com',
            'password' => 'password',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->freelance = User::create([
            'nama' => 'Freelance FNN',
            'email' => 'freelance@fnnstudio.com',
            'password' => 'password',
            'role' => 'freelance',
            'is_active' => true,
        ]);
    }

    public function test_katalog_crud_and_filters_work_for_owner_and_staff(): void
    {
        $studio = UnitBisnis::create(['nama_unit' => 'Raya Kreatif Studio', 'lokasi' => 'Ciracas']);
        $innovation = UnitBisnis::create(['nama_unit' => 'Raya Kreatif Innovation', 'lokasi' => 'Ciracas']);

        $layananStudio = JenisLayanan::create([
            'unit_id' => $studio->id,
            'kode' => 'FOTO-WISUDA',
            'nama' => 'Fotografi Wisuda',
        ]);

        $layananInnov = JenisLayanan::create([
            'unit_id' => $innovation->id,
            'kode' => 'VID-ANIMASI',
            'nama' => 'Video Animasi 2D',
        ]);

        $paketStudio = Paket::create([
            'jenis_layanan_id' => $layananStudio->id,
            'harga_dasar' => 750000,
            'satuan' => 'paket',
            'deskripsi' => 'Paket Wisuda Studio',
        ]);

        $paketInnov = Paket::create([
            'jenis_layanan_id' => $layananInnov->id,
            'harga_dasar' => 1500000,
            'satuan' => 'menit',
            'deskripsi' => 'Paket Animasi Per Menit',
        ]);

        $this->actingAs($this->staff)
            ->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Paket Wisuda Studio')
            ->assertSee('Paket Animasi Per Menit');

        $this->actingAs($this->freelance)
            ->get(route('katalog.index'))
            ->assertForbidden();

        // Filter by satuan & unit
        Livewire::actingAs($this->owner)
            ->test(KatalogIndex::class)
            ->set('filterSatuan', 'menit')
            ->assertSee('Paket Animasi Per Menit')
            ->assertDontSee('Paket Wisuda Studio')
            ->set('filterSatuan', '')
            ->set('filterUnitId', (string) $studio->id)
            ->assertSee('Paket Wisuda Studio')
            ->assertDontSee('Paket Animasi Per Menit');

        // Create new Paket
        Livewire::actingAs($this->owner)
            ->test(KatalogIndex::class)
            ->call('openPaketModal')
            ->set('paketJenisLayananId', (string) $layananInnov->id)
            ->set('paketHargaDasar', '2000000')
            ->set('paketSatuan', 'modul')
            ->set('paketDeskripsi', 'Modul HSSE Interaktif')
            ->call('savePaket')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('paket', [
            'jenis_layanan_id' => $layananInnov->id,
            'satuan' => 'modul',
            'deskripsi' => 'Modul HSSE Interaktif',
        ]);

        // Edit existing Paket
        Livewire::actingAs($this->owner)
            ->test(KatalogIndex::class)
            ->call('openPaketModal', $paketStudio->id)
            ->set('paketHargaDasar', '800000')
            ->call('savePaket')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('paket', [
            'id' => $paketStudio->id,
            'harga_dasar' => '800000.00',
        ]);

        // Delete unused Paket
        Livewire::actingAs($this->owner)
            ->test(KatalogIndex::class)
            ->call('confirmDelete', 'paket', $paketInnov->id, 'Paket Animasi')
            ->call('executeDelete');

        $this->assertDatabaseMissing('paket', ['id' => $paketInnov->id]);
    }

    public function test_klien_crud_search_and_delete_confirmation(): void
    {
        $klien1 = Klien::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nomor_telepon' => '08123456789',
            'instagram' => '@budisantoso',
            'lokasi' => 'Jakarta Timur',
        ]);

        $klien2 = Klien::create([
            'nama' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'nomor_telepon' => '08987654321',
            'instagram' => '@sitirahma',
            'lokasi' => 'Depok',
        ]);

        $this->actingAs($this->staff)
            ->get(route('klien.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Rahma');

        // Search by instagram
        Livewire::actingAs($this->staff)
            ->test(KlienIndex::class)
            ->set('search', '@sitirahma')
            ->assertSee('Siti Rahma')
            ->assertDontSee('Budi Santoso');

        // Create Klien
        Livewire::actingAs($this->staff)
            ->test(KlienIndex::class)
            ->call('openCreateModal')
            ->set('nama', 'Andi Wijaya')
            ->set('email', 'andi@example.com')
            ->set('nomor_telepon', '08111222333')
            ->set('instagram', '@andiwijaya')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('klien', [
            'email' => 'andi@example.com',
            'instagram' => '@andiwijaya',
        ]);

        // Update Klien
        Livewire::actingAs($this->staff)
            ->test(KlienIndex::class)
            ->call('openEditModal', $klien1->id)
            ->set('nama', 'Budi Santoso Updated')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('klien', [
            'id' => $klien1->id,
            'nama' => 'Budi Santoso Updated',
        ]);

        // Delete Klien
        Livewire::actingAs($this->staff)
            ->test(KlienIndex::class)
            ->call('confirmDelete', $klien2->id)
            ->call('delete');

        $this->assertDatabaseMissing('klien', ['id' => $klien2->id]);
    }

    public function test_users_management_is_owner_only_and_supports_crud_and_toggle(): void
    {
        $this->actingAs($this->staff)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($this->freelance)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Owner FNN')
            ->assertSee('Staff FNN');

        // Create new freelancer
        Livewire::actingAs($this->owner)
            ->test(UsersIndex::class)
            ->call('openCreateModal')
            ->set('nama', 'Animator Baru')
            ->set('email', 'animator@fnnstudio.com')
            ->set('password', 'secret123')
            ->set('role', 'freelance')
            ->set('keahlian', 'Animasi 3D & Blender')
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $newUser = User::where('email', 'animator@fnnstudio.com')->firstOrFail();
        $this->assertTrue($newUser->is_active);
        $this->assertEquals('Animasi 3D & Blender', $newUser->keahlian);

        // Toggle is_active
        Livewire::actingAs($this->owner)
            ->test(UsersIndex::class)
            ->call('toggleActive', $newUser->id);

        $this->assertFalse($newUser->fresh()->is_active);
    }
}
