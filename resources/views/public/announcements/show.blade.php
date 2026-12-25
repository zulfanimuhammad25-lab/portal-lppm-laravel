@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <div class="mx-auto max-w-[900px] px-4 pb-12 pt-6 sm:px-6">
        <x-breadcrumbs :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => $announcement->title],
        ]" />

        <article class="mt-5 rounded-xl border bg-surface p-5 sm:p-8 {{ $announcement->is_pinned ? 'border-tertiary/50 border-l-4 border-l-tertiary' : 'border-outline-variant' }}">
            <div class="flex flex-wrap items-center gap-2 font-label text-xs font-semibold">
                @if ($announcement->is_pinned)
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-container px-2.5 py-0.5 text-on-tertiary-container">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">push_pin</span>
                        Penting
                    </span>
                @endif
                <span class="tabular-nums text-on-surface-variant">{{ $announcement->published_at?->format('j F Y') }}</span>
            </div>

            <h1 class="mt-3 break-words font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[32px] sm:leading-[42px]">{{ $announcement->title }}</h1>
            <div class="mt-5 whitespace-pre-line text-sm leading-relaxed text-on-surface-secondary sm:text-[15px]">{{ $announcement->content }}</div>

            @if ($announcement->attachment_url)
                <div class="mt-6 rounded-xl border border-outline-variant bg-surface-secondary p-4">
                    <p class="font-label text-xs font-semibold text-on-surface-variant">Lampiran Pengumuman</p>
                    <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-2 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        Buka Lampiran
                    </a>
                </div>
            @endif

            <div class="mt-8 border-t border-outline-variant pt-5">
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Pengumuman
                </a>
            </div>
        </article>
    </div>
@endsection
