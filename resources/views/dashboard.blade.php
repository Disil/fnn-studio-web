@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas FNN Studio')

@section('content')
    <section>
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 dark:text-slate-400">Workspace {{ $roleLabel }}</p>
                </div>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">
                    Selamat datang, {{ $user->username }}
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">
                    Berikut ringkasan informasi yang tersedia untuk akun Anda.
                </p>
            </div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($metrics as $metric)
                <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-950/[0.02] transition hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-950/5 dark:border-slate-800 dark:bg-slate-900">
                    <div class="absolute right-0 top-0 size-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-indigo-50 transition group-hover:scale-125 dark:bg-indigo-500/5"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</p>
                            <span class="grid size-9 place-items-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-300" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 18.5h16M6.5 15V9.5m5.5 5.5V5m5.5 10V8" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-5 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">
                            @if ($metric['format'] === 'currency')
                                Rp {{ number_format((float) $metric['value'], 0, ',', '.') }}
                            @else
                                {{ number_format((int) $metric['value'], 0, ',', '.') }}
                            @endif
                        </p>
                        <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ $metric['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-950/[0.02] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                <div>
                    <h2 class="font-semibold text-slate-900 dark:text-white">Mulai dari sini</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Menu akan aktif saat halaman modul tersedia.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    Sesi {{ $roleLabel }} aktif
                </span>
            </div>
            <div class="grid gap-4 p-6 sm:grid-cols-2">
                <div class="flex items-start gap-3 rounded-xl bg-slate-50 p-4 dark:bg-slate-800/60">
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white text-indigo-600 shadow-sm dark:bg-slate-900 dark:text-indigo-300" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6.75h12M8 12h12M8 17.25h12M4.5 6.75h.01M4.5 12h.01m0 5.25h.01" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Informasi sesuai akses</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Statistik di atas hanya mencakup data yang dapat Anda akses berdasarkan role.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl bg-slate-50 p-4 dark:bg-slate-800/60">
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white text-emerald-600 shadow-sm dark:bg-slate-900 dark:text-emerald-300" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.25 4.25L19 7" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Siap untuk alur kerja</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Navigasi modul akan mengikuti hak akses Anda saat fitur terkait diluncurkan.</p>
                    </div>
                </div>
            </div>
        </section>
    </section>
@endsection
