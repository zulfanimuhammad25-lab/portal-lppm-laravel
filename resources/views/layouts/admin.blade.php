<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin LPPM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased" x-data="{ open: false }">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-30 w-64 -translate-x-full bg-slate-900 text-slate-200 transition md:static md:translate-x-0" :class="open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" x-cloak>
            <div class="border-b border-slate-800 px-5 py-4 text-lg font-bold text-white">Admin LPPM</div>
            <nav class="flex flex-col gap-1 p-3 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Dashboard</a>
                <a href="{{ route('admin.grants.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Hibah</a>
                <a href="{{ route('admin.news.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Berita</a>
                <a href="{{ route('admin.announcements.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Pengumuman</a>
                <a href="{{ route('admin.facilities.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Fasilitas</a>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.study-programs.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Program Studi</a>
                    <a href="{{ route('admin.profile.edit') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Profil LPPM</a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-md px-3 py-2 hover:bg-slate-800">Pengguna</a>
                @endif
            </nav>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3">
                <button type="button" class="rounded-md border border-slate-300 px-2 py-1 md:hidden" @click="open = !open" aria-label="Toggle sidebar">Menu</button>
                <p class="truncate text-sm text-slate-600">{{ auth()->user()?->name }} ({{ auth()->user()?->role?->value }})</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">Logout</button>
                </form>
            </header>
            <main class="flex-1 p-4 md:p-6">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
