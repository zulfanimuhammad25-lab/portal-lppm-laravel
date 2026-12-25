@php
    $brand = \App\Models\InstitutionProfile::where('key', 'site_name')->value('value') ?? 'LPPM';
@endphp
<header class="border-b border-slate-200 bg-white" x-data="{ open: false }">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="text-lg font-bold text-sky-800">{{ $brand }}</a>
        <button type="button" class="rounded-md border border-slate-300 p-2 md:hidden" @click="open = !open" aria-label="Toggle menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <nav class="hidden items-center gap-4 text-sm font-medium text-slate-700 md:flex">
            <a href="{{ route('home') }}" class="hover:text-sky-700">Beranda</a>
            <a href="{{ route('profile') }}" class="hover:text-sky-700">Profil</a>
            <a href="{{ route('grants.index') }}" class="hover:text-sky-700">Info Hibah</a>
            <a href="{{ route('news.index') }}" class="hover:text-sky-700">Berita</a>
            <a href="{{ route('announcements.index') }}" class="hover:text-sky-700">Pengumuman</a>
            <a href="{{ route('study-programs.index') }}" class="hover:text-sky-700">Program Studi</a>
            <a href="{{ route('facilities.index') }}" class="hover:text-sky-700">Fasilitas</a>
            <a href="{{ route('login') }}" class="rounded-md bg-sky-700 px-3 py-2 text-white hover:bg-sky-800">Login Admin</a>
        </nav>
    </div>
    <nav class="flex flex-col gap-2 border-t border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 md:hidden" x-show="open" x-cloak>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('profile') }}">Profil</a>
        <a href="{{ route('grants.index') }}">Info Hibah</a>
        <a href="{{ route('news.index') }}">Berita</a>
        <a href="{{ route('announcements.index') }}">Pengumuman</a>
        <a href="{{ route('study-programs.index') }}">Program Studi</a>
        <a href="{{ route('facilities.index') }}">Fasilitas</a>
        <a href="{{ route('login') }}" class="font-semibold text-sky-700">Login Admin</a>
    </nav>
</header>
