<div class="space-y-6">
    {{-- Top Breadcrumb & Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('proyek.index') }}" class="text-xs font-semibold text-brand hover:text-brand">
                &larr; Kembali ke Daftar Proyek
            </a>
            <div class="mt-1 flex flex-wrap items-center gap-2.5">
                <span class="rounded-md bg-brand px-2.5 py-1 font-mono text-xs font-semibold text-white">
                    {{ $proyek->kode_proyek }}
                </span>
                <h2 class="text-xl font-bold text-ink">{{ $proyek->judul_proyek }}</h2>
                @php
                    $statusBadge = match ($proyek->status) {
                        'pending' => 'bg-highlight/30 text-ink ring-highlight/60',
                        'terjadwal' => 'bg-brand/10 text-brand ring-brand/20',
                        'in_progress' => 'bg-brand text-white ring-brand',
                        'revisi' => 'bg-white text-accent ring-accent/40',
                        'selesai' => 'bg-success/10 text-success ring-success/20',
                        'dibatalkan' => 'bg-accent/10 text-accent ring-accent/20',
                        default => 'bg-ink/5 text-ink-muted ring-ink/15',
                    };
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase ring-1 ring-inset {{ $statusBadge }}">
                    {{ str_replace('_', ' ', $proyek->status) }}
                </span>
            </div>
        </div>

        @if (!$canManage && in_array($proyek->status, ['pending', 'terjadwal'], true))
            <button type="button" wire:click="startMyTask"
                class="inline-flex items-center rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                Mulai Kerjakan (In Progress)
            </button>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-lg border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-accent/20 bg-accent/5 px-4 py-3 text-sm text-accent">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Info Proyek & Klien --}}
        <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs lg:col-span-2">
            <h3 class="text-sm font-bold uppercase tracking-wider text-ink-muted">Informasi Proyek &amp; Klien</h3>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <div class="text-xs text-ink-muted">Unit Bisnis &amp; Layanan</div>
                    <div class="mt-0.5 font-semibold text-ink">
                        {{ $proyek->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '-' }}
                    </div>
                    <div class="text-sm text-ink-muted">
                        {{ $proyek->paket?->jenisLayanan?->nama ?? '-' }}
                        ({{ number_format((float) $proyek->kuantitas, 0) }} {{ $proyek->paket?->satuan }})
                    </div>
                </div>
                <div>
                    <div class="text-xs text-ink-muted">Klien</div>
                    <div class="mt-0.5 font-semibold text-ink">{{ $proyek->klien?->nama ?? '-' }}</div>
                    <div class="text-sm text-ink-muted">{{ $proyek->klien?->email }} &bull; {{ $proyek->klien?->nomor_telepon ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-ink-muted">Total Nilai Proyek</div>
                    <div class="mt-0.5 text-lg font-bold text-ink">
                        Rp {{ number_format((float) $proyek->total_harga, 0, ',', '.') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-ink-muted">{{ $isInnovation ? 'Tenggat Waktu & Maks Revisi' : 'Lokasi Studio' }}</div>
                    @if ($isInnovation)
                        <div class="mt-0.5 font-semibold text-ink">
                            {{ $proyek->tenggat_waktu ? $proyek->tenggat_waktu->format('d M Y') : 'Belum ditentukan' }}
                        </div>
                        <div class="text-xs text-ink-muted">Maksimal Revisi: {{ $proyek->maks_revisi }}x</div>
                    @else
                        <div class="mt-0.5 font-semibold text-ink">
                            {{ $proyek->booking?->lokasi_sesi ?? 'Studio Ciracas, Jakarta Timur' }}
                        </div>
                    @endif
                </div>
            </div>
            @if ($proyek->catatan_brief)
                <div class="mt-4 rounded-lg bg-surface p-3 text-sm text-ink">
                    <span class="font-semibold text-ink">Brief Klien:</span> {{ $proyek->catatan_brief }}
                </div>
            @endif
        </div>

        {{-- Penugasan Kru & Status --}}
        <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-ink-muted">Penugasan Kru &amp; Status</h3>

            @if ($canManage)
                <form wire:submit="updateProjectAssignment" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-ink-muted">
                            Kru / Freelancer (Hanya yang Tersedia)
                        </label>
                        <select wire:model="assigned_user_id"
                            class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            <option value="">-- Belum Ditugaskan --</option>
                            @foreach ($availableCrew as $crew)
                                <option value="{{ $crew->id }}">
                                    {{ $crew->nama }} ({{ strtoupper($crew->role) }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_user_id')
                            <p class="mt-1 text-xs text-accent">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-ink-muted">Status Proyek</label>
                        <select wire:model="status"
                            class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            <option value="pending">Pending</option>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="in_progress">In Progress</option>
                            <option value="revisi">Revisi</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-accent">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                        Simpan Penugasan
                    </button>
                </form>
            @else
                <div class="mt-4 space-y-3 text-sm">
                    <div>
                        <div class="text-xs text-ink-muted">Ditugaskan Kepada</div>
                        <div class="font-semibold text-ink">{{ $proyek->assignedUser?->nama ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-ink-muted">Status Saat Ini</div>
                        <div class="font-semibold uppercase text-brand">{{ str_replace('_', ' ', $proyek->status) }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- DUAL WORKFLOW PANEL --}}
    @if ($isStudio)
        {{-- PANEL STUDIO: Manajemen Jadwal Booking --}}
        <div class="rounded-xl border border-ink/10 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-ink/5 pb-4">
                <div>
                    <h3 class="text-base font-bold text-ink">Panel Manajemen Jadwal Booking (Raya Kreatif Studio)</h3>
                    <p class="text-xs text-ink-muted">Kelola status kehadiran sesi foto dan ubah jadwal jika terjadi reschedule.</p>
                </div>
                @if ($proyek->booking)
                    <span class="rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold uppercase text-brand">
                        Status: {{ $proyek->booking->status_kehadiran }}
                    </span>
                @endif
            </div>

            <form wire:submit="updateBooking" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Status Kehadiran</label>
                    <select wire:model="status_kehadiran"
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="berlangsung">Berlangsung</option>
                        <option value="hadir">Hadir</option>
                        <option value="reschedule">Reschedule</option>
                        <option value="batal">Batal</option>
                    </select>
                    @error('status_kehadiran') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Tanggal Sesi</label>
                    <input type="date" wire:model="tanggal_sesi"
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('tanggal_sesi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Lokasi Sesi</label>
                    <input type="text" wire:model="lokasi_sesi"
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('lokasi_sesi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Jam Mulai</label>
                    <input type="time" wire:model="jam_mulai"
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('jam_mulai') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Jam Selesai</label>
                    <input type="time" wire:model="jam_selesai"
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('jam_selesai') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Catatan Booking</label>
                    <input type="text" wire:model="catatan_booking" placeholder="Catatan opsional..."
                        class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('catatan_booking') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                    <button type="submit"
                        class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                        Simpan Jadwal Booking
                    </button>
                </div>
            </form>
        </div>
    @endif

    @if ($isInnovation)
        {{-- PANEL INNOVATION: Siklus Revisi --}}
        <div class="rounded-xl border border-ink/10 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-2 border-b border-ink/5 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-ink">Panel Siklus Revisi (Raya Kreatif Innovation)</h3>
                    <p class="text-xs text-ink-muted">
                        Unggah tautan draft untuk direview klien/staff. Batas maksimal revisi: {{ $proyek->maks_revisi }}x.
                    </p>
                </div>
                <span class="rounded-full bg-highlight/25 px-3 py-1 text-xs font-semibold text-ink">
                    Total Draft: {{ $proyek->revisi->count() }} / {{ $proyek->maks_revisi }}
                </span>
            </div>

            {{-- Form Unggah Draft (Freelancer / Staff / Owner) --}}
            @if ($proyek->status !== 'selesai' && $proyek->status !== 'dibatalkan')
                <form wire:submit="submitDraftRevision" class="mt-5 rounded-xl border border-ink/10 bg-surface p-4">
                    <label class="mb-1.5 block text-xs font-semibold text-ink">
                        Unggah Draft Baru (Revisi ke-{{ ($proyek->revisi->max('revisi_ke') ?? 0) + 1 }})
                    </label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input type="text" wire:model="tautan_preview"
                            placeholder="https://drive.google.com/... atau tautan preview render"
                            class="flex-1 rounded-lg border border-ink/20 bg-white px-3.5 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                        <button type="submit"
                            class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                            Kirim Draft
                        </button>
                    </div>
                    @error('tautan_preview')
                        <p class="mt-1.5 text-xs text-accent">{{ $message }}</p>
                    @enderror
                </form>
            @endif

            {{-- Daftar Revisi --}}
            <div class="mt-5 space-y-4">
                @forelse ($proyek->revisi->sortByDesc('revisi_ke') as $rev)
                    @php
                        $revBadge = match ($rev->status_revisi) {
                            'menunggu_review' => 'bg-highlight/30 text-ink',
                            'perlu_perbaikan' => 'bg-accent/10 text-accent',
                            'disetujui' => 'bg-success/10 text-success',
                            default => 'bg-ink/5 text-ink-muted',
                        };
                    @endphp
                    <div class="rounded-xl border border-ink/10 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="rounded-md bg-canvas/60 px-2.5 py-1 text-xs font-bold text-ink">
                                    Revisi #{{ $rev->revisi_ke }}
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $revBadge }}">
                                    {{ str_replace('_', ' ', $rev->status_revisi) }}
                                </span>
                                <span class="text-xs text-ink-muted">
                                    Diunggah oleh {{ $rev->submitter?->nama ?? 'System' }} &bull; {{ $rev->created_at?->format('d M Y H:i') }}
                                </span>
                            </div>
                            @if ($rev->reviewed_at)
                                <span class="text-xs text-ink-muted/70">Direview: {{ $rev->reviewed_at->format('d M Y H:i') }}</span>
                            @endif
                        </div>

                        <div class="mt-2 text-sm">
                            <span class="font-medium text-ink-muted">Tautan Preview:</span>
                            <a href="{{ $rev->tautan_preview }}" target="_blank" rel="noopener noreferrer"
                                class="break-all font-medium text-brand underline hover:text-brand">
                                {{ $rev->tautan_preview }}
                            </a>
                        </div>

                        @if ($rev->catatan_klien)
                            <div class="mt-2 rounded-lg bg-highlight/15 px-3 py-2 text-xs text-ink">
                                <span class="font-semibold">Catatan Review:</span> {{ $rev->catatan_klien }}
                            </div>
                        @endif

                        {{-- Review Actions for Owner / Staff --}}
                        @if ($canManage && $rev->status_revisi === 'menunggu_review')
                            <div class="mt-3 border-t border-ink/5 pt-3">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <input type="text" wire:model="reviewNotes.{{ $rev->id }}"
                                        placeholder="Catatan perbaikan / persetujuan klien..."
                                        class="flex-1 rounded-lg border border-ink/20 px-3 py-1.5 text-xs text-ink focus:border-brand focus:outline-none">
                                    <div class="flex gap-2">
                                        <button type="button"
                                            wire:click="reviewRevision({{ $rev->id }}, 'perlu_perbaikan')"
                                            class="rounded-lg border border-accent/20 bg-accent/5 px-3 py-1.5 text-xs font-semibold text-accent hover:bg-accent/10">
                                            Perlu Perbaikan
                                        </button>
                                        <button type="button"
                                            wire:click="reviewRevision({{ $rev->id }}, 'disetujui')"
                                            class="rounded-lg bg-success px-3 py-1.5 text-xs font-semibold text-white hover:bg-success/90">
                                            Setujui &amp; Selesaikan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-ink/20 p-6 text-center text-sm text-ink-muted">
                        Belum ada draft revisi yang diunggah untuk proyek ini.
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    {{-- PANEL PEMBAYARAN (Owner & Staff) --}}
    @if ($canManage)
        <div class="rounded-xl border border-ink/10 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-4 border-b border-ink/5 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-ink">Manajemen Pembayaran &amp; Termin</h3>
                    <p class="text-xs text-ink-muted">Tambahkan termin pembayaran (DP/Termin/Pelunasan) dan verifikasi status lunas.</p>
                </div>
                <div class="flex flex-wrap gap-4 text-sm">
                    <div>
                        <span class="text-xs text-ink-muted">Sudah Lunas:</span>
                        <span class="font-bold text-success">Rp {{ number_format($totalLunas, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-ink-muted">Sisa Tagihan:</span>
                        <span class="font-bold {{ $sisaTagihan > 0 ? 'text-accent' : 'text-ink' }}">
                            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Form Tambah Termin --}}
            <form wire:submit="addPayment" class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-ink/10 bg-surface p-4 sm:grid-cols-12">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Jenis</label>
                    <select wire:model="jenis_pembayaran"
                        class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                        <option value="dp">DP</option>
                        <option value="termin">Termin</option>
                        <option value="pelunasan">Pelunasan</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Jumlah (Rp)</label>
                    <input type="number" step="1000" min="1" wire:model="jumlah_pembayaran" placeholder="500000"
                        class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    @error('jumlah_pembayaran') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Metode</label>
                    <select wire:model="metode_pembayaran"
                        class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                        <option value="transfer_bank">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="tunai">Tunai</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="mb-1 block text-xs font-medium text-ink-muted">Catatan</label>
                    <input type="text" wire:model="catatan_pembayaran" placeholder="Catatan opsional..."
                        class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                </div>

                <div class="flex items-end sm:col-span-2">
                    <button type="submit"
                        class="w-full rounded-lg bg-brand px-3 py-2 text-sm font-semibold text-white hover:bg-brand-dark">
                        + Tambah
                    </button>
                </div>
            </form>

            {{-- Tabel Pembayaran Proyek --}}
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                    <thead class="bg-surface text-xs font-semibold uppercase text-ink-muted">
                        <tr>
                            <th class="px-4 py-2.5">Invoice</th>
                            <th class="px-4 py-2.5">Jenis</th>
                            <th class="px-4 py-2.5">Metode</th>
                            <th class="px-4 py-2.5 text-right">Jumlah</th>
                            <th class="px-4 py-2.5">Status</th>
                            <th class="px-4 py-2.5">Tanggal Bayar</th>
                            <th class="px-4 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/5">
                        @forelse ($proyek->pembayaran->sortByDesc('created_at') as $bayar)
                            @php
                                $payBadge = match ($bayar->status_pembayaran) {
                                    'lunas' => 'bg-success/10 text-success',
                                    'menunggu_verifikasi' => 'bg-brand/10 text-brand',
                                    'belum_bayar' => 'bg-highlight/30 text-ink',
                                    'gagal', 'refund' => 'bg-accent/10 text-accent',
                                    default => 'bg-ink/5 text-ink-muted',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-ink">
                                    {{ $bayar->nomor_invoice }}
                                </td>
                                <td class="px-4 py-3 uppercase text-xs font-medium text-ink">
                                    {{ $bayar->jenis_pembayaran }}
                                </td>
                                <td class="px-4 py-3 text-xs text-ink-muted">
                                    {{ str_replace('_', ' ', $bayar->metode_pembayaran ?? '-') }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-ink">
                                    Rp {{ number_format((float) $bayar->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $payBadge }}">
                                        {{ str_replace('_', ' ', $bayar->status_pembayaran) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-ink-muted">
                                    {{ $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($bayar->status_pembayaran !== 'lunas')
                                        <button type="button" wire:click="verifyPayment({{ $bayar->id }})"
                                            class="rounded-lg bg-success px-3 py-1 text-xs font-semibold text-white hover:bg-success/90">
                                            Verifikasi Lunas
                                        </button>
                                    @else
                                        <span class="text-xs font-medium text-success">Terverifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-ink-muted">
                                    Belum ada catatan pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
