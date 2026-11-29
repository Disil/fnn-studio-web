<div class="space-y-6">
    {{-- Top Breadcrumb & Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('proyek.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-500">
                &larr; Kembali ke Daftar Proyek
            </a>
            <div class="mt-1 flex flex-wrap items-center gap-2.5">
                <span class="rounded-md bg-slate-900 px-2.5 py-1 font-mono text-xs font-semibold text-white">
                    {{ $proyek->kode_proyek }}
                </span>
                <h2 class="text-xl font-bold text-slate-900">{{ $proyek->judul_proyek }}</h2>
                @php
                    $statusBadge = match ($proyek->status) {
                        'pending' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
                        'terjadwal' => 'bg-sky-100 text-sky-800 ring-sky-600/20',
                        'in_progress' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20',
                        'revisi' => 'bg-purple-100 text-purple-800 ring-purple-600/20',
                        'selesai' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
                        'dibatalkan' => 'bg-rose-100 text-rose-800 ring-rose-600/20',
                        default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
                    };
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase ring-1 ring-inset {{ $statusBadge }}">
                    {{ str_replace('_', ' ', $proyek->status) }}
                </span>
            </div>
        </div>

        @if (!$canManage && in_array($proyek->status, ['pending', 'terjadwal'], true))
            <button type="button" wire:click="startMyTask"
                class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                Mulai Kerjakan (In Progress)
            </button>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Info Proyek & Klien --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-2">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Informasi Proyek &amp; Klien</h3>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <div class="text-xs text-slate-500">Unit Bisnis &amp; Layanan</div>
                    <div class="mt-0.5 font-semibold text-slate-900">
                        {{ $proyek->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '-' }}
                    </div>
                    <div class="text-sm text-slate-600">
                        {{ $proyek->paket?->jenisLayanan?->nama ?? '-' }}
                        ({{ number_format((float) $proyek->kuantitas, 0) }} {{ $proyek->paket?->satuan }})
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Klien</div>
                    <div class="mt-0.5 font-semibold text-slate-900">{{ $proyek->klien?->nama ?? '-' }}</div>
                    <div class="text-sm text-slate-600">{{ $proyek->klien?->email }} &bull; {{ $proyek->klien?->nomor_telepon ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Nilai Proyek</div>
                    <div class="mt-0.5 text-lg font-bold text-slate-900">
                        Rp {{ number_format((float) $proyek->total_harga, 0, ',', '.') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">{{ $isInnovation ? 'Tenggat Waktu & Maks Revisi' : 'Lokasi Studio' }}</div>
                    @if ($isInnovation)
                        <div class="mt-0.5 font-semibold text-slate-900">
                            {{ $proyek->tenggat_waktu ? $proyek->tenggat_waktu->format('d M Y') : 'Belum ditentukan' }}
                        </div>
                        <div class="text-xs text-slate-500">Maksimal Revisi: {{ $proyek->maks_revisi }}x</div>
                    @else
                        <div class="mt-0.5 font-semibold text-slate-900">
                            {{ $proyek->booking?->lokasi_sesi ?? 'Studio Ciracas, Jakarta Timur' }}
                        </div>
                    @endif
                </div>
            </div>
            @if ($proyek->catatan_brief)
                <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                    <span class="font-semibold text-slate-800">Brief Klien:</span> {{ $proyek->catatan_brief }}
                </div>
            @endif
        </div>

        {{-- Penugasan Kru & Status --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Penugasan Kru &amp; Status</h3>

            @if ($canManage)
                <form wire:submit="updateProjectAssignment" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">
                            Kru / Freelancer (Hanya yang Tersedia)
                        </label>
                        <select wire:model="assigned_user_id"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">-- Belum Ditugaskan --</option>
                            @foreach ($availableCrew as $crew)
                                <option value="{{ $crew->id }}">
                                    {{ $crew->nama }} ({{ strtoupper($crew->role) }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_user_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Status Proyek</label>
                        <select wire:model="status"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="pending">Pending</option>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="in_progress">In Progress</option>
                            <option value="revisi">Revisi</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                        Simpan Penugasan
                    </button>
                </form>
            @else
                <div class="mt-4 space-y-3 text-sm">
                    <div>
                        <div class="text-xs text-slate-500">Ditugaskan Kepada</div>
                        <div class="font-semibold text-slate-900">{{ $proyek->assignedUser?->nama ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500">Status Saat Ini</div>
                        <div class="font-semibold uppercase text-indigo-700">{{ str_replace('_', ' ', $proyek->status) }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- DUAL WORKFLOW PANEL --}}
    @if ($isStudio)
        {{-- PANEL STUDIO: Manajemen Jadwal Booking --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Panel Manajemen Jadwal Booking (Raya Kreatif Studio)</h3>
                    <p class="text-xs text-slate-500">Kelola status kehadiran sesi foto dan ubah jadwal jika terjadi reschedule.</p>
                </div>
                @if ($proyek->booking)
                    <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold uppercase text-cyan-700">
                        Status: {{ $proyek->booking->status_kehadiran }}
                    </span>
                @endif
            </div>

            <form wire:submit="updateBooking" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Status Kehadiran</label>
                    <select wire:model="status_kehadiran"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="berlangsung">Berlangsung</option>
                        <option value="hadir">Hadir</option>
                        <option value="reschedule">Reschedule</option>
                        <option value="batal">Batal</option>
                    </select>
                    @error('status_kehadiran') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Tanggal Sesi</label>
                    <input type="date" wire:model="tanggal_sesi"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('tanggal_sesi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Lokasi Sesi</label>
                    <input type="text" wire:model="lokasi_sesi"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('lokasi_sesi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Jam Mulai</label>
                    <input type="time" wire:model="jam_mulai"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('jam_mulai') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Jam Selesai</label>
                    <input type="time" wire:model="jam_selesai"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('jam_selesai') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Catatan Booking</label>
                    <input type="text" wire:model="catatan_booking" placeholder="Catatan opsional..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('catatan_booking') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                    <button type="submit"
                        class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-cyan-500">
                        Simpan Jadwal Booking
                    </button>
                </div>
            </form>
        </div>
    @endif

    @if ($isInnovation)
        {{-- PANEL INNOVATION: Siklus Revisi --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-2 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Panel Siklus Revisi (Raya Kreatif Innovation)</h3>
                    <p class="text-xs text-slate-500">
                        Unggah tautan draft untuk direview klien/staff. Batas maksimal revisi: {{ $proyek->maks_revisi }}x.
                    </p>
                </div>
                <span class="rounded-full bg-fuchsia-50 px-3 py-1 text-xs font-semibold text-fuchsia-700">
                    Total Draft: {{ $proyek->revisi->count() }} / {{ $proyek->maks_revisi }}
                </span>
            </div>

            {{-- Form Unggah Draft (Freelancer / Staff / Owner) --}}
            @if ($proyek->status !== 'selesai' && $proyek->status !== 'dibatalkan')
                <form wire:submit="submitDraftRevision" class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <label class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Unggah Draft Baru (Revisi ke-{{ ($proyek->revisi->max('revisi_ke') ?? 0) + 1 }})
                    </label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input type="text" wire:model="tautan_preview"
                            placeholder="https://drive.google.com/... atau tautan preview render"
                            class="flex-1 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                            Kirim Draft
                        </button>
                    </div>
                    @error('tautan_preview')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </form>
            @endif

            {{-- Daftar Revisi --}}
            <div class="mt-5 space-y-4">
                @forelse ($proyek->revisi->sortByDesc('revisi_ke') as $rev)
                    @php
                        $revBadge = match ($rev->status_revisi) {
                            'menunggu_review' => 'bg-amber-100 text-amber-800',
                            'perlu_perbaikan' => 'bg-rose-100 text-rose-800',
                            'disetujui' => 'bg-emerald-100 text-emerald-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-800">
                                    Revisi #{{ $rev->revisi_ke }}
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $revBadge }}">
                                    {{ str_replace('_', ' ', $rev->status_revisi) }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    Diunggah oleh {{ $rev->submitter?->nama ?? 'System' }} &bull; {{ $rev->created_at?->format('d M Y H:i') }}
                                </span>
                            </div>
                            @if ($rev->reviewed_at)
                                <span class="text-xs text-slate-400">Direview: {{ $rev->reviewed_at->format('d M Y H:i') }}</span>
                            @endif
                        </div>

                        <div class="mt-2 text-sm">
                            <span class="font-medium text-slate-600">Tautan Preview:</span>
                            <a href="{{ $rev->tautan_preview }}" target="_blank" rel="noopener noreferrer"
                                class="break-all font-medium text-indigo-600 underline hover:text-indigo-500">
                                {{ $rev->tautan_preview }}
                            </a>
                        </div>

                        @if ($rev->catatan_klien)
                            <div class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-900">
                                <span class="font-semibold">Catatan Review:</span> {{ $rev->catatan_klien }}
                            </div>
                        @endif

                        {{-- Review Actions for Owner / Staff --}}
                        @if ($canManage && $rev->status_revisi === 'menunggu_review')
                            <div class="mt-3 border-t border-slate-100 pt-3">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <input type="text" wire:model="reviewNotes.{{ $rev->id }}"
                                        placeholder="Catatan perbaikan / persetujuan klien..."
                                        class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:border-indigo-500 focus:outline-none">
                                    <div class="flex gap-2">
                                        <button type="button"
                                            wire:click="reviewRevision({{ $rev->id }}, 'perlu_perbaikan')"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                            Perlu Perbaikan
                                        </button>
                                        <button type="button"
                                            wire:click="reviewRevision({{ $rev->id }}, 'disetujui')"
                                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500">
                                            Setujui &amp; Selesaikan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                        Belum ada draft revisi yang diunggah untuk proyek ini.
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    {{-- PANEL PEMBAYARAN (Owner & Staff) --}}
    @if ($canManage)
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Manajemen Pembayaran &amp; Termin</h3>
                    <p class="text-xs text-slate-500">Tambahkan termin pembayaran (DP/Termin/Pelunasan) dan verifikasi status lunas.</p>
                </div>
                <div class="flex flex-wrap gap-4 text-sm">
                    <div>
                        <span class="text-xs text-slate-500">Sudah Lunas:</span>
                        <span class="font-bold text-emerald-600">Rp {{ number_format($totalLunas, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500">Sisa Tagihan:</span>
                        <span class="font-bold {{ $sisaTagihan > 0 ? 'text-rose-600' : 'text-slate-900' }}">
                            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Form Tambah Termin --}}
            <form wire:submit="addPayment" class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-12">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Jenis</label>
                    <select wire:model="jenis_pembayaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="dp">DP</option>
                        <option value="termin">Termin</option>
                        <option value="pelunasan">Pelunasan</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Jumlah (Rp)</label>
                    <input type="number" step="1000" min="1" wire:model="jumlah_pembayaran" placeholder="500000"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    @error('jumlah_pembayaran') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Metode</label>
                    <select wire:model="metode_pembayaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="transfer_bank">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="tunai">Tunai</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Catatan</label>
                    <input type="text" wire:model="catatan_pembayaran" placeholder="Catatan opsional..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="flex items-end sm:col-span-2">
                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        + Tambah
                    </button>
                </div>
            </form>

            {{-- Tabel Pembayaran Proyek --}}
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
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
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($proyek->pembayaran->sortByDesc('created_at') as $bayar)
                            @php
                                $payBadge = match ($bayar->status_pembayaran) {
                                    'lunas' => 'bg-emerald-100 text-emerald-800',
                                    'menunggu_verifikasi' => 'bg-sky-100 text-sky-800',
                                    'belum_bayar' => 'bg-amber-100 text-amber-800',
                                    'gagal', 'refund' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-800">
                                    {{ $bayar->nomor_invoice }}
                                </td>
                                <td class="px-4 py-3 uppercase text-xs font-medium text-slate-700">
                                    {{ $bayar->jenis_pembayaran }}
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    {{ str_replace('_', ' ', $bayar->metode_pembayaran ?? '-') }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">
                                    Rp {{ number_format((float) $bayar->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $payBadge }}">
                                        {{ str_replace('_', ' ', $bayar->status_pembayaran) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    {{ $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($bayar->status_pembayaran !== 'lunas')
                                        <button type="button" wire:click="verifyPayment({{ $bayar->id }})"
                                            class="rounded-lg bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-500">
                                            Verifikasi Lunas
                                        </button>
                                    @else
                                        <span class="text-xs font-medium text-emerald-600">Terverifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-slate-500">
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
