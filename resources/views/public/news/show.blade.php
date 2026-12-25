@extends('layouts.public')

@section('title', $news->title)

@section('content')
    @php
        $thumbnailUrl = $news->thumbnailUrl() ?: asset('images/news-1.png');
        $related = \App\Models\News::where('status', \App\Enums\ContentStatus::Published)
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 pb-12 pt-6 sm:px-6">
        <x-breadcrumbs :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('news.index')],
            ['label' => $news->title],
        ]" />

        <div class="mt-5 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            <article class="min-w-0 rounded-xl border border-outline-variant bg-surface p-5 sm:p-8 lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2 font-label text-xs font-semibold">
                    <span class="rounded-full bg-secondary-container px-3 py-1 text-on-secondary-container">{{ $news->category }}</span>
                    <span class="tabular-nums text-on-surface-variant">{{ $news->published_at?->format('j F Y') }}</span>
                </div>
                <h1 class="mt-3 break-words font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[32px] sm:leading-[42px]">{{ $news->title }}</h1>
                <p class="mt-3 text-base font-medium leading-relaxed text-on-surface-secondary">{{ $news->excerpt }}</p>
                <img src="{{ $thumbnailUrl }}" alt="{{ $news->title }}" class="mt-6 aspect-video w-full rounded-xl border border-outline-variant object-cover">
                <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-on-surface-secondary sm:text-[15px]">{{ $news->content }}</div>

                <div class="mt-8 border-t border-outline-variant pt-5">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Berita
                    </a>
                </div>
            </article>

            <aside class="flex min-w-0 flex-col gap-4 lg:col-span-4">
                <h2 class="font-headline text-xl font-semibold text-primary">Berita Lainnya</h2>
                <div class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface">
                    @forelse ($related as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="group flex flex-col gap-1 p-4 transition hover:bg-surface-secondary">
                            <span class="font-label text-xs font-semibold tabular-nums text-on-surface-variant">{{ $item->published_at?->format('d M Y') }} &bull; {{ $item->category }}</span>
                            <span class="break-words font-title text-sm font-semibold leading-6 text-primary group-hover:text-secondary">{{ $item->title }}</span>
                        </a>
                    @empty
                        <p class="p-4 text-sm text-on-surface-variant">Belum ada berita lain.</p>
                    @endforelse
                </div>
                <a href="{{ route('grants.index') }}" class="flex items-center justify-between gap-3 rounded-xl bg-primary p-5 text-on-primary transition hover:opacity-95">
                    <div class="min-w-0">
                        <p class="font-headline text-base font-semibold">Cari pendanaan riset?</p>
                        <p class="mt-1 text-sm text-primary-container">Lihat skema hibah yang sedang dibuka.</p>
                    </div>
                    <span class="material-symbols-outlined shrink-0" aria-hidden="true">arrow_forward</span>
                </a>
            </aside>
        </div>
    </div>
@endsection
