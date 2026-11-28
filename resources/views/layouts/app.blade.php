<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Dashboard') - FNN Studio</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                x-on:click="sidebarOpen = false"
                class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-sm lg:hidden"
                style="display: none"
                aria-hidden="true"
            ></div>

            <aside
                class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 dark:border-slate-800 dark:bg-slate-900 lg:translate-x-0"
                x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                aria-label="Navigasi utama"
            >
                <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6 dark:border-slate-800">
                    <span class="grid size-10 place-items-center rounded-xl bg-indigo-600 text-sm font-black tracking-tight text-white shadow-lg shadow-indigo-600/20">FN</span>
                    <div class="leading-tight">
                        <p class="text-lg font-extrabold tracking-tight">FNN'</p>
                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">Studio workspace</p>
                    </div>
                    <button
                        type="button"
                        x-on:click="sidebarOpen = false"
                        class="ml-auto rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden dark:hover:bg-slate-800"
                        aria-label="Tutup navigasi"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-4 py-6" aria-label="Menu">
                    <a
                        href="{{ route('dashboard') }}"
                        @if (request()->routeIs('dashboard')) aria-current="page" @endif
                        class="{{ request()->routeIs('dashboard') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75v9a.75.75 0 0 1-.75.75h-5.25v-6h-4.5v6H4.5a.75.75 0 0 1-.75-.75v-9Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    @can('viewAny', \App\Models\Project::class)
                        <section class="mt-8">
                            <h2 class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Operasional</h2>
                            <div class="mt-3 space-y-1 border-l border-slate-200 pl-3 dark:border-slate-700">
                                @foreach (['Projek / Booking', 'Workboard', 'Jadwal'] as $menuItem)
                                    <div aria-disabled="true" title="Halaman belum tersedia" class="flex cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm text-slate-400 dark:text-slate-500">
                                        <span>{{ $menuItem }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400 dark:bg-slate-800 dark:text-slate-500">Segera</span>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endcan

                    @can('viewAny', \App\Models\Payment::class)
                        <section class="mt-8">
                            <h2 class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Keuangan</h2>
                            <div class="mt-3 space-y-1 border-l border-slate-200 pl-3 dark:border-slate-700">
                                @foreach (['Pembayaran', 'Laporan'] as $menuItem)
                                    <div aria-disabled="true" title="Halaman belum tersedia" class="flex cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm text-slate-400 dark:text-slate-500">
                                        <span>{{ $menuItem }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400 dark:bg-slate-800 dark:text-slate-500">Segera</span>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endcan

                    @if (
                        auth()->user()->can('viewAny', \App\Models\UnitBisnis::class)
                        || auth()->user()->can('viewAny', \App\Models\JenisLayanan::class)
                        || auth()->user()->can('viewAny', \App\Models\Paket::class)
                    )
                        <section class="mt-8">
                            <h2 class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Produk &amp; Harga</h2>
                            <div class="mt-3 space-y-1 border-l border-slate-200 pl-3 dark:border-slate-700">
                                @can('viewAny', \App\Models\UnitBisnis::class)
                                    <a href="{{ route('unit-bisnis.index') }}" @if (request()->routeIs('unit-bisnis.*')) aria-current="page" @endif class="{{ request()->routeIs('unit-bisnis.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Unit Bisnis</span>
                                    </a>
                                @endcan
                                @can('viewAny', \App\Models\JenisLayanan::class)
                                    <a href="{{ route('jenis-layanan.index') }}" @if (request()->routeIs('jenis-layanan.*')) aria-current="page" @endif class="{{ request()->routeIs('jenis-layanan.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Jenis Layanan</span>
                                    </a>
                                @endcan
                                @can('viewAny', \App\Models\Paket::class)
                                    <a href="{{ route('paket.index') }}" @if (request()->routeIs('paket.*')) aria-current="page" @endif class="{{ request()->routeIs('paket.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Paket</span>
                                    </a>
                                @endcan
                            </div>
                        </section>
                    @endif

                    @if (
                        auth()->user()->can('viewAny', \App\Models\Klien::class)
                        || auth()->user()->can('viewAny', \App\Models\Contact::class)
                        || auth()->user()->can('viewAny', \App\Models\User::class)
                    )
                        <section class="mt-8">
                            <h2 class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Manajemen</h2>
                            <div class="mt-3 space-y-1 border-l border-slate-200 pl-3 dark:border-slate-700">
                                @can('viewAny', \App\Models\Klien::class)
                                    <a href="{{ route('kliens.index') }}" @if (request()->routeIs('kliens.*')) aria-current="page" @endif class="{{ request()->routeIs('kliens.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Klien</span>
                                    </a>
                                @endcan
                                @can('viewAny', \App\Models\Contact::class)
                                    <a href="{{ route('contacts.index') }}" @if (request()->routeIs('contacts.*')) aria-current="page" @endif class="{{ request()->routeIs('contacts.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Kontak</span>
                                    </a>
                                @endcan
                                @can('viewAny', \App\Models\User::class)
                                    <a href="{{ route('users.index') }}" @if (request()->routeIs('users.*')) aria-current="page" @endif class="{{ request()->routeIs('users.*') ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }} flex items-center justify-between rounded-lg px-3 py-2 text-sm">
                                        <span>Pengguna &amp; Kru</span>
                                    </a>
                                @endcan
                            </div>
                        </section>
                    @endif
                </nav>

                <div class="border-t border-slate-100 px-6 py-4 dark:border-slate-800">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Raya Kreatif Studio</p>
                    <p class="mt-1 text-[10px] text-slate-400">Sistem Manajemen Projek</p>
                </div>
            </aside>

            <div class="min-h-screen lg:pl-72">
                <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/90">
                    <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <button
                                type="button"
                                x-on:click="sidebarOpen = true"
                                class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                aria-label="Buka navigasi"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <nav aria-label="Breadcrumb" class="min-w-0">
                                <ol class="flex items-center gap-2 text-sm">
                                    <li class="hidden text-slate-400 sm:block">Workspace</li>
                                    <li class="hidden text-slate-300 sm:block" aria-hidden="true">/</li>
                                    <li class="truncate font-semibold text-slate-800 dark:text-slate-100">
                                        {{ \Illuminate\Support\Str::headline(last(explode('.', request()->route()?->getName() ?? 'dashboard'))) }}
                                    </li>
                                </ol>
                                <p class="mt-1 truncate text-xs text-slate-500 dark:text-slate-400">@yield('subtitle', 'Ringkasan aktivitas FNN Studio')</p>
                            </nav>
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <div class="hidden text-right sm:block">
                                <p class="max-w-40 truncate text-sm font-semibold text-slate-800 dark:text-slate-100">{{ auth()->user()->username }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ ['owner' => 'Owner', 'staff' => 'Staff', 'freelancer' => 'Freelancer', 'klien' => 'Klien'][auth()->user()->role] ?? 'Pengguna' }}
                                </p>
                            </div>
                            <div class="grid size-10 place-items-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 ring-2 ring-white dark:bg-indigo-500/15 dark:text-indigo-300 dark:ring-slate-900" aria-label="Inisial {{ auth()->user()->username }}">
                                {{ auth()->user()->initials() }}
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 dark:border-slate-700 dark:text-slate-300 dark:hover:border-rose-900 dark:hover:bg-rose-950/40 dark:hover:text-rose-300"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-8 sm:py-10">
                    @yield('content')
                </main>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
