<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="FNN Studio menghadirkan layanan fotografi, videografi, animasi, dan produksi konten kreatif.">
    <title>FNN Studio</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas font-sans text-ink antialiased">
    <header class="border-b border-ink/10 bg-canvas">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="FNN Studio - Beranda">
                <div class="flex h-10 w-10 items-center justify-center rounded-md bg-brand font-bold text-white">
                    FN
                </div>
                <div>
                    <div class="text-sm font-bold text-ink">FNN Studio</div>
                    <div class="text-[10px] uppercase tracking-[0.22em] text-ink-muted">Raya Kreatif</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi utama">
                <a href="#portofolio" class="hidden rounded-md px-3 py-2 text-sm font-medium text-ink-muted transition hover:text-brand md:block">
                    Portofolio
                </a>
                <a href="{{ route('login') }}" class="rounded-md border border-brand/30 px-3.5 py-2.5 text-xs font-semibold text-brand transition hover:border-brand hover:bg-surface sm:text-sm">
                    Login Owner / Staff
                </a>
                <a href="{{ route('order.create') }}" class="rounded-md bg-brand px-3.5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-dark sm:text-sm">
                    Booking
                </a>
            </nav>
        </div>
    </header>

    <main>
        <section class="px-5 pb-20 pt-16 sm:px-8 sm:pb-28 sm:pt-24">
            <div class="mx-auto grid max-w-7xl items-end gap-12 lg:grid-cols-[1fr_0.75fr]">
                <div>
                    <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.32em] text-accent">
                        <span class="h-px w-8 bg-accent"></span>
                        Studio &amp; Creative Innovation
                    </p>
                    <h1 class="max-w-4xl text-5xl font-semibold leading-[0.98] tracking-tight text-brand sm:text-7xl lg:text-8xl">
                        Membuat momen
                        <span class="text-ink-muted">jadi karya.</span>
                    </h1>
                    <p class="mt-8 max-w-xl text-base leading-7 text-ink-muted sm:text-lg">
                        FNN Studio adalah mitra kreatif untuk fotografi, video, animasi, dan konten visual. Dari ide awal hingga hasil akhir, setiap detail kami arahkan untuk membangun cerita yang kuat dan autentik.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('order.create') }}" class="rounded-md bg-accent px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-accent-dark">
                            Mulai Booking
                        </a>
                        <a href="#portofolio" class="rounded-md border border-brand/30 px-5 py-3.5 text-sm font-semibold text-brand transition hover:border-brand hover:bg-surface">
                            Lihat Portofolio
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2 rounded-lg bg-surface p-3">
                        <div class="relative flex aspect-[16/9] items-end overflow-hidden rounded-md bg-brand">
                            <div class="absolute right-6 top-6 h-20 w-20 rounded-full border-2 border-white/25"></div>
                            <div class="absolute right-12 top-12 h-8 w-8 rounded-full bg-highlight"></div>
                            <div class="absolute inset-x-0 bottom-0 h-1/3 bg-brand-dark"></div>
                            <div class="relative p-5">
                                <div class="h-2 w-16 rounded-full bg-highlight"></div>
                                <div class="mt-3 h-2 w-28 rounded-full bg-white/40"></div>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-lg bg-surface p-5">
                        <div class="text-3xl font-semibold text-brand">2</div>
                        <div class="mt-1 text-xs leading-5 text-ink-muted">Unit kreatif: Studio &amp; Innovation</div>
                    </div>
                    <div class="rounded-lg bg-surface p-5">
                        <div class="text-3xl font-semibold text-brand">360°</div>
                        <div class="mt-1 text-xs leading-5 text-ink-muted">Solusi visual dari konsep hingga produksi</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="border-y border-ink/10 bg-surface px-5 py-20 sm:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-accent">Layanan</p>
                        <h2 class="mt-3 text-3xl font-semibold text-brand sm:text-4xl">Dua unit, satu standar kreatif.</h2>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-ink-muted">
                        Pilih layanan sesuai kebutuhan bisnis, proyek personal, atau kampanye brand.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2">
                    <article class="group rounded-lg border border-ink/10 bg-white p-6 transition hover:border-brand/40 sm:p-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-md bg-brand text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-.977H9.576a2.192 2.192 0 0 0-1.736.977l-.813 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            </svg>
                        </div>
                        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.24em] text-ink-muted">Raya Kreatif Studio</p>
                        <h3 class="mt-3 text-2xl font-semibold text-ink">Fotografi &amp; Sesi Kreatif</h3>
                        <p class="mt-4 text-sm leading-7 text-ink-muted">
                            Fotografi wisuda, prewedding, produk, dan kebutuhan visual personal maupun bisnis dengan jadwal sesi yang terencana.
                        </p>
                    </article>

                    <article class="group rounded-lg border border-ink/10 bg-white p-6 transition hover:border-brand/40 sm:p-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-md bg-highlight text-ink">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-2.72a.75.75 0 0 1 1.13.65v7.14a.75.75 0 0 1-1.13.65l-4.72-2.72m-11.25 2.85V7.55c0-.8.65-1.45 1.45-1.45h8.1c.8 0 1.45.65 1.45 1.45v8.9c0 .8-.65 1.45-1.45 1.45h-8.1A1.45 1.45 0 0 1 4.5 16.45Z" />
                            </svg>
                        </div>
                        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.24em] text-ink-muted">Raya Kreatif Innovation</p>
                        <h3 class="mt-3 text-2xl font-semibold text-ink">Video, Animasi &amp; LMS</h3>
                        <p class="mt-4 text-sm leading-7 text-ink-muted">
                            Produksi video, animasi 2D/3D, company profile, serta konten pembelajaran HSSE dan LMS interaktif.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="portofolio" class="px-5 py-20 sm:px-8 sm:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-accent">Portofolio</p>
                    <h2 class="mt-3 text-3xl font-semibold text-brand sm:text-5xl">Cerita pilihan dalam berbagai format.</h2>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="group overflow-hidden rounded-lg bg-surface">
                        <div class="relative aspect-[4/3] overflow-hidden bg-brand">
                            <div class="absolute bottom-0 left-8 h-3/5 w-2/5 rounded-t-full bg-brand-dark"></div>
                            <div class="absolute right-8 top-8 h-10 w-10 rounded-full bg-highlight"></div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand">Fotografi</p>
                            <h3 class="mt-2 text-lg font-semibold text-ink">Wisuda &amp; Personal Portrait</h3>
                        </div>
                    </article>

                    <article class="group overflow-hidden rounded-lg bg-surface">
                        <div class="relative aspect-[4/3] overflow-hidden bg-success">
                            <div class="absolute bottom-8 left-1/2 h-24 w-16 -translate-x-1/2 rounded-sm bg-surface"></div>
                            <div class="absolute bottom-0 inset-x-0 h-8 bg-ink/25"></div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-success">Commercial</p>
                            <h3 class="mt-2 text-lg font-semibold text-ink">Produk &amp; Brand Campaign</h3>
                        </div>
                    </article>

                    <article class="group overflow-hidden rounded-lg bg-surface sm:col-span-2 lg:col-span-1">
                        <div class="relative aspect-[4/3] overflow-hidden bg-accent">
                            <div class="absolute left-1/2 top-1/2 h-0 w-0 -translate-x-1/3 -translate-y-1/2 border-y-[28px] border-l-[44px] border-y-transparent border-l-surface"></div>
                            <div class="absolute bottom-6 inset-x-6 h-1 rounded-full bg-white/25">
                                <div class="h-1 w-2/5 rounded-full bg-highlight"></div>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Motion</p>
                            <h3 class="mt-2 text-lg font-semibold text-ink">Animasi &amp; Video Interaktif</h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="px-5 pb-20 sm:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-6 rounded-lg bg-brand p-7 sm:flex-row sm:items-center sm:justify-between sm:p-10">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-highlight">Siap memulai?</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Diskusikan kebutuhan produksi Anda.</h2>
                    </div>
                    <a href="{{ route('order.create') }}" class="shrink-0 rounded-md bg-highlight px-5 py-3 text-sm font-semibold text-ink transition hover:bg-white">
                        Buat Booking
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-ink/10 px-5 py-8 sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 text-sm text-ink-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} FNN Studio. Semua hak dilindungi.</p>
            <div class="flex gap-5">
                <a href="{{ route('order.create') }}" class="hover:text-brand">Booking</a>
                <a href="{{ route('login') }}" class="hover:text-brand">Portal Internal</a>
            </div>
        </div>
    </footer>
</body>
</html>
