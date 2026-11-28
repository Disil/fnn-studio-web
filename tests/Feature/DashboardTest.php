<?php

use App\Models\Contact;
use App\Models\Deliverable;
use App\Models\JenisLayanan;
use App\Models\Kendala;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectRevision;
use App\Models\ProjectTahapan;
use App\Models\UnitBisnis;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

beforeEach(function (): void {
    Schema::create('unit_bisnis', function (Blueprint $table): void {
        $table->id();
        $table->string('nama_unit');
        $table->timestamps();
    });

    Schema::create('klien', function (Blueprint $table): void {
        $table->id();
        $table->string('nama_perusahaan');
        $table->timestamps();
    });

    Schema::create('contact', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('klien_id')->nullable();
        $table->string('nama');
        $table->string('jabatan')->nullable();
        $table->string('nomor_telepon', 20)->nullable();
        $table->string('email', 150)->nullable()->unique();
        $table->timestamps();
    });

    Schema::create('jenis_layanan', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('unit_id');
        $table->string('kode');
        $table->string('nama');
        $table->timestamps();
    });

    Schema::create('paket', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('jenis_layanan_id');
        $table->decimal('harga_dasar', 15, 2);
        $table->string('satuan');
        $table->string('tipe');
        $table->text('deskripsi')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    Schema::create('project', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('klien_id');
        $table->unsignedBigInteger('dibuat_oleh')->nullable();
        $table->string('status');
        $table->string('sumber');
        $table->text('lokasi')->nullable();
        $table->date('tanggal_mulai')->nullable();
        $table->date('tanggal_selesai')->nullable();
        $table->date('deadline')->nullable();
        $table->string('nomor_po')->nullable();
        $table->date('tanggal_po')->nullable();
        $table->text('link_dokumen_po')->nullable();
        $table->timestamps();
    });

    Schema::create('project_item', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->unsignedBigInteger('paket_id');
        $table->string('tipe_item');
        $table->unsignedInteger('kuantitas');
        $table->decimal('harga_satuan_snapshot', 15, 2);
        $table->timestamps();
    });

    Schema::create('project_contact', function (Blueprint $table): void {
        $table->unsignedBigInteger('project_id');
        $table->unsignedBigInteger('contact_id');
        $table->string('peran');
        $table->primary(['project_id', 'contact_id', 'peran']);
    });

    Schema::create('project_crew', function (Blueprint $table): void {
        $table->unsignedBigInteger('project_id');
        $table->unsignedBigInteger('user_id');
        $table->string('peran');
        $table->primary(['project_id', 'user_id']);
    });

    Schema::create('project_tahapan', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->string('nama_tahap');
        $table->unsignedInteger('urutan');
        $table->date('deadline_tahap')->nullable();
        $table->boolean('selesai')->default(false);
        $table->timestamps();
    });

    Schema::create('deliverable', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->unsignedInteger('versi');
        $table->string('judul');
        $table->text('link');
        $table->string('tipe');
        $table->string('tahap')->nullable();
        $table->boolean('tampil_ke_klien')->default(false);
        $table->timestampTz('tanggal_kirim')->useCurrent();
    });

    Schema::create('project_revision', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->string('jenis');
        $table->string('sumber_feedback')->nullable();
        $table->text('deskripsi');
        $table->string('status');
        $table->timestamps();
    });

    Schema::create('kendala', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->string('kategori');
        $table->text('deskripsi');
        $table->date('tanggal');
        $table->string('status');
        $table->timestamps();
    });

    Schema::create('payment', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->unsignedBigInteger('dicatat_oleh');
        $table->decimal('jumlah', 15, 2);
        $table->string('metode');
        $table->date('tanggal_bayar');
        $table->text('bukti')->nullable();
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
});

function createDashboardProject(array $attributes = [], ?int $unitId = null): Project
{
    $client = Klien::query()->create([
        'nama_perusahaan' => 'Client '.Str::uuid(),
    ]);

    $project = Project::query()->create(array_merge([
        'klien_id' => $client->getKey(),
        'status' => 'produksi',
        'sumber' => 'staff',
    ], $attributes));

    if ($unitId !== null) {
        $service = JenisLayanan::query()->create([
            'unit_id' => $unitId,
            'kode' => (string) Str::uuid(),
            'nama' => 'Service',
        ]);
        $package = Paket::query()->create([
            'jenis_layanan_id' => $service->getKey(),
            'harga_dasar' => 100,
            'satuan' => 'paket',
            'tipe' => 'utama',
            'is_active' => true,
        ]);

        $project->projectItems()->create([
            'paket_id' => $package->getKey(),
            'tipe_item' => 'utama',
            'kuantitas' => 1,
            'harga_satuan_snapshot' => 100,
        ]);
    }

    return $project;
}

test('redirects guests to login from the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('shows owner-wide project totals and monthly payments', function () {
    $this->travelTo('2026-06-15 12:00:00');
    $owner = User::factory()->create(['role' => 'owner']);
    $activeProject = createDashboardProject();
    createDashboardProject(['status' => 'menunggu_konfirmasi']);
    createDashboardProject(['status' => 'selesai']);

    Payment::query()->create([
        'project_id' => $activeProject->getKey(),
        'dicatat_oleh' => $owner->getKey(),
        'jumlah' => 125000,
        'metode' => 'transfer',
        'tanggal_bayar' => '2026-06-10',
    ]);
    Payment::query()->create([
        'project_id' => $activeProject->getKey(),
        'dicatat_oleh' => $owner->getKey(),
        'jumlah' => 900000,
        'metode' => 'transfer',
        'tanggal_bayar' => '2026-05-31',
    ]);

    $response = $this->actingAs($owner)->get(route('dashboard'));

    $response->assertOk()
        ->assertViewHas('metrics', function (array $metrics): bool {
            return $metrics[0]['value'] === 3
                && $metrics[1]['value'] === 2
                && $metrics[2]['value'] === 1
                && (float) $metrics[3]['value'] === 125000.0;
        })
        ->assertSee('Produk & Harga')
        ->assertSee('Pengguna & Kru')
        ->assertSee('Rp 125.000')
        ->assertDontSee('Rp 900.000');
});

test('limits staff dashboard metrics and menus to the staff unit', function () {
    $this->travelTo('2026-06-15 12:00:00');
    $unit = UnitBisnis::query()->create(['nama_unit' => 'Studio']);
    $otherUnit = UnitBisnis::query()->create(['nama_unit' => 'Innovation']);
    $staff = User::factory()->create([
        'role' => 'staff',
        'unit_id' => $unit->getKey(),
    ]);
    $ownProject = createDashboardProject(['status' => 'produksi'], $unit->getKey());
    $otherProject = createDashboardProject(['status' => 'menunggu_konfirmasi'], $otherUnit->getKey());

    Payment::query()->create([
        'project_id' => $ownProject->getKey(),
        'dicatat_oleh' => $staff->getKey(),
        'jumlah' => 75000,
        'metode' => 'transfer',
        'tanggal_bayar' => '2026-06-10',
    ]);
    Payment::query()->create([
        'project_id' => $otherProject->getKey(),
        'dicatat_oleh' => $staff->getKey(),
        'jumlah' => 999000,
        'metode' => 'transfer',
        'tanggal_bayar' => '2026-06-10',
    ]);

    $response = $this->actingAs($staff)->get(route('dashboard'));

    $response->assertOk()
        ->assertViewHas('metrics', function (array $metrics): bool {
            return $metrics[0]['value'] === 1
                && $metrics[1]['value'] === 1
                && $metrics[2]['value'] === 0
                && (float) $metrics[3]['value'] === 75000.0;
        })
        ->assertSee('Pembayaran')
        ->assertSee('Kontak')
        ->assertDontSee('Rp 999.000')
        ->assertDontSee('Paket')
        ->assertDontSee('Pengguna');
});

test('shows assigned work to freelancers without financial or contact data', function () {
    $freelancer = User::factory()->create(['role' => 'freelancer']);
    $assignedProject = createDashboardProject();
    $otherProject = createDashboardProject();
    $assignedProject->crew()->attach($freelancer->getKey(), ['peran' => 'editor']);

    ProjectTahapan::query()->create([
        'project_id' => $assignedProject->getKey(),
        'nama_tahap' => 'Editing',
        'urutan' => 1,
        'selesai' => false,
    ]);
    ProjectTahapan::query()->create([
        'project_id' => $otherProject->getKey(),
        'nama_tahap' => 'Rendering',
        'urutan' => 1,
        'selesai' => false,
    ]);
    ProjectRevision::query()->create([
        'project_id' => $assignedProject->getKey(),
        'jenis' => 'minor',
        'deskripsi' => 'Color adjustment',
        'status' => 'terbuka',
    ]);
    ProjectRevision::query()->create([
        'project_id' => $otherProject->getKey(),
        'jenis' => 'mayor',
        'deskripsi' => 'Unassigned revision',
        'status' => 'terbuka',
    ]);
    Kendala::query()->create([
        'project_id' => $assignedProject->getKey(),
        'kategori' => 'teknis',
        'deskripsi' => 'Rendering blocked',
        'tanggal' => '2026-06-15',
        'status' => 'terbuka',
    ]);

    $response = $this->actingAs($freelancer)->get(route('dashboard'));

    $response->assertOk()
        ->assertViewHas('metrics', function (array $metrics): bool {
            return array_column($metrics, 'value') === [1, 1, 1, 1];
        })
        ->assertSee('Workboard')
        ->assertSee('Jadwal')
        ->assertDontSee('Pembayaran')
        ->assertDontSee('Kontak')
        ->assertDontSee('Produk')
        ->assertDontSee('Pengguna')
        ->assertDontSee('Unassigned revision');
});

test('shows only client-visible project deliverables to clients', function () {
    $client = Klien::query()->create(['nama_perusahaan' => 'FNN Client']);
    $contact = Contact::query()->create([
        'klien_id' => $client->getKey(),
        'nama' => 'Client Contact',
        'email' => 'private-contact@example.test',
    ]);
    $user = User::factory()->create([
        'role' => 'klien',
        'contact_id' => $contact->getKey(),
    ]);
    $ownProject = Project::query()->create([
        'klien_id' => $client->getKey(),
        'status' => 'produksi',
        'sumber' => 'staff',
    ]);
    $ownProject->contacts()->attach($contact->getKey(), ['peran' => 'pic']);
    $otherProject = createDashboardProject();

    Deliverable::query()->create([
        'project_id' => $ownProject->getKey(),
        'versi' => 1,
        'judul' => 'Client final',
        'link' => 'https://example.test/client-final',
        'tipe' => 'file_final',
        'tampil_ke_klien' => true,
    ]);
    Deliverable::query()->create([
        'project_id' => $ownProject->getKey(),
        'versi' => 2,
        'judul' => 'Internal draft',
        'link' => 'https://example.test/internal-draft',
        'tipe' => 'file_final',
        'tampil_ke_klien' => false,
    ]);
    Deliverable::query()->create([
        'project_id' => $otherProject->getKey(),
        'versi' => 1,
        'judul' => 'Other client final',
        'link' => 'https://example.test/other-client-final',
        'tipe' => 'file_final',
        'tampil_ke_klien' => true,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertViewHas('metrics', function (array $metrics): bool {
            return array_column($metrics, 'value') === [1, 1, 1];
        })
        ->assertSee('Workboard')
        ->assertDontSee('Pembayaran')
        ->assertDontSee('Kontak')
        ->assertDontSee('Produk')
        ->assertDontSee('Pengguna')
        ->assertDontSee('private-contact@example.test');
});
