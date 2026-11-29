<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pemesanan Layanan' }} — FNN Studio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-slate-50 antialiased text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('order.create') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 font-bold text-white shadow-xs">
                    FN
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900">FNN Studio</div>
                    <div class="text-[11px] text-slate-500">Raya Kreatif Studio &amp; Innovation</div>
                </div>
            </a>

            <a href="{{ route('login') }}" class="text-xs font-medium text-slate-500 hover:text-indigo-600">
                Portal Internal &rarr;
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
