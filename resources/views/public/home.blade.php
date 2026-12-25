@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @php
        $chairPhotoUrl = $chairPhoto ?: asset('images/chair.png');
        $missionLines = collect(preg_split('/\R/', (string) ($profile['mission'] ?? '')))
            ->map(fn ($line) => trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($line))))
            ->filter()
            ->values();
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-primary py-10 text-on-primary sm:py-14 lg:py-20">
        <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-10" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="academic-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                    <path d="M 48 0 L 0 0 0 48" fill="none" stroke="#FFFFFF" stroke-width="1"></path>
                    <circle cx="48" cy="48" r="2" fill="#0D9488"></circle>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#academic-grid)"></rect>
        </svg>

        <div class="relative mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex min-w-0 flex-col gap-5 lg:col-span-7">
                <h1 class="break-words text-balance font-display text-[28px] font-bold leading-9 tracking-tight text-on-primary sm:text-[40px] sm:leading-[48px]">
                    {{ $profile['hero_title'] ?? 'Mendorong Riset Unggul dan Pengabdian Berdampak' }}
                </h1>
                <p class="max-w-2xl text-pretty text-base leading-6 text-primary-container">
                    {{ $profile['hero_subtitle'] ?? 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) memfasilitasi pendanaan hibah, hilirisasi inovasi, serta kolaborasi pemberdayaan masyarakat bagi sivitas akademika.' }}
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('grants.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-secondary px-5 py-3 font-label text-sm font-semibold text-on-secondary transition hover:opacity-95">
                        Lihat Info Hibah
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('profile') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-on-primary/50 px-5 py-3 font-label text-sm font-semibold text-on-primary transition hover:bg-on-primary/10">
                        Profil &amp; Visi Misi
                    </a>
                </div>
            </div>

            <div class="grid min-w-0 grid-cols-1 gap-4 lg:col-span-5">
                <div class="flex items-center justify-between gap-4 rounded-xl bg-surface p-5 text-on-surface sm:p-6">
                    <div>
                        <p class="text-sm text-on-surface-variant">Hibah Aktif</p>
                        <p class="font-headline text-2xl font-bold tabular-nums text-primary sm:text-[28px]">{{ $stats['open_grants'] }} Skema</p>
                    </div>
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-status-open text-on-status-open">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">fact_check</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1 rounded-xl bg-surface p-4 text-on-surface sm:p-6">
                        <p class="text-xs text-on-surface-variant sm:text-sm">Judul Penelitian</p>
                        <p class="font-headline text-2xl font-bold tabular-nums text-primary sm:text-[28px]">{{ $stats['penelitian'] }}</p>
                    </div>
                    <div class="flex flex-col gap-1 rounded-xl bg-surface p-4 text-on-surface sm:p-6">
                        <p class="text-xs text-on-surface-variant sm:text-sm">Program Pengabdian</p>
                        <p class="font-headline text-2xl font-bold tabular-nums text-primary sm:text-[28px]">{{ $stats['pengabdian'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sorotan Hibah --}}
    <section id="info-hibah" class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 sm:py-16">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div class="flex min-w-0 flex-col gap-1">
                <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Info Hibah Penelitian &amp; Pengabdian Terbaru</h2>
                <p class="text-sm text-on-surface-variant sm:text-base">Daftar skema pendanaan riset dan pengabdian masyarakat yang sedang dibuka maupun segera hadir.</p>
            </div>
            <a href="{{ route('grants.index') }}" class="inline-flex shrink-0 items-center gap-1 font-label text-sm font-semibold text-on-secondary-container hover:underline">
                Lihat Semua Hibah
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($grants as $grant)
                <x-grant-card :grant="$grant" />
            @empty
                <div class="rounded-xl border border-outline-variant bg-surface p-8 text-center text-sm text-on-surface-variant sm:col-span-2 lg:col-span-3">
                    Belum ada hibah berstatus dibuka saat ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Sambutan Ketua LPPM --}}
    <section id="sambutan" class="border-y border-outline-variant bg-surface py-10 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img src="{{ $chairPhotoUrl }}" alt="Potret Ketua LPPM {{ $profile['chair_name'] ?? '' }}" class="h-72 w-full rounded-xl border border-outline-variant object-cover object-top sm:h-96 lg:h-[384px]">
            </div>
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-8">
                <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Sambutan Ketua LPPM</h2>
                <blockquote class="max-w-3xl text-pretty text-base leading-relaxed text-on-surface-secondary sm:text-lg">
                    &ldquo;{{ $profile['chair_message'] ?? '' }}&rdquo;
                </blockquote>
                <div class="flex flex-col gap-1 pt-1">
                    <span class="font-headline text-lg font-semibold text-primary">{{ $profile['chair_name'] ?? 'Ketua LPPM' }}</span>
                    <span class="text-sm text-on-surface-variant">Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section id="visi-misi" class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 sm:py-16">
        <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
            <div class="flex flex-col justify-center gap-4 rounded-xl border border-l-4 border-outline-variant border-l-secondary bg-surface p-6 sm:p-8 lg:col-span-5">
                <span class="font-label text-xs font-semibold uppercase tracking-wide text-on-secondary-container">Visi LPPM</span>
                <h2 class="text-balance font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">
                    {{ $profile['vision'] ?? '-' }}
                </h2>
            </div>

            <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface p-6 sm:p-8 lg:col-span-7">
                <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">Misi Strategis</h2>
                <ol class="flex flex-col gap-4">
                    @forelse ($missionLines as $line)
                        <li class="flex items-start gap-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary font-label text-xs font-semibold tabular-nums text-on-primary">{{ $loop->iteration }}</span>
                            <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $line }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-on-surface-variant">-</li>
                    @endforelse
                </ol>
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="border-y border-outline-variant bg-surface py-10 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-start gap-8 px-4 sm:px-6 lg:grid-cols-12">
            <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Berita Terbaru</h2>
                    <a href="{{ route('news.index') }}" class="shrink-0 font-label text-sm font-semibold text-on-secondary-container hover:underline">Arsip Berita</a>
                </div>
                <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($news as $item)
                        <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-secondary">
                            <img src="{{ $item->thumbnailUrl() ?? asset('images/news-' . ($loop->index % 3 + 1) . '.png') }}" alt="{{ $item->title }}" class="aspect-video w-full shrink-0 object-cover">
                            <div class="flex flex-1 flex-col gap-1.5 p-4">
                                <span class="font-label text-xs font-semibold tabular-nums text-on-surface-variant">{{ $item->published_at?->format('d M Y') }} &bull; {{ $item->category }}</span>
                                <h3 class="font-title text-base font-semibold leading-6 text-primary">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hover:text-secondary">{{ $item->title }}</a>
                                </h3>
                                <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $item->excerpt }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="text-sm text-on-surface-variant sm:col-span-2 lg:col-span-3">Belum ada berita terbit.</p>
                    @endforelse
                </div>
            </div>

            <div id="pengumuman" class="flex min-w-0 flex-col gap-6 lg:col-span-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="shrink-0 font-label text-sm font-semibold text-on-secondary-container hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface-secondary">
                    @forelse ($announcements as $item)
                        <article class="flex flex-col gap-1.5 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                @if ($item->is_pinned)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-tertiary-container">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">push_pin</span>
                                        Penting
                                    </span>
                                @else
                                    <span class="font-label text-xs font-semibold text-on-surface-variant">Pengumuman</span>
                                @endif
                                <span class="font-label text-xs font-semibold tabular-nums text-on-surface-variant">{{ $item->published_at?->format('d M Y') }}</span>
                            </div>
                            <a href="{{ route('announcements.show', $item->slug) }}" class="break-words font-title text-base font-semibold leading-6 text-primary hover:underline">{{ $item->title }}</a>
                        </article>
                    @empty
                        <p class="p-4 text-sm text-on-surface-variant">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi & Fasilitas --}}
    <section class="mx-auto flex max-w-[1200px] flex-col gap-10 px-4 py-10 sm:gap-16 sm:px-6 sm:py-16">
        <div id="program-studi" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex min-w-0 flex-col gap-1">
                    <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Program Studi Mitra Riset</h2>
                    <p class="text-sm text-on-surface-variant sm:text-base">Klaster keilmuan lintas fakultas yang aktif mengembangkan riset unggulan dan pengabdian.</p>
                </div>
                <a href="{{ route('study-programs.index') }}" class="shrink-0 font-label text-sm font-semibold text-on-secondary-container hover:underline">Semua Prodi</a>
            </div>
            <div class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($programs as $program)
                    <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-outline-variant bg-surface p-5">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-primary-container">{{ $program->degree_level }}</span>
                                <span class="truncate text-right font-label text-xs font-semibold text-on-surface-variant">{{ $program->faculty }}</span>
                            </div>
                            <h3 class="break-words font-title text-base font-semibold text-primary">{{ $program->name }}</h3>
                        </div>
                        <p class="border-t border-outline-variant/60 pt-3 text-sm leading-[22px] text-on-surface-secondary">
                            Fokus: {{ $program->research_focus ?: '-' }}
                        </p>
                    </article>
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada data program studi.</p>
                @endforelse
            </div>
        </div>

        <div id="fasilitas" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex min-w-0 flex-col gap-1">
                    <h2 class="font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">Fasilitas &amp; Pusat Studi LPPM</h2>
                    <p class="text-sm text-on-surface-variant sm:text-base">Infrastruktur riset terpadu yang dapat diakses oleh peneliti internal dan mitra kolaborasi.</p>
                </div>
                <a href="{{ route('facilities.index') }}" class="shrink-0 font-label text-sm font-semibold text-on-secondary-container hover:underline">Semua Fasilitas</a>
            </div>
            <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($facilities as $facility)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface">
                        <img src="{{ $facility->imageUrl() ?? asset('images/facility-' . ($loop->index % 3 + 1) . '.png') }}" alt="{{ $facility->name }}" class="aspect-video w-full shrink-0 object-cover">
                        <div class="flex flex-1 flex-col gap-2 p-5 sm:p-6">
                            <div class="flex flex-col gap-1">
                                <span class="font-label text-xs font-semibold text-on-secondary-container">{{ $facility->category }}</span>
                                <h3 class="font-headline text-lg font-semibold text-primary">
                                    <a href="{{ route('facilities.show', $facility->slug) }}" class="hover:text-secondary">{{ $facility->name }}</a>
                                </h3>
                                @if ($facility->location)
                                    <span class="font-label text-xs font-semibold text-secondary">{{ $facility->location }}</span>
                                @endif
                            </div>
                            <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $facility->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada data fasilitas.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
