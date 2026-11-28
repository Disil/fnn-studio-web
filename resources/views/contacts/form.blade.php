@extends('layouts.app')

@section('title', $editing ? 'Ubah Kontak' : 'Tambah Kontak')
@section('subtitle', 'Informasi kontak klien')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('contacts.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-300">← Kembali ke Kontak</a>
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-6"><p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Manajemen</p><h1 class="mt-1 text-2xl font-bold tracking-tight">{{ $editing ? 'Ubah kontak' : 'Tambah kontak' }}</h1></div>
            @if ($errors->any()) <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">Periksa kembali data yang dimasukkan.</div> @endif
            <form method="POST" action="{{ $editing ? route('contacts.update', $contact) : route('contacts.store') }}" class="space-y-5">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div><label for="klien_id" class="mb-1.5 block text-sm font-semibold">Perusahaan klien</label><select id="klien_id" name="klien_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950"><option value="">Tidak ditautkan</option>@foreach ($kliens as $klien)<option value="{{ $klien->id }}" @selected(old('klien_id', $contact->klien_id) == $klien->id)>{{ $klien->nama_perusahaan }}</option>@endforeach</select>@error('klien_id') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="nama" class="mb-1.5 block text-sm font-semibold">Nama <span class="text-rose-500">*</span></label><input id="nama" name="nama" value="{{ old('nama', $contact->nama) }}" required maxlength="100" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('nama') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="jabatan" class="mb-1.5 block text-sm font-semibold">Jabatan</label><input id="jabatan" name="jabatan" value="{{ old('jabatan', $contact->jabatan) }}" maxlength="50" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('jabatan') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="nomor_telepon" class="mb-1.5 block text-sm font-semibold">Nomor telepon</label><input id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $contact->nomor_telepon) }}" maxlength="20" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('nomor_telepon') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                    <div><label for="email" class="mb-1.5 block text-sm font-semibold">Email</label><input id="email" name="email" type="email" value="{{ old('email', $contact->email) }}" maxlength="150" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end dark:border-slate-800"><a href="{{ route('contacts.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Batal</a><button class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ $editing ? 'Simpan perubahan' : 'Simpan kontak' }}</button></div>
            </form>
        </section>
    </div>
@endsection
