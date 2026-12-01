<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="FNN Studio menghadirkan layanan fotografi, videografi, animasi, dan produksi konten kreatif.">
    <title>FNN Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-950 text-slate-100 antialiased">
    <header class="absolute inset-x-0 top-0 z-20 border-b border-white/10">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="FNN Studio - Beranda">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 font-bold text-white">
                    FN
                </div>
                <div>
                    <div class="text-sm font-bold text-white">FNN Studio</div>
                    <div class="text-[10px] uppercase tracking-[0.22em] text-slate-400">Raya Kreatif</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi utama">
                <a href="#portofolio" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:text-white md:block">
                    Portofolio
                </a>
                <a href="{{ route('login') }}" class="rounded-lg border border-white/15 px-3.5 py-2.5 text-xs font-semibold text-white transition hover:border-white/30 hover:bg-white/5 sm:text-sm">
                    Login Owner / Staff
                </a>
                <a href="{{ route('order.create') }}" class="rounded-lg bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-950 transition hover:bg-indigo-100 sm:text-sm">
                    Booking
                </a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative isolate overflow-hidden px-5 pb-20 pt-36 sm:px-8 sm:pb-28 sm:pt-44">
            <div class="absolute inset-0 -z-20 bg-[radial-gradient(circle_at_75%_20%,rgba(99,102,241,0.25),transparent_32%),radial-gradient(circle_at_20%_70%,rgba(244,114,182,0.12),transparent_28%)]"></div>
            <div class="absolute inset-x-0 bottom-0 -z-10 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

            <div class="mx-auto grid max-w-7xl items-end gap-12 lg:grid-cols-[1fr_0.75fr]">
                <div>
                    <p class="mb-5 text-xs font-semibold uppercase tracking-[0.32em] text-indigo-300">
                        Studio &amp; Creative Innovation
                    </p>
                    <h1 class="max-w-4xl text-5xl font-semibold leading-[0.96] tracking-tight text-white sm:text-7xl lg:text-8xl">
                        Membuat momen
                        <span class="text-slate-500">jadi karya.</span>
                    </h1>
                    <p class="mt-8 max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                        FNN Studio adalah mitra kreatif untuk fotografi, video, animasi, dan konten visual. Dari ide awal hingga hasil akhir, setiap detail kami arahkan untuk membangun cerita yang kuat dan autentik.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('order.create') }}" class="rounded-xl bg-indigo-500 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-400">
                            Mulai Booking
                        </a>
                        <a href="#portofolio" class="rounded-xl border border-white/15 px-5 py-3.5 text-sm font-semibold text-white transition hover:border-white/30 hover:bg-white/5">
                            Lihat Portofolio
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2 overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-indigo-500/25 via-slate-900 to-pink-500/15 p-6 sm:p-8">
                        <div class="flex aspect-[16/9] items-end overflow-hidden rounded-2xl border border-white/10 bg-[radial-gradient(circle_at_70%_30%,rgba(255,255,255,0.24),transparent_18%),linear-gradient(135deg,#312e81,#1e293b)]">
                            <div class="p-5">
                                <div class="h-2 w-16 rounded-full bg-indigo-300"></div>
                                <div class="mt-3 h-2 w-28 rounded-full bg-white/30"></div>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900 p-5">
                        <div class="text-3xl font-semibold text-white">2</div>
                        <div class="mt-1 text-xs leading-5 text-slate-400">Unit kreatif: Studio &amp; Innovation</div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900 p-5">
                        <div class="text-3xl font-semibold text-white">360°</div>
                        <div class="mt-1 text-xs leading-5 text-slate-400">Solusi visual dari konsep hingga produksi</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="border-y border-white/10 bg-white/[0.02] px-5 py-20 sm:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-indigo-300">Layanan</p>
                        <h2 class="mt-3 text-3xl font-semibold text-white sm:text-4xl">Dua unit, satu standar kreatif.</h2>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-slate-400">
                        Pilih layanan sesuai kebutuhan bisnis, proyek personal, atau kampanye brand.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2">
                    <article class="group rounded-3xl border border-white/10 bg-slate-900/70 p-6 transition hover:border-indigo-400/40 sm:p-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-500/15 text-indigo-300">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-.977H9.576a2.192 2.192 0 0 0-1.736.977l-.813 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            </svg>
                        </div>
                        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Raya Kreatif Studio</p>
                        <h3 class="mt-3 text-2xl font-semibold text-white">Fotografi &amp; Sesi Kreatif</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-400">
                            Fotografi wisuda, prewedding, produk, dan kebutuhan visual personal maupun bisnis dengan jadwal sesi yang terencana.
                        </p>
                    </article>

                    <article class="group rounded-3xl border border-white/10 bg-slate-900/70 p-6 transition hover:border-pink-400/40 sm:p-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-pink-500/15 text-pink-300">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-2.72a.75.75 0 0 1 1.13.65v7.14a.75.75 0 0 1-1.13.65l-4.72-2.72m-11.25 2.85V7.55c0-.8.65-1.45 1.45-1.45h8.1c.8 0 1.45.65 1.45 1.45v8.9c0 .8-.65 1.45-1.45 1.45h-8.1A1.45 1.45 0 0 1 4.5 16.45Z" />
                            </svg>
                        </div>
                        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Raya Kreatif Innovation</p>
                        <h3 class="mt-3 text-2xl font-semibold text-white">Video, Animasi &amp; LMS</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-400">
                            Produksi video, animasi 2D/3D, company profile, serta konten pembelajaran HSSE dan LMS interaktif.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="portofolio" class="px-5 py-20 sm:px-8 sm:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-indigo-300">Portofolio</p>
                    <h2 class="mt-3 text-3xl font-semibold text-white sm:text-5xl">Cerita pilihan dalam berbagai format.</h2>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="group overflow-hidden rounded-3xl border border-white/10 bg-slate-900">
                        <div class="aspect-[4/3] bg-[linear-gradient(145deg,#1e1b4b,#4f46e5_55%,#fb7185)] p-5">
                            <div class="h-full rounded-2xl border border-white/15 bg-white/5 backdrop-blur-sm"></div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-[0.18em] text-indigo-300">Fotografi</p>
                            <h3 class="mt-2 text-lg font-semibold text-white">Wisuda &amp; Personal Portrait</h3>
                        </div>
                    </article>

                    <article class="group overflow-hidden rounded-3xl border border-white/10 bg-slate-900">
                        <div class="aspect-[4/3] bg-[linear-gradient(145deg,#0f172a,#0891b2_58%,#a3e635)] p-5">
                            <div class="h-full rounded-2xl border border-white/15 bg-white/5 backdrop-blur-sm"></div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-[0.18em] text-cyan-300">Commercial</p>
                            <h3 class="mt-2 text-lg font-semibold text-white">Produk &amp; Brand Campaign</h3>
                        </div>
                    </article>

                    <article class="group overflow-hidden rounded-3xl border border-white/10 bg-slate-900 sm:col-span-2 lg:col-span-1">
                        <div class="aspect-[4/3] bg-[linear-gradient(145deg,#3f3f46,#7c3aed_55%,#ec4899)] p-5">
                            <div class="h-full rounded-2xl border border-white/15 bg-white/5 backdrop-blur-sm"></div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-[0.18em] text-pink-300">Motion</p>
                            <h3 class="mt-2 text-lg font-semibold text-white">Animasi &amp; Video Interaktif</h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="px-5 pb-20 sm:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-6 rounded-3xl border border-indigo-400/20 bg-gradient-to-r from-indigo-600 to-violet-600 p-7 sm:flex-row sm:items-center sm:justify-between sm:p-10">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-indigo-100">Siap memulai?</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Diskusikan kebutuhan produksi Anda.</h2>
                    </div>
                    <a href="{{ route('order.create') }}" class="shrink-0 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">
                        Buat Booking
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 px-5 py-8 sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} FNN Studio. Semua hak dilindungi.</p>
            <div class="flex gap-5">
                <a href="{{ route('order.create') }}" class="hover:text-slate-300">Booking</a>
                <a href="{{ route('login') }}" class="hover:text-slate-300">Portal Internal</a>
            </div>
        </div>
    </footer>
</body>
</html>
