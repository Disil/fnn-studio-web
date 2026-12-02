<div class="space-y-6">
    @if ($orderCompleted)
        {{-- Order Completion Summary --}}
        <div class="rounded-2xl border border-success/20 bg-white p-8 shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-success/10 text-success">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <div class="mt-4 text-center">
                <h1 class="text-2xl font-bold text-ink">Pesanan Berhasil Dibuat!</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Simpan kode proyek dan nomor invoice DP di bawah ini untuk proses konfirmasi pembayaran.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-ink/10 bg-surface p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-ink-muted">Kode Proyek</div>
                    <div class="mt-1 font-mono text-lg font-bold text-brand">{{ $createdKodeProyek }}</div>
                </div>
                <div class="rounded-xl border border-ink/10 bg-surface p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-ink-muted">Nomor Invoice DP (50%)</div>
                    <div class="mt-1 font-mono text-lg font-bold text-ink">{{ $createdNomorInvoice }}</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-ink/10 bg-surface p-4 text-sm">
                <div class="flex justify-between py-1">
                    <span class="text-ink-muted">Total Harga Proyek</span>
                    <span class="font-semibold text-ink">Rp {{ number_format($createdTotalHarga, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-ink/10 pt-2 mt-1">
                    <span class="font-medium text-ink">Tagihan DP (50% — Belum Bayar)</span>
                    <span class="font-bold text-brand">Rp {{ number_format($createdJumlahDp, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('order.create') }}"
                    class="rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">
                    Buat Pesanan Baru
                </a>
            </div>
        </div>
    @else
        {{-- Stepper Header --}}
        <div>
            <h1 class="text-2xl font-bold text-ink">Form Pemesanan Layanan</h1>
            <p class="mt-1 text-sm text-ink-muted">Lengkapi 4 langkah berikut untuk menjadwalkan sesi studio atau memesan produksi multimedia.</p>

            <div class="mt-6 grid grid-cols-4 gap-2 sm:gap-4">
                @foreach ([1 => 'Pilih Layanan', 2 => 'Detail Layanan', 3 => 'Data Klien', 4 => 'Konfirmasi'] as $num => $label)
                    <div class="flex flex-col gap-1.5">
                        <div class="h-1.5 rounded-full {{ $step >= $num ? 'bg-brand' : 'bg-canvas' }}"></div>
                        <div class="text-xs font-semibold {{ $step === $num ? 'text-brand' : ($step > $num ? 'text-ink' : 'text-ink-muted/70') }}">
                            {{ $num }}. {{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Wizard Card --}}
        <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-xs sm:p-8">
            {{-- STEP 1: PILIH UNIT, LAYANAN, PAKET --}}
            @if ($step === 1)
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-ink">1. Pilih Unit Bisnis</label>
                        <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($units as $unit)
                                <button type="button" wire:click="selectUnit({{ $unit->id }})"
                                    class="flex flex-col items-start rounded-xl border p-4 text-left transition {{ $unit_id === $unit->id ? 'border-brand bg-brand/5 ring-2 ring-brand/20' : 'border-ink/10 hover:border-ink/20' }}">
                                    <span class="text-sm font-bold text-ink">{{ $unit->nama_unit }}</span>
                                    <span class="mt-0.5 text-xs text-ink-muted">{{ $unit->lokasi ?? 'Ciracas, Jakarta Timur' }}</span>
                                </button>
                            @endforeach
                        </div>
                        @error('unit_id') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink">2. Pilih Jenis Layanan</label>
                        <select wire:model.live="jenis_layanan_id"
                            class="mt-2 w-full rounded-lg border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            <option value="">-- Pilih Jenis Layanan --</option>
                            @foreach ($layananList as $layanan)
                                <option value="{{ $layanan->id }}">{{ $layanan->nama }} ({{ $layanan->kode }})</option>
                            @endforeach
                        </select>
                        @error('jenis_layanan_id') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink">3. Pilih Paket</label>
                        @if ($jenis_layanan_id)
                            <div class="mt-2 grid grid-cols-1 gap-3">
                                @forelse ($paketList as $paket)
                                    <label class="flex cursor-pointer items-start justify-between rounded-xl border p-4 transition {{ (int) $paket_id === $paket->id ? 'border-brand bg-brand/5 ring-2 ring-brand/20' : 'border-ink/10 hover:border-ink/20' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" wire:model.live="paket_id" value="{{ $paket->id }}"
                                                class="mt-1 h-4 w-4 border-ink/20 text-brand focus:ring-brand">
                                            <div>
                                                <div class="text-sm font-semibold text-ink">
                                                    Rp {{ number_format((float) $paket->harga_dasar, 0, ',', '.') }}
                                                    <span class="text-xs font-normal text-ink-muted">/ {{ $paket->satuan }}</span>
                                                </div>
                                                <p class="mt-0.5 text-xs text-ink-muted">{{ $paket->deskripsi ?? 'Paket standar' }}</p>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-sm text-ink-muted">Belum ada paket tersedia untuk layanan ini.</p>
                                @endforelse
                            </div>
                        @else
                            <p class="mt-2 text-sm text-ink-muted/70">Pilih jenis layanan terlebih dahulu untuk melihat daftar paket.</p>
                        @endif
                        @error('paket_id') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- STEP 2: CONDITIONAL UI (STUDIO VS INNOVATION) --}}
            @if ($step === 2)
                @if ($this->isStudio)
                    <div class="space-y-4">
                        <div class="rounded-lg border border-brand/10 bg-brand/10 px-4 py-3 text-sm text-brand">
                            <strong>Raya Kreatif Studio:</strong> Tentukan tanggal, jam sesi, dan lokasi pemotretan. Sistem akan mengecek ketersediaan jadwal secara otomatis.
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-sm font-medium text-ink">Tanggal Sesi</label>
                                <input type="date" wire:model.live="tanggal_sesi"
                                    class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                @error('tanggal_sesi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-ink">Jam Mulai</label>
                                <input type="time" wire:model.live="jam_mulai"
                                    class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                @error('jam_mulai') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-ink">Jam Selesai</label>
                                <input type="time" wire:model.live="jam_selesai"
                                    class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                @error('jam_selesai') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-ink">Lokasi Sesi</label>
                            <input type="text" wire:model.live="lokasi_sesi"
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('lokasi_sesi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>

                        @if ($this->hasScheduleConflict)
                            <div class="rounded-lg border border-accent/20 bg-accent/5 px-4 py-3 text-sm font-medium text-accent">
                                Jadwal bentrok dengan booking lain pada tanggal, jam, dan lokasi tersebut. Silakan pilih waktu lain.
                            </div>
                        @endif
                    </div>
                @else
                    <div class="space-y-4">
                        <div class="rounded-lg border border-success/10 bg-success/5 px-4 py-3 text-sm text-success">
                            <strong>Raya Kreatif Innovation:</strong> Tentukan kuantitas ({{ $this->selectedPaket?->satuan ?? 'unit' }}) dan target tenggat waktu produksi.
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-ink">
                                    Kuantitas ({{ $this->selectedPaket?->satuan ?? 'unit' }})
                                </label>
                                <input type="number" min="1" step="1" wire:model.live="kuantitas"
                                    class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                @error('kuantitas') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-ink">Target Tenggat Waktu</label>
                                <input type="date" wire:model="tenggat_waktu"
                                    class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                @error('tenggat_waktu') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="rounded-xl border border-ink/10 bg-surface p-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-ink-muted">Estimasi Total Harga</span>
                                <span class="font-bold text-ink">Rp {{ number_format($this->calculatedTotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            {{-- STEP 3: DATA KLIEN --}}
            @if ($step === 3)
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Nama Lengkap</label>
                            <input type="text" wire:model="nama" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('nama') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Email</label>
                            <input type="email" wire:model="email" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Nomor Telepon / WhatsApp</label>
                            <input type="text" wire:model="nomor_telepon" required placeholder="0812..."
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('nomor_telepon') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Instagram (Opsional)</label>
                            <input type="text" wire:model="instagram" placeholder="@username"
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('instagram') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink">Lokasi / Domisili (Opsional)</label>
                        <input type="text" wire:model="lokasi" placeholder="Jakarta Timur"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('lokasi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink">Catatan Brief Proyek (Opsional)</label>
                        <textarea rows="3" wire:model="catatan_brief" placeholder="Ceritakan konsep, referensi, atau kebutuhan khusus Anda..."
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none"></textarea>
                        @error('catatan_brief') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- STEP 4: KONFIRMASI --}}
            @if ($step === 4)
                <div class="space-y-5">
                    <h2 class="text-lg font-bold text-ink">Ringkasan Pesanan</h2>

                    <div class="divide-y divide-ink/5 rounded-xl border border-ink/10 bg-surface p-4 text-sm">
                        <div class="flex justify-between py-2">
                            <span class="text-ink-muted">Unit Bisnis</span>
                            <span class="font-semibold text-ink">{{ $this->selectedUnit?->nama_unit }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-ink-muted">Layanan</span>
                            <span class="font-semibold text-ink">{{ $this->selectedPaket?->jenisLayanan?->nama }}</span>
                        </div>
                        @if ($this->isStudio)
                            <div class="flex justify-between py-2">
                                <span class="text-ink-muted">Jadwal Sesi</span>
                                <span class="font-semibold text-ink">{{ $tanggal_sesi }} ({{ $jam_mulai }} - {{ $jam_selesai }})</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-ink-muted">Lokasi Sesi</span>
                                <span class="font-semibold text-ink">{{ $lokasi_sesi }}</span>
                            </div>
                        @else
                            <div class="flex justify-between py-2">
                                <span class="text-ink-muted">Kuantitas</span>
                                <span class="font-semibold text-ink">{{ $kuantitas }} {{ $this->selectedPaket?->satuan }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-ink-muted">Target Tenggat</span>
                                <span class="font-semibold text-ink">{{ $tenggat_waktu }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between py-2">
                            <span class="text-ink-muted">Klien</span>
                            <span class="font-semibold text-ink">{{ $nama }} ({{ $email }})</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-ink-muted">Total Harga</span>
                            <span class="font-bold text-ink">Rp {{ number_format($this->calculatedTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="font-medium text-brand">Tagihan DP Otomatis (50%)</span>
                            <span class="font-bold text-brand">Rp {{ number_format(round($this->calculatedTotal * 0.5, 2), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Navigation Footer --}}
            <div class="mt-8 flex items-center justify-between border-t border-ink/5 pt-5">
                @if ($step > 1)
                    <button type="button" wire:click="previousStep"
                        class="rounded-lg border border-ink/20 px-4 py-2 text-sm font-medium text-ink hover:bg-surface">
                        &larr; Kembali
                    </button>
                @else
                    <div></div>
                @endif

                @if ($step < 4)
                    <button type="button" wire:click="nextStep"
                        class="rounded-lg bg-brand px-5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                        Lanjut &rarr;
                    </button>
                @else
                    <button type="button" wire:click="submitOrder"
                        class="rounded-lg bg-success px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-success/90">
                        Konfirmasi &amp; Buat Pesanan
                    </button>
                @endif
            </div>
        </div>
    @endif
</div>
