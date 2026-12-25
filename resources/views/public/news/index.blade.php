@extends('layouts.public')

@section('title', 'Berita LPPM')

@section('content')
    <x-page-header
        title="Berita LPPM"
        subtitle="Kabar terbaru seputar penelitian, pengabdian masyarakat, seminar, dan capaian sivitas akademika."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Berita']]" />

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 sm:py-10">
        <form method="GET" action="{{ route('news.index') }}" class="mb-8 flex flex-col gap-2 rounded-xl border border-outline-variant bg-surface p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant" aria-hidden="true">search</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                       aria-label="Cari berita"
                       class="w-full rounded-lg border border-outline-variant bg-surface py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-secondary px-5 py-2 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90 sm:flex-none">Cari</button>
                @if (request()->filled('q'))
                    <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if (request()->filled('q'))
            <p class="mb-4 text-sm text-on-surface-variant">Hasil pencarian untuk <span class="font-semibold text-primary">&ldquo;{{ request('q') }}&rdquo;</span>: {{ $news->total() }} berita.</p>
        @endif

        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition-shadow duration-150 hover:shadow-[0_8px_24px_-12px_rgba(15,41,74,0.25)]">
                    <a href="{{ route('news.show', $item->slug) }}" class="block shrink-0 overflow-hidden">
                        <img src="{{ $item->thumbnailUrl() ?? asset('images/news-' . ($loop->index % 3 + 1) . '.png') }}" alt="{{ $item->title }}" class="aspect-video w-full object-cover transition-transform duration-200 hover:scale-[1.02]">
                    </a>
                    <div class="flex flex-1 flex-col gap-2 p-5">
                        <div class="flex flex-wrap items-center gap-2 font-label text-xs font-semibold">
                            <span class="rounded-full bg-secondary-container px-2.5 py-0.5 text-on-secondary-container">{{ $item->category }}</span>
                            <span class="tabular-nums text-on-surface-variant">{{ $item->published_at?->format('d M Y') }}</span>
                        </div>
                        <h2 class="break-words font-headline text-lg font-semibold leading-[26px] text-primary">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-secondary">{{ $item->title }}</a>
                        </h2>
                        <p class="line-clamp-3 text-sm leading-[22px] text-on-surface-secondary">{{ $item->excerpt }}</p>
                        <a href="{{ route('news.show', $item->slug) }}" class="mt-auto inline-flex items-center gap-1 pt-1 font-label text-sm font-semibold text-on-secondary-container hover:underline">
                            Baca Selengkapnya
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center gap-3 rounded-xl border border-outline-variant bg-surface p-8 text-center sm:col-span-2 lg:col-span-3">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">newspaper</span>
                    <p class="font-headline text-lg font-semibold text-primary">Belum ada berita</p>
                    <p class="text-sm text-on-surface-variant">Coba kata kunci lain atau kembali ke daftar berita.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            <x-pagination :paginator="$news" />
        </div>
    </div>
@endsection
