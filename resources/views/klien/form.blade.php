@extends('layouts.app')

@section('title', $editing ? 'Ubah Klien' : 'Tambah Klien')
@section('subtitle', 'Informasi perusahaan klien')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('kliens.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-300">← Kembali ke Klien</a>
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-6"><p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Manajemen</p><h1 class="mt-1 text-2xl font-bold tracking-tight">{{ $editing ? 'Ubah data klien' : 'Tambah klien' }}</h1></div>
            @if ($errors->any()) <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">Periksa kembali data yang dimasukkan.</div> @endif
            <form method="POST" action="{{ $editing ? route('kliens.update', $klien) : route('kliens.store') }}" class="space-y-5">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div><label for="nama_perusahaan" class="mb-1.5 block text-sm font-semibold">Nama perusahaan <span class="text-rose-500">*</span></label><input id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $klien->nama_perusahaan) }}" required maxlength="100" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">@error('nama_perusahaan') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                <div><label for="alamat" class="mb-1.5 block text-sm font-semibold">Alamat</label><textarea id="alamat" name="alamat" rows="3" maxlength="255" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">{{ old('alamat', $klien->alamat) }}</textarea>@error('alamat') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror</div>
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end dark:border-slate-800"><a href="{{ route('kliens.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Batal</a><button class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ $editing ? 'Simpan perubahan' : 'Simpan klien' }}</button></div>
            </form>
        </section>
    </div>
@endsection
