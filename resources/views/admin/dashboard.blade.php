@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Dashboard</h1>
        <p class="text-sm text-on-surface-variant">Ringkasan konten dan jadwal hibah Portal LPPM.</p>
    </div>

    @php
        $cards = [
            ['label' => 'Hibah Dibuka', 'value' => $stats['open_grants'], 'icon' => 'fact_check', 'tone' => 'bg-status-open text-on-status-open', 'route' => route('admin.grants.index', ['status' => 'open'])],
            ['label' => 'Total Hibah', 'value' => $stats['total_grants'], 'icon' => 'request_quote', 'tone' => 'bg-primary-container text-on-primary-container', 'route' => route('admin.grants.index')],
            ['label' => 'Berita Terbit', 'value' => $stats['published_news'], 'icon' => 'newspaper', 'tone' => 'bg-secondary-container text-on-secondary-container', 'route' => route('admin.news.index')],
            ['label' => 'Pengumuman', 'value' => $stats['announcements'], 'icon' => 'campaign', 'tone' => 'bg-tertiary-container text-on-tertiary-container', 'route' => route('admin.announcements.index')],
            ['label' => 'Fasilitas', 'value' => $stats['facilities'], 'icon' => 'science', 'tone' => 'bg-primary-container text-on-primary-container', 'route' => route('admin.facilities.index')],
        ];
        if (auth()->user()?->isAdmin()) {
            $cards[] = ['label' => 'Pengguna', 'value' => $stats['users'], 'icon' => 'group', 'tone' => 'bg-secondary-container text-on-secondary-container', 'route' => route('admin.users.index')];
        }
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as $card)
            <a href="{{ $card['route'] }}" class="flex items-center justify-between gap-4 rounded-xl border border-outline-variant bg-surface p-5 transition-shadow hover:shadow-[0_8px_24px_-14px_rgba(15,41,74,0.3)]">
                <div class="min-w-0">
                    <p class="text-sm text-on-surface-variant">{{ $card['label'] }}</p>
                    <p class="mt-1 font-headline text-3xl font-bold tabular-nums text-primary">{{ $card['value'] }}</p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $card['tone'] }}">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $card['icon'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <section class="mt-6 rounded-xl border border-outline-variant bg-surface">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant px-5 py-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">schedule</span>
                <h2 class="font-headline text-lg font-semibold text-primary">Hibah Mendekati Batas Waktu</h2>
            </div>
            <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center gap-1 font-label text-sm font-semibold text-on-secondary-container hover:underline">
                Kelola Hibah
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3">Judul &amp; Skema</th>
                        <th scope="col" class="px-5 py-3">Kategori</th>
                        <th scope="col" class="px-5 py-3">Batas Akhir</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($deadlines as $grant)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-primary">{{ $grant->title }}</p>
                                <p class="mt-0.5 text-xs text-on-surface-variant">{{ $grant->scheme }} &bull; {{ $grant->funding_source }}</p>
                            </td>
                            <td class="px-5 py-3.5"><x-grant-category-badge :category="$grant->category" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-tertiary-container px-2.5 py-1 font-label text-xs font-semibold tabular-nums text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                                    {{ $grant->deadline_date->format('d M Y') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.grants.edit', $grant) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit hibah" aria-label="Edit {{ $grant->title }}">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-sm text-on-surface-variant">Tidak ada hibah dibuka saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
