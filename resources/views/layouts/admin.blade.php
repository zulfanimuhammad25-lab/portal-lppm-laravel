<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin LPPM') &mdash; Panel Admin LPPM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-secondary font-body text-on-surface antialiased"
      x-data="{ sidebarOpen: false, deleteOpen: false, deleteAction: '', deleteName: '' }"
      @open-delete.window="deleteOpen = true; deleteAction = $event.detail.action; deleteName = $event.detail.name"
      @keydown.escape.window="sidebarOpen = false; deleteOpen = false">

    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;
        $menu = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Info Hibah', 'icon' => 'request_quote', 'route' => 'admin.grants.index', 'active' => request()->routeIs('admin.grants.*')],
            ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'active' => request()->routeIs('admin.news.*')],
            ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => request()->routeIs('admin.announcements.*')],
            ['label' => 'Fasilitas', 'icon' => 'science', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')],
        ];
        $adminMenu = [
            ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*')],
            ['label' => 'Profil LPPM', 'icon' => 'account_balance', 'route' => 'admin.profile.edit', 'active' => request()->routeIs('admin.profile.*')],
            ['label' => 'Manajemen Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
        ];
    @endphp

    {{-- Mobile sidebar backdrop --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-primary/50 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col bg-primary text-primary-container transition-transform duration-200 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           aria-label="Navigasi panel admin">
        <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-on-primary/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-secondary text-on-secondary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance</span>
                </span>
                <span class="font-title text-base font-semibold text-on-primary">Admin LPPM</span>
            </a>
            <button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary-container hover:bg-on-primary/10 lg:hidden" @click="sidebarOpen = false" aria-label="Tutup menu samping">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
            </button>
        </div>

        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto p-3" aria-label="Menu admin">
            <p class="px-3 pb-1 pt-2 font-label text-[11px] font-semibold uppercase tracking-wider text-primary-container/60">Menu Utama</p>
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-label text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-on-primary/10 hover:text-on-primary' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if ($isAdmin)
                <p class="mt-4 border-t border-on-primary/10 px-3 pb-1 pt-4 font-label text-[11px] font-semibold uppercase tracking-wider text-primary-container/60">Khusus Admin</p>
                @foreach ($adminMenu as $item)
                    <a href="{{ route($item['route']) }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-label text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-on-primary/10 hover:text-on-primary' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            @endif
        </nav>

        <div class="shrink-0 border-t border-on-primary/10 p-4">
            <div class="mb-3 flex items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary-container font-label text-sm font-semibold text-on-secondary-container">
                    {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate font-label text-sm font-semibold text-on-primary">{{ $user?->name }}</p>
                    <p class="truncate text-xs text-primary-container/70">{{ $user?->email }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex rounded-full bg-secondary/20 px-2.5 py-0.5 font-label text-xs font-semibold capitalize text-secondary">{{ $user?->role?->value }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-on-primary/25 px-3 py-1.5 font-label text-xs font-semibold text-primary-container transition hover:bg-on-primary/10 hover:text-on-primary">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main column --}}
    <div class="flex min-h-screen min-w-0 flex-col lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-outline-variant bg-surface px-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-outline-variant text-primary transition hover:bg-surface-secondary lg:hidden" @click="sidebarOpen = true" aria-label="Buka menu samping">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                </button>
                <nav aria-label="Breadcrumb" class="hidden min-w-0 items-center gap-1.5 text-sm sm:flex">
                    <span class="text-on-surface-variant">Panel Admin</span>
                    <span class="text-outline" aria-hidden="true">/</span>
                    <span class="truncate font-semibold text-primary">@yield('title', 'Dashboard')</span>
                </nav>
                <span class="truncate font-headline text-base font-semibold text-primary sm:hidden">@yield('title', 'Dashboard')</span>
            </div>
            <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-2.5 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary sm:px-3" target="_blank" rel="noopener">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                <span class="hidden sm:inline">Lihat Portal Publik</span>
                <span class="sm:hidden">Portal</span>
            </a>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div class="mx-auto w-full max-w-[1200px]">
                <x-alert />
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Delete confirmation modal --}}
    <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="absolute inset-0 bg-primary/50" @click="deleteOpen = false"></div>
        <div x-show="deleteOpen"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="relative w-full max-w-md rounded-2xl border border-outline-variant bg-surface p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-error/10 text-error">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">warning</span>
                </span>
                <div class="min-w-0">
                    <h2 id="delete-modal-title" class="font-headline text-lg font-semibold text-primary">Hapus Data?</h2>
                    <p class="mt-1 break-words text-sm leading-[22px] text-on-surface-variant">
                        Apakah Anda yakin ingin menghapus <span class="font-semibold text-on-surface" x-text="deleteName"></span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button" class="rounded-lg border border-outline-variant bg-surface px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary" @click="deleteOpen = false">Batal</button>
                <form method="POST" :action="deleteAction">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg bg-error px-4 py-2 font-label text-sm font-semibold text-on-error transition hover:opacity-90">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
