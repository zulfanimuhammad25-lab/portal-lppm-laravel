<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin &mdash; Portal LPPM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-secondary font-body text-on-surface antialiased">
    <main class="flex flex-1 items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-2 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">account_balance</span>
                </span>
                <span class="font-title text-lg font-semibold text-primary">Portal LPPM</span>
            </a>

            <div class="rounded-2xl border border-outline-variant bg-surface p-6 shadow-[0_16px_40px_-24px_rgba(15,41,74,0.35)] sm:p-8">
                <div class="mb-6 flex flex-col gap-1">
                    <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Masuk Panel Admin</h1>
                    <p class="text-sm text-on-surface-variant">Gunakan akun admin atau editor LPPM untuk mengelola konten portal.</p>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label text-xs font-semibold text-on-surface">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="nama@universitas.ac.id"
                               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="font-label text-xs font-semibold text-on-surface">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-on-surface-secondary">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-outline text-secondary focus:ring-secondary/30">
                        Ingat saya di perangkat ini
                    </label>
                    <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>

            <p class="mt-5 text-center text-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-on-secondary-container hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Portal Publik
                </a>
            </p>
        </div>
    </main>
</body>
</html>
