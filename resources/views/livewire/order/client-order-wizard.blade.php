<div class="space-y-6">
    @if ($orderCompleted)
        {{-- Order Completion Summary --}}
        <div class="rounded-2xl border border-emerald-200 bg-white p-8 shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <div class="mt-4 text-center">
                <h1 class="text-2xl font-bold text-slate-900">Pesanan Berhasil Dibuat!</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Simpan kode proyek dan nomor invoice DP di bawah ini untuk proses konfirmasi pembayaran.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Kode Proyek</div>
                    <div class="mt-1 font-mono text-lg font-bold text-indigo-600">{{ $createdKodeProyek }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Nomor Invoice DP (50%)</div>
                    <div class="mt-1 font-mono text-lg font-bold text-slate-900">{{ $createdNomorInvoice }}</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                <div class="flex justify-between py-1">
                    <span class="text-slate-600">Total Harga Proyek</span>
                    <span class="font-semibold text-slate-900">Rp {{ number_format($createdTotalHarga, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2 mt-1">
                    <span class="font-medium text-slate-700">Tagihan DP (50% — Belum Bayar)</span>
                    <span class="font-bold text-indigo-600">Rp {{ number_format($createdJumlahDp, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('order.create') }}"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                    Buat Pesanan Baru
                </a>
            </div>
        </div>
    @else
        {{-- Stepper Header --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Form Pemesanan Layanan</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi 4 langkah berikut untuk menjadwalkan sesi studio atau memesan produksi multimedia.</p>

            <div class="mt-6 grid grid-cols-4 gap-2 sm:gap-4">
                @foreach ([1 => 'Pilih Layanan', 2 => 'Detail Layanan', 3 => 'Data Klien', 4 => 'Konfirmasi'] as $num => $label)
                    <div class="flex flex-col gap-1.5">
                        <div class="h-1.5 rounded-full {{ $step >= $num ? 'bg-indigo-600' : 'bg-slate-200' }}"></div>
                        <div class="text-xs font-semibold {{ $step === $num ? 'text-indigo-600' : ($step > $num ? 'text-slate-700' : 'text-slate-400') }}">
                            {{ $num }}. {{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Wizard Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            {{-- STEP 1: PILIH UNIT, LAYANAN, PAKET --}}
            @if ($step === 1)
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900">1. Pilih Unit Bisnis</label>
                        <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($units as $unit)
                                <button type="button" wire:click="selectUnit({{ $unit->id }})"
                                    class="flex flex-col items-start rounded-xl border p-4 text-left transition {{ $unit_id === $unit->id ? 'border-indigo-600 bg-indigo-50/50 ring-2 ring-indigo-600/20' : 'border-slate-200 hover:border-slate-300' }}">
                                    <span class="text-sm font-bold text-slate-900">{{ $unit->nama_unit }}</span>
                                    <span class="mt-0.5 text-xs text-slate-500">{{ $unit->lokasi ?? 'Ciracas, Jakarta Timur' }}</span>
                                </button>
                            @endforeach
                        </div>
                        @error('unit_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900">2. Pilih Jenis Layanan</label>
                        <select wire:model.live="jenis_layanan_id"
                            class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">-- Pilih Jenis Layanan --</option>
                            @foreach ($layananList as $layanan)
                                <option value="{{ $layanan->id }}">{{ $layanan->nama }} ({{ $layanan->kode }})</option>
                            @endforeach
                        </select>
                        @error('jenis_layanan_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900">3. Pilih Paket</label>
                        @if ($jenis_layanan_id)
                            <div class="mt-2 grid grid-cols-1 gap-3">
                                @forelse ($paketList as $paket)
                                    <label class="flex cursor-pointer items-start justify-between rounded-xl border p-4 transition {{ (int) $paket_id === $paket->id ? 'border-indigo-600 bg-indigo-50/50 ring-2 ring-indigo-600/20' : 'border-slate-200 hover:border-slate-300' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" wire:model.live="paket_id" value="{{ $paket->id }}"
                                                class="mt-1 h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                            <div>
                                                <div class="text-sm font-semibold text-slate-900">
                                                    Rp {{ number_format((float) $paket->harga_dasar, 0, ',', '.') }}
                                                    <span class="text-xs font-normal text-slate-500">/ {{ $paket->satuan }}</span>
                                                </div>
                                                <p class="mt-0.5 text-xs text-slate-600">{{ $paket->deskripsi ?? 'Paket standar' }}</p>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-sm text-slate-500">Belum ada paket tersedia untuk layanan ini.</p>
                                @endforelse
                            </div>
                        @else
                            <p class="mt-2 text-sm text-slate-400">Pilih jenis layanan terlebih dahulu untuk melihat daftar paket.</p>
                        @endif
                        @error('paket_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- STEP 2: CONDITIONAL UI (STUDIO VS INNOVATION) --}}
            @if ($step === 2)
                @if ($this->isStudio)
                    <div class="space-y-4">
                        <div class="rounded-lg border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-800">
                            <strong>Raya Kreatif Studio:</strong> Tentukan tanggal, jam sesi, dan lokasi pemotretan. Sistem akan mengecek ketersediaan jadwal secara otomatis.
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Tanggal Sesi</label>
                                <input type="date" wire:model.live="tanggal_sesi"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                @error('tanggal_sesi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Jam Mulai</label>
                                <input type="time" wire:model.live="jam_mulai"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                @error('jam_mulai') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Jam Selesai</label>
                                <input type="time" wire:model.live="jam_selesai"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                @error('jam_selesai') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Lokasi Sesi</label>
                            <input type="text" wire:model.live="lokasi_sesi"
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('lokasi_sesi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        @if ($this->hasScheduleConflict)
                            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                                Jadwal bentrok dengan booking lain pada tanggal, jam, dan lokasi tersebut. Silakan pilih waktu lain.
                            </div>
                        @endif
                    </div>
                @else
                    <div class="space-y-4">
                        <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <strong>Raya Kreatif Innovation:</strong> Tentukan kuantitas ({{ $this->selectedPaket?->satuan ?? 'unit' }}) dan target tenggat waktu produksi.
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">
                                    Kuantitas ({{ $this->selectedPaket?->satuan ?? 'unit' }})
                                </label>
                                <input type="number" min="1" step="1" wire:model.live="kuantitas"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                @error('kuantitas') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Target Tenggat Waktu</label>
                                <input type="date" wire:model="tenggat_waktu"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                @error('tenggat_waktu') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-600">Estimasi Total Harga</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($this->calculatedTotal, 0, ',', '.') }}</span>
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
                            <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                            <input type="text" wire:model="nama" required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('nama') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" wire:model="email" required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nomor Telepon / WhatsApp</label>
                            <input type="text" wire:model="nomor_telepon" required placeholder="0812..."
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('nomor_telepon') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Instagram (Opsional)</label>
                            <input type="text" wire:model="instagram" placeholder="@username"
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('instagram') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Lokasi / Domisili (Opsional)</label>
                        <input type="text" wire:model="lokasi" placeholder="Jakarta Timur"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('lokasi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Catatan Brief Proyek (Opsional)</label>
                        <textarea rows="3" wire:model="catatan_brief" placeholder="Ceritakan konsep, referensi, atau kebutuhan khusus Anda..."
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                        @error('catatan_brief') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- STEP 4: KONFIRMASI --}}
            @if ($step === 4)
                <div class="space-y-5">
                    <h2 class="text-lg font-bold text-slate-900">Ringkasan Pesanan</h2>

                    <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between py-2">
                            <span class="text-slate-500">Unit Bisnis</span>
                            <span class="font-semibold text-slate-900">{{ $this->selectedUnit?->nama_unit }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-slate-500">Layanan</span>
                            <span class="font-semibold text-slate-900">{{ $this->selectedPaket?->jenisLayanan?->nama }}</span>
                        </div>
                        @if ($this->isStudio)
                            <div class="flex justify-between py-2">
                                <span class="text-slate-500">Jadwal Sesi</span>
                                <span class="font-semibold text-slate-900">{{ $tanggal_sesi }} ({{ $jam_mulai }} - {{ $jam_selesai }})</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-slate-500">Lokasi Sesi</span>
                                <span class="font-semibold text-slate-900">{{ $lokasi_sesi }}</span>
                            </div>
                        @else
                            <div class="flex justify-between py-2">
                                <span class="text-slate-500">Kuantitas</span>
                                <span class="font-semibold text-slate-900">{{ $kuantitas }} {{ $this->selectedPaket?->satuan }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-slate-500">Target Tenggat</span>
                                <span class="font-semibold text-slate-900">{{ $tenggat_waktu }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between py-2">
                            <span class="text-slate-500">Klien</span>
                            <span class="font-semibold text-slate-900">{{ $nama }} ({{ $email }})</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-slate-500">Total Harga</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($this->calculatedTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="font-medium text-indigo-700">Tagihan DP Otomatis (50%)</span>
                            <span class="font-bold text-indigo-700">Rp {{ number_format(round($this->calculatedTotal * 0.5, 2), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Navigation Footer --}}
            <div class="mt-8 flex items-center justify-between border-t border-slate-100 pt-5">
                @if ($step > 1)
                    <button type="button" wire:click="previousStep"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        &larr; Kembali
                    </button>
                @else
                    <div></div>
                @endif

                @if ($step < 4)
                    <button type="button" wire:click="nextStep"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                        Lanjut &rarr;
                    </button>
                @else
                    <button type="button" wire:click="submitOrder"
                        class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500">
                        Konfirmasi &amp; Buat Pesanan
                    </button>
                @endif
            </div>
        </div>
    @endif
</div>
