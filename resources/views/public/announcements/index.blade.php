@extends('layouts.public')

@section('title', 'Pengumuman LPPM')

@section('content')
    <x-page-header
        title="Pengumuman Resmi LPPM"
        subtitle="Informasi penting, jadwal, dan pemberitahuan resmi terkait layanan penelitian dan pengabdian masyarakat."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pengumuman']]" />

    <div class="mx-auto max-w-[900px] px-4 py-8 sm:px-6 sm:py-10">
        <div class="flex flex-col gap-4">
            @forelse ($announcements as $item)
                <article class="rounded-xl border bg-surface p-5 sm:p-6 {{ $item->is_pinned ? 'border-tertiary/50 border-l-4 border-l-tertiary' : 'border-outline-variant' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($item->is_pinned)
                                <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">push_pin</span>
                                    Penting
                                </span>
                            @endif
                            <span class="font-label text-xs font-semibold tabular-nums text-on-surface-variant">{{ $item->published_at?->format('j F Y') }}</span>
                        </div>
                        @if ($item->attachment_url)
                            <span class="inline-flex items-center gap-1 font-label text-xs font-semibold text-on-secondary-container">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">attachment</span>
                                Lampiran
                            </span>
                        @endif
                    </div>
                    <h2 class="mt-2 break-words font-headline text-lg font-semibold leading-[26px] text-primary sm:text-xl">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-secondary">{{ $item->title }}</a>
                    </h2>
                    <p class="mt-2 line-clamp-3 whitespace-pre-line text-sm leading-[22px] text-on-surface-secondary">{{ $item->content }}</p>
                    <a href="{{ route('announcements.show', $item->slug) }}" class="mt-3 inline-flex items-center gap-1 font-label text-sm font-semibold text-on-secondary-container hover:underline">
                        Baca Pengumuman
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </article>
            @empty
                <div class="rounded-xl border border-outline-variant bg-surface p-8 text-center">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">campaign</span>
                    <p class="mt-2 font-headline text-lg font-semibold text-primary">Belum ada pengumuman</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Pengumuman resmi akan tampil di halaman ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            <x-pagination :paginator="$announcements" />
        </div>
    </div>
@endsection
