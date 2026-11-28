<?php

use App\Models\Contact;
use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\UnitBisnis;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

beforeEach(function (): void {
    Schema::create('unit_bisnis', function (Blueprint $table): void {
        $table->id();
        $table->string('nama_unit', 100);
        $table->string('lokasi')->nullable();
        $table->timestamps();
    });

    Schema::create('jenis_layanan', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('unit_id');
        $table->string('kode', 50)->unique();
        $table->string('nama', 100);
        $table->timestamps();
    });

    Schema::create('paket', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('jenis_layanan_id');
        $table->decimal('harga_dasar', 15, 2);
        $table->string('satuan', 20);
        $table->string('tipe', 20);
        $table->text('deskripsi')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    Schema::create('klien', function (Blueprint $table): void {
        $table->id();
        $table->string('nama_perusahaan', 100);
        $table->string('alamat')->nullable();
        $table->timestamps();
    });

    Schema::create('contact', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('klien_id')->nullable();
        $table->string('nama', 100);
        $table->string('jabatan', 50)->nullable();
        $table->string('nomor_telepon', 20)->nullable();
        $table->string('email', 150)->nullable()->unique();
        $table->timestamps();
    });
});

test('owner can search, create, and update a business unit', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $unit = UnitBisnis::query()->create([
        'nama_unit' => 'Studio Ciracas',
        'lokasi' => 'Jakarta Timur',
    ]);
    UnitBisnis::query()->create(['nama_unit' => 'Innovation']);

    $this->actingAs($owner)
        ->get(route('unit-bisnis.index', ['search' => 'ciracas']))
        ->assertOk()
        ->assertSee('Studio Ciracas')
        ->assertDontSee('Innovation');

    $this->post(route('unit-bisnis.store'), [
        'nama_unit' => 'Studio Baru',
        'lokasi' => 'Jakarta',
    ])->assertRedirect(route('unit-bisnis.index'));

    $this->assertDatabaseHas('unit_bisnis', [
        'nama_unit' => 'Studio Baru',
        'lokasi' => 'Jakarta',
    ]);

    $this->put(route('unit-bisnis.update', $unit), [
        'nama_unit' => 'Studio Pusat',
        'lokasi' => 'Ciracas',
    ])->assertRedirect(route('unit-bisnis.index'));

    $this->assertDatabaseHas('unit_bisnis', [
        'id' => $unit->getKey(),
        'nama_unit' => 'Studio Pusat',
    ]);
});

test('owner can render every resource index and form page', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $unit = UnitBisnis::query()->create(['nama_unit' => 'Studio']);
    JenisLayanan::query()->create([
        'unit_id' => $unit->getKey(),
        'kode' => 'PHOTO',
        'nama' => 'Fotografi',
    ]);
    $client = Klien::query()->create(['nama_perusahaan' => 'Klien Studio']);
    Contact::query()->create([
        'klien_id' => $client->getKey(),
        'nama' => 'PIC Klien',
    ]);

    $this->actingAs($owner);

    foreach ([
        'unit-bisnis.index',
        'unit-bisnis.create',
        'jenis-layanan.index',
        'jenis-layanan.create',
        'paket.index',
        'paket.create',
        'kliens.index',
        'kliens.create',
        'contacts.index',
        'contacts.create',
        'users.index',
        'users.create',
    ] as $routeName) {
        $this->get(route($routeName))->assertOk();
    }
});

test('owner can create services and packages using schema columns and valid price rules', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $unit = UnitBisnis::query()->create(['nama_unit' => 'Innovation']);

    $this->actingAs($owner)
        ->post(route('jenis-layanan.store'), [
            'unit_id' => $unit->getKey(),
            'kode' => 'VIDEO-'.Str::upper(Str::random(6)),
            'nama' => 'Video',
        ])
        ->assertRedirect(route('jenis-layanan.index'));

    $service = JenisLayanan::query()->firstOrFail();
    $payload = [
        'jenis_layanan_id' => $service->getKey(),
        'harga_dasar' => '1250000.00',
        'satuan' => 'menit',
        'tipe' => 'utama',
        'deskripsi' => 'Produksi video HSSE',
        'is_active' => '1',
    ];

    $this->post(route('paket.store'), $payload)
        ->assertRedirect(route('paket.index'));

    $this->assertDatabaseHas('paket', [
        'jenis_layanan_id' => $service->getKey(),
        'harga_dasar' => '1250000.00',
        'satuan' => 'menit',
        'tipe' => 'utama',
        'deskripsi' => 'Produksi video HSSE',
        'is_active' => true,
    ]);

    $this->from(route('paket.create'))
        ->post(route('paket.store'), [...$payload, 'harga_dasar' => '0'])
        ->assertRedirect(route('paket.create'))
        ->assertSessionHasErrors('harga_dasar');

    expect(Paket::query()->count())->toBe(1);
});

test('staff can manage clients and contacts while freelancers cannot access either resource', function () {
    $unit = UnitBisnis::query()->create(['nama_unit' => 'Studio']);
    $staff = User::factory()->create([
        'role' => 'staff',
        'unit_id' => $unit->getKey(),
    ]);

    $this->actingAs($staff)
        ->post(route('kliens.store'), [
            'nama_perusahaan' => 'Klien Studio',
            'alamat' => 'Ciracas',
        ])
        ->assertRedirect(route('kliens.index'));

    $client = Klien::query()->firstOrFail();
    $this->get(route('kliens.index'))
        ->assertOk()
        ->assertSee('Klien Studio');

    $this->post(route('contacts.store'), [
        'klien_id' => $client->getKey(),
        'nama' => 'Nadia PIC',
        'jabatan' => 'PIC',
        'nomor_telepon' => '081234567890',
        'email' => 'nadia@example.test',
    ])->assertRedirect(route('contacts.index'));

    $this->assertDatabaseHas('contact', [
        'klien_id' => $client->getKey(),
        'nama' => 'Nadia PIC',
        'jabatan' => 'PIC',
    ]);

    $freelancer = User::factory()->create(['role' => 'freelancer']);

    $this->actingAs($freelancer)
        ->get(route('kliens.index'))
        ->assertForbidden();

    $this->get(route('contacts.index'))
        ->assertForbidden();
});

test('only owners can manage users and role-specific data is limited to schema columns', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $unit = UnitBisnis::query()->create(['nama_unit' => 'Studio']);
    $this->actingAs($owner);

    $this->get(route('users.create'))
        ->assertOk()
        ->assertDontSee('name="jabatan"', false)
        ->assertDontSee('name="tipe_kontrak"', false);

    $staffPayload = [
        'username' => 'studio-staff',
        'email' => 'studio-staff@example.test',
        'password' => 'secure-password',
        'role' => 'staff',
        'unit_id' => $unit->getKey(),
        'keahlian' => 'ignored for staff',
        'jabatan' => 'ignored because column is absent',
        'tipe_kontrak' => 'ignored because column is absent',
    ];

    $this->post(route('users.store'), $staffPayload)
        ->assertRedirect(route('users.index'));

    $staff = User::query()->where('username', 'studio-staff')->firstOrFail();
    expect($staff->unit_id)->toBe($unit->getKey())
        ->and($staff->keahlian)->toBeNull()
        ->and(Hash::check('secure-password', $staff->password))->toBeTrue();

    $this->post(route('users.store'), [
        'username' => 'video-freelancer',
        'email' => 'video-freelancer@example.test',
        'password' => 'secure-password',
        'role' => 'freelancer',
        'keahlian' => 'Editing video',
        'unit_id' => $unit->getKey(),
    ])->assertRedirect(route('users.index'));

    $freelancer = User::query()->where('username', 'video-freelancer')->firstOrFail();
    expect($freelancer->unit_id)->toBeNull()
        ->and($freelancer->keahlian)->toBe('Editing video');
});

test('unauthenticated users are redirected and invalid user role data is rejected', function () {
    $this->get(route('users.index'))
        ->assertRedirect(route('login'));

    $owner = User::factory()->create(['role' => 'owner']);

    $this->actingAs($owner)
        ->from(route('users.create'))
        ->post(route('users.store'), [
            'username' => 'not-a-valid-role',
            'email' => 'invalid-role@example.test',
            'password' => 'secure-password',
            'role' => 'administrator',
        ])
        ->assertRedirect(route('users.create'))
        ->assertSessionHasErrors(['role']);

    $this->from(route('users.create'))
        ->post(route('users.store'), [
            'username' => 'staff-without-unit',
            'email' => 'staff-without-unit@example.test',
            'password' => 'secure-password',
            'role' => 'staff',
        ])
        ->assertRedirect(route('users.create'))
        ->assertSessionHasErrors(['unit_id']);
});
