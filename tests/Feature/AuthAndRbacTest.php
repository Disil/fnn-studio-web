<?php

namespace Tests\Feature;

use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\UnitBisnis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;
    private User $freelance;
    private User $inactiveUser;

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

        $this->inactiveUser = User::create([
            'nama' => 'Inactive User',
            'email' => 'inactive@fnnstudio.com',
            'password' => 'password',
            'role' => 'freelance',
            'is_active' => false,
        ]);
    }

    public function test_public_register_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_owner_staff_and_freelance_can_login(): void
    {
        foreach ([$this->owner, $this->staff, $this->freelance] as $user) {
            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            $response->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($user);

            $this->post('/logout')->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_inactive_user_cannot_login(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => $this->inactiveUser->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => $this->owner->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_only_owner_can_access_user_management_route(): void
    {
        $this->actingAs($this->owner)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Manajemen Kru');

        $this->actingAs($this->staff)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($this->freelance)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_freelance_cannot_access_operational_routes(): void
    {
        $routes = ['katalog.index', 'klien.index', 'booking.index', 'pembayaran.index'];

        foreach ($routes as $routeName) {
            $this->actingAs($this->freelance)
                ->get(route($routeName))
                ->assertForbidden();

            $this->actingAs($this->staff)
                ->get(route($routeName))
                ->assertOk();

            $this->actingAs($this->owner)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_sidebar_navigation_respects_user_role(): void
    {
        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Manajemen Kru')
            ->assertSee('Katalog Layanan');

        $this->actingAs($this->staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Manajemen Kru')
            ->assertSee('Katalog Layanan');

        $this->actingAs($this->freelance)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Manajemen Kru')
            ->assertDontSee('Katalog Layanan')
            ->assertSee('Tugas Proyek Saya');
    }

    public function test_user_policy_prevents_staff_from_managing_owner_or_other_staff(): void
    {
        $otherStaff = User::create([
            'nama' => 'Staff Lain',
            'email' => 'staff2@fnnstudio.com',
            'password' => 'password',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->assertTrue($this->owner->can('viewAny', User::class));
        $this->assertFalse($this->staff->can('viewAny', User::class));
        $this->assertFalse($this->staff->can('update', $this->owner));
        $this->assertFalse($this->staff->can('delete', $this->owner));
        $this->assertFalse($this->staff->can('update', $otherStaff));
        $this->assertFalse($this->staff->can('delete', $otherStaff));
    }

    public function test_proyek_visibility_and_policies(): void
    {
        $unit = UnitBisnis::create(['nama_unit' => 'Raya Kreatif Innovation', 'lokasi' => 'Ciracas']);
        $jenis = JenisLayanan::create(['unit_id' => $unit->id, 'kode' => 'VID', 'nama' => 'Animasi']);
        $paket = Paket::create(['jenis_layanan_id' => $jenis->id, 'harga_dasar' => 1500000, 'satuan' => 'menit']);
        $klien = Klien::create(['nama' => 'PT Test', 'email' => 'pt@test.com']);

        $assignedProject = Proyek::create([
            'kode_proyek' => 'PRJ-001',
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'assigned_user_id' => $this->freelance->id,
            'judul_proyek' => 'Proyek Milik Freelance',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'in_progress',
        ]);

        $otherProject = Proyek::create([
            'kode_proyek' => 'PRJ-002',
            'klien_id' => $klien->id,
            'paket_id' => $paket->id,
            'assigned_user_id' => null,
            'judul_proyek' => 'Proyek Lain',
            'kuantitas' => 1,
            'total_harga' => 1500000,
            'maks_revisi' => 2,
            'status' => 'pending',
        ]);

        $visible = Proyek::visibleTo($this->freelance)->get();
        $this->assertCount(1, $visible);
        $this->assertEquals($assignedProject->id, $visible->first()->id);

        $this->assertTrue($this->freelance->can('view', $assignedProject));
        $this->assertFalse($this->freelance->can('view', $otherProject));
        $this->assertFalse($this->freelance->can('viewAny', Pembayaran::class));
        $this->assertTrue($this->staff->can('viewAny', Pembayaran::class));
    }
}
