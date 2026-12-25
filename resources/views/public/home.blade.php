@extends('layouts.public')

@section('title', 'Beranda - LPPM')

@section('content')
    <section class="rounded-2xl bg-gradient-to-r from-sky-900 to-sky-700 px-6 py-10 text-white">
        <h1 class="max-w-3xl text-2xl font-bold leading-tight sm:text-4xl">{{ $profile['hero_title'] ?? 'Portal LPPM' }}</h1>
        <p class="mt-3 max-w-2xl text-sm text-sky-100 sm:text-base">{{ $profile['hero_subtitle'] ?? '' }}</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('grants.index') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-sky-900 hover:bg-sky-50">Info Hibah Terbaru</a>
            <a href="{{ route('profile') }}" class="rounded-md border border-white/60 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">Profil LPPM</a>
        </div>
    </section>

    <section class="mt-8 grid gap-6 rounded-xl border border-slate-200 bg-white p-6 md:grid-cols-3">
        <div>
            @if ($chairPhoto)
                <img src="{{ $chairPhoto }}" alt="Ketua LPPM" class="w-full rounded-lg object-cover">
            @endif
            <p class="mt-3 font-semibold text-slate-900">{{ $profile['chair_name'] ?? 'Ketua LPPM' }}</p>
            <p class="text-xs text-slate-500">Ketua LPPM</p>
        </div>
        <div class="md:col-span-2">
            <h2 class="text-xl font-bold text-slate-900">Sambutan Ketua LPPM</h2>
            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $profile['chair_message'] ?? '' }}</p>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-xl font-bold text-slate-900">Hibah Dibuka</h2>
            <a href="{{ route('grants.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">Lihat Semua Hibah &rarr;</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($grants as $grant)
                <x-grant-card :grant="$grant" />
            @empty
                <p class="text-sm text-slate-500">Belum ada hibah berstatus dibuka.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-xl font-bold text-slate-900">Berita Terbaru</h2>
            <a href="{{ route('news.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">Semua Berita &rarr;</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold text-sky-700">{{ $item->category }} &middot; {{ $item->published_at?->format('d M Y') }}</p>
                    <h3 class="mt-2 font-semibold text-slate-900"><a href="{{ route('news.show', $item->slug) }}" class="hover:text-sky-700">{{ $item->title }}</a></h3>
                    <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $item->excerpt }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada berita.</p>
            @endforelse
        </div>
    </section>
@endsection
