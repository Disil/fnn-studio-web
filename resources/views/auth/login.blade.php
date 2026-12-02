<!DOCTYPE html>
<html lang="id" class="h-full bg-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — FNN Studio</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center px-4 py-12 antialiased">`
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-lg font-bold text-white ">
                FN
            </div>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">FNN Studio</h1>
            <p class="mt-1 text-sm text-ink-muted">Portal Administratif</p>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white p-8 shadow-sm">
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-ink">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@fnnstudio.com"
                        class="mt-1.5 block w-full rounded-lg border border-ink/20 px-3.5 py-2.5 text-sm text-ink placeholder-ink-muted/60 shadow-xs focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="mt-1.5 block w-full rounded-lg border border-ink/20 px-3.5 py-2.5 text-sm text-ink placeholder-ink-muted/60 shadow-xs focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-ink-muted">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-ink/20 text-brand focus:ring-brand"
                        >
                        Ingat saya
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-brand-dark focus:ring-2 focus:ring-brand focus:ring-offset-2 focus:outline-none"
                >
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-ink-muted">
            <a href="{{ route('home') }}"
               class="text-ink hover:text-ink/80 underline"
            >
                Kembali ke Beranda
            </a>
        </p>
    </div>
</body>
</html>
