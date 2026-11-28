@extends('layouts.app')

@section('title', 'Unit Bisnis')
@section('subtitle', 'Kelola unit bisnis dan lokasinya')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Master data</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">Unit Bisnis</h1>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Daftar unit operasional FNN Studio.</p>
            </div>
            @can('create', \App\Models\UnitBisnis::class)
                <a href="{{ route('unit-bisnis.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Tambah unit</a>
            @endcan
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</div>
        @endif
        @error('delete')
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">{{ $message }}</div>
        @enderror

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <form method="GET" action="{{ route('unit-bisnis.index') }}" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row dark:border-slate-800">
                <label for="search" class="sr-only">Cari unit bisnis</label>
                <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Cari nama atau lokasi..." class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950">
                <button class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('unit-bisnis.index') }}" class="rounded-xl px-3 py-2.5 text-center text-sm font-semibold text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">Reset</a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950/60 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Nama unit</th>
                            <th class="px-5 py-3.5">Lokasi</th>
                            <th class="px-5 py-3.5">Jenis layanan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($unitBisnis as $unit)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-4 font-semibold text-slate-800 dark:text-slate-100">{{ $unit->nama_unit }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $unit->lokasi ?: '—' }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $unit->jenis_layanan_count }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        @can('update', $unit)
                                            <a href="{{ route('unit-bisnis.edit', $unit) }}" class="rounded-lg px-3 py-1.5 font-semibold text-indigo-700 hover:bg-indigo-50 dark:text-indigo-300 dark:hover:bg-indigo-500/10">Ubah</a>
                                        @endcan
                                        @can('delete', $unit)
                                            <form method="POST" action="{{ route('unit-bisnis.destroy', $unit) }}" onsubmit="return confirm('Hapus unit bisnis ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-lg px-3 py-1.5 font-semibold text-rose-700 hover:bg-rose-50 dark:text-rose-300 dark:hover:bg-rose-500/10">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-12 text-center text-slate-500 dark:text-slate-400">Belum ada unit bisnis yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($unitBisnis->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 dark:border-slate-800">{{ $unitBisnis->links() }}</div>
            @endif
        </section>
    </div>
@endsection
