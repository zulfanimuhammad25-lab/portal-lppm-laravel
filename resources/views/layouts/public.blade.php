<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LPPM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
    <x-navbar />
    <main class="flex-1">
        <div class="mx-auto max-w-6xl px-4 py-8">
            <x-alert />
            @yield('content')
        </div>
    </main>
    <x-footer />
</body>
</html>
