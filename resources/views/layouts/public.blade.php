<!DOCTYPE html>
<html lang="id" class="h-full bg-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pemesanan Layanan' }} — FNN Studio</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-canvas font-sans antialiased text-ink">
    <header class="border-b border-ink/10 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand font-bold text-white shadow-xs">
                    FN
                </div>
                <div>
                    <div class="text-sm font-bold text-ink">FNN Studio</div>
                    <div class="text-[11px] text-ink-muted">Raya Kreatif Studio &amp; Innovation</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-xs font-semibold text-ink-muted transition hover:bg-canvas/60 hover:text-brand sm:block">
                    Login Owner / Staff
                </a>
                <a href="{{ route('order.create') }}" class="rounded-lg bg-brand px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-brand-dark">
                    Booking
                </a>
            </nav>
        </div>
    </header>

    <main class="{{ request()->routeIs('home') ? '' : 'mx-auto max-w-6xl px-4 py-8 sm:px-6' }}">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
