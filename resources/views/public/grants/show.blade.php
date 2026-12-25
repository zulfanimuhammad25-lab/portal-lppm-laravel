@extends('layouts.public')

@section('title', $grant->title)

@section('content')
    @php
        $bannerUrl = $grant->bannerUrl() ?: asset('images/grant-banner.png');

        // Split free-text description into readable sections (Deskripsi / Persyaratan / Jadwal).
        $lines = preg_split('/\R/', trim((string) $grant->description));
        $sections = [];
        $current = 'Deskripsi Skema';
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '' && preg_match('/^(deskripsi( skema)?|persyaratan( pengusul)?|jadwal|linimasa( tahapan)?)\s*:?\s*$/i', $trimmed)) {
                $normalized = strtolower($trimmed);
                $current = str_starts_with($normalized, 'persyaratan')
                    ? 'Persyaratan Pengusul'
                    : (str_starts_with($normalized, 'jadwal') || str_starts_with($normalized, 'linimasa') ? 'Linimasa & Jadwal' : 'Deskripsi Skema');
                continue;
            }
            if ($trimmed !== '') {
                $sections[$current][] = $trimmed;
            }
        }
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 pb-12 pt-6 sm:px-6">
        <x-breadcrumbs :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Info Hibah', 'url' => route('grants.index')],
            ['label' => 'Detail Hibah'],
        ]" />

        <div class="mt-5 grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex min-w-0 flex-col gap-5 lg:col-span-8">
                <img src="{{ $bannerUrl }}" alt="Banner {{ $grant->title }}" class="aspect-[16/9] w-full rounded-xl border border-outline-variant bg-surface object-cover">

                <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-grant-category-badge :category="$grant->category" />
                        <x-grant-status-badge :status="$grant->status" />
                    </div>
                    <h1 class="break-words font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[32px] sm:leading-[42px]">
                        {{ $grant->title }}
                    </h1>
                </div>

                {{-- Ringkasan versi mobile --}}
                <x-grant-summary :grant="$grant" class="lg:hidden" />

                {{-- Deskripsi & persyaratan --}}
                @forelse ($sections as $heading => $paragraphs)
                    <section class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
                        <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">{{ $heading }}</h2>
                        @if (str_contains($heading, 'Persyaratan'))
                            <ul class="mt-4 flex flex-col gap-3">
                                @foreach ($paragraphs as $item)
                                    <li class="flex items-start gap-2.5">
                                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-secondary" aria-hidden="true">check_circle</span>
                                        <span class="text-sm leading-relaxed text-on-surface-secondary sm:text-[15px]">{{ preg_replace('/^(\d+[\.\)]|[-•])\s*/', '', $item) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @elseif (str_contains($heading, 'Linimasa') || str_contains($heading, 'Jadwal'))
                            <ol class="mt-4 divide-y divide-outline-variant">
                                @foreach ($paragraphs as $item)
                                    <li class="flex flex-col gap-0.5 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                                        <span class="text-sm font-semibold text-on-surface">{{ preg_replace('/^(\d+[\.\)]|[-•])\s*/', '', $item) }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-on-surface-secondary sm:text-base">{{ implode("\n", $paragraphs) }}</p>
                        @endif
                    </section>
                @empty
                    <section class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
                        <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">Deskripsi Skema</h2>
                        <p class="mt-3 text-sm leading-relaxed text-on-surface-secondary">{{ $grant->summary }}</p>
                    </section>
                @endforelse

                <section class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
                    <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">Periode Pendaftaran</h2>
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="flex items-center gap-3 rounded-lg bg-surface-secondary p-4">
                            <span class="material-symbols-outlined text-[22px] text-secondary" aria-hidden="true">event_available</span>
                            <div>
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Tanggal Buka</p>
                                <p class="mt-0.5 font-semibold tabular-nums text-primary">{{ $grant->open_date?->format('j F Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-lg bg-tertiary-container/60 p-4">
                            <span class="material-symbols-outlined text-[22px] text-on-tertiary-container" aria-hidden="true">event_busy</span>
                            <div>
                                <p class="font-label text-xs font-semibold text-on-tertiary-container">Batas Akhir</p>
                                <p class="mt-0.5 font-semibold tabular-nums text-on-tertiary-container">{{ $grant->deadline_date?->format('j F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Ringkasan versi desktop --}}
            <aside class="hidden lg:col-span-4 lg:block">
                <div class="sticky top-24">
                    <x-grant-summary :grant="$grant" />
                </div>
            </aside>
        </div>
    </div>
@endsection
