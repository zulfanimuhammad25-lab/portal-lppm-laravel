@php
    $brand = \App\Models\InstitutionProfile::where('key', 'site_name')->value('value') ?? 'LPPM Universitas';
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Info Hibah', 'route' => 'grants.index', 'active' => request()->routeIs('grants.*')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
    ];
@endphp

<header class="sticky top-0 z-30 border-b border-outline-variant bg-surface" x-data="{ open: false }">
    <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-on-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance</span>
            </span>
            <span class="font-title text-base font-semibold text-primary">{{ $brand }}</span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-0.5 xl:flex">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="rounded-lg px-2.5 py-1.5 font-label text-sm font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-secondary hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="{{ route('login') }}" class="hidden shrink-0 items-center justify-center gap-1.5 rounded-lg border border-primary bg-surface px-4 py-2 font-label text-sm font-semibold text-primary transition-colors duration-150 hover:bg-primary-container xl:inline-flex">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
            Login Admin
        </a>

        <button type="button" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-outline-variant text-primary transition-colors hover:bg-surface-secondary xl:hidden" @click="open = true" aria-label="Buka menu navigasi" :aria-expanded="open">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
        </button>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-40 xl:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div class="absolute inset-0 bg-primary/50" @click="open = false"></div>
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="absolute right-0 top-0 flex h-full w-72 max-w-[85vw] flex-col bg-surface shadow-xl">
            <div class="flex h-16 items-center justify-between gap-3 border-b border-outline-variant px-4">
                <span class="font-title text-base font-semibold text-primary">{{ $brand }}</span>
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-secondary" @click="open = false" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
                </button>
            </div>
            <nav class="flex flex-1 flex-col gap-1 overflow-y-auto p-3" aria-label="Navigasi mobile">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="rounded-lg px-3 py-2.5 font-label text-sm font-semibold {{ $item['active'] ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-secondary hover:text-primary' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-outline-variant p-4">
                <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-primary px-4 py-2.5 font-label text-sm font-semibold text-primary hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    Login Admin
                </a>
            </div>
        </div>
    </div>
</header>
