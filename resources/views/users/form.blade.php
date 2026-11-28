@extends('layouts.app')

@section('title', $editing ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('subtitle', 'Atur identitas dan peran akun')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-300">← Kembali ke Pengguna &amp; Kru</a>
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-6"><p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Manajemen</p><h1 class="mt-1 text-2xl font-bold tracking-tight">{{ $editing ? 'Ubah pengguna' : 'Tambah pengguna' }}</h1></div>
            @if ($errors->any()) <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">Periksa kembali data yang dimasukkan.</div> @endif
            <form
                method="POST"
                action="{{ $editing ? route('users.update', $managedUser) : route('users.store') }}"
                class="space-y-5"
                x-data="{ role: @js(old('role', $managedUser->role ?: 'staff')) }"
            >
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="username" class="mb-1.5 block text-sm font-semibold">Username <span class="text-rose-500">*</span></label><input id="username" name="username" value="{{ old('username', $managedUser->username) }}" required maxlength="50" autocomplete="username" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('username') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="email" class="mb-1.5 block text-sm font-semibold">Email <span class="text-rose-500">*</span></label><input id="email" name="email" type="email" value="{{ old('email', $managedUser->email) }}" required maxlength="100" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="role" class="mb-1.5 block text-sm font-semibold">Peran <span class="text-rose-500">*</span></label><select id="role" name="role" x-model="role" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@foreach (['owner' => 'Owner', 'staff' => 'Staff', 'freelancer' => 'Freelancer / Kru', 'klien' => 'Klien'] as $value => $label)<option value="{{ $value }}" @selected(old('role', $managedUser->role ?: 'staff') === $value)>{{ $label }}</option>@endforeach</select>@error('role') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="password" class="mb-1.5 block text-sm font-semibold">Kata sandi @if (! $editing)<span class="text-rose-500">*</span>@endif</label><input id="password" name="password" type="password" @required(! $editing) autocomplete="{{ $editing ? 'new-password' : 'new-password' }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@if ($editing)<p class="mt-1.5 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti kata sandi.</p>@endif @error('password') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                </div>
                <div x-show="role === 'staff'" style="display: none">
                    <label for="unit_id" class="mb-1.5 block text-sm font-semibold">Unit bisnis <span class="text-rose-500">*</span></label>
                    <select id="unit_id" name="unit_id" :required="role === 'staff'" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih unit</option>@foreach ($units as $unit)<option value="{{ $unit->id }}" @selected(old('unit_id', $managedUser->unit_id) == $unit->id)>{{ $unit->nama_unit }}</option>@endforeach</select>
                    @error('unit_id') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div x-show="role === 'freelancer'" style="display: none">
                    <label for="keahlian" class="mb-1.5 block text-sm font-semibold">Keahlian</label>
                    <input id="keahlian" name="keahlian" value="{{ old('keahlian', $managedUser->keahlian) }}" maxlength="150" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">
                    @error('keahlian') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div x-show="role === 'klien'" style="display: none">
                    <label for="contact_id" class="mb-1.5 block text-sm font-semibold">Kontak klien <span class="text-rose-500">*</span></label>
                    <select id="contact_id" name="contact_id" :required="role === 'klien'" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih kontak</option>@foreach ($contacts as $contact)<option value="{{ $contact->id }}" @selected(old('contact_id', $managedUser->contact_id) == $contact->id)>{{ $contact->nama }}{{ $contact->klien_id ? ' — '.$contact->klien?->nama_perusahaan : '' }}</option>@endforeach</select>
                    @error('contact_id') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-sm text-indigo-800 dark:border-indigo-900/70 dark:bg-indigo-950/30 dark:text-indigo-200">
                    Input mengikuti kolom yang tersedia pada skema saat ini: unit untuk staff, keahlian untuk freelancer, dan kontak untuk akun klien.
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end dark:border-slate-800"><a href="{{ route('users.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Batal</a><button class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ $editing ? 'Simpan perubahan' : 'Simpan pengguna' }}</button></div>
            </form>
        </section>
    </div>
@endsection
