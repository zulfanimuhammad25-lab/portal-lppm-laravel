@props(['grant'])
@php
    $categoryValue = $grant->category instanceof \BackedEnum ? $grant->category->value : $grant->category;
    $statusValue = $grant->status instanceof \BackedEnum ? $grant->status->value : $grant->status;
    $topBorder = $categoryValue === 'pengabdian' ? 'border-t-tertiary' : 'border-t-secondary';
    $deadlineBadge = match ($statusValue) {
        'open' => 'bg-tertiary-container text-on-tertiary-container',
        'upcoming' => 'bg-primary-container text-on-primary-container',
        default => 'bg-status-closed text-on-status-closed',
    };
    $deadlinePrefix = $statusValue === 'closed' ? 'Ditutup:' : 'Batas:';
    $buttonClass = $statusValue === 'closed'
        ? 'border border-outline-variant bg-surface text-primary hover:bg-surface-secondary'
        : 'bg-primary text-on-primary hover:opacity-90';
@endphp
<article {{ $attributes->merge(['class' => "flex h-full min-w-0 flex-col justify-between gap-4 rounded-xl border border-t-4 border-outline-variant bg-surface p-5 transition-shadow duration-150 hover:shadow-[0_8px_24px_-12px_rgba(15,41,74,0.25)] sm:p-6 $topBorder"]) }}>
    <div class="flex flex-col gap-3">
        <header class="flex flex-wrap items-center justify-between gap-2">
            <x-grant-category-badge :category="$grant->category" />
            <x-grant-status-badge :status="$grant->status" />
        </header>

        <div class="flex flex-col gap-1">
            <h3 class="break-words font-headline text-[18px] font-semibold leading-[26px] text-primary">
                <a href="{{ route('grants.show', $grant->slug) }}" class="hover:text-secondary">{{ $grant->title }}</a>
            </h3>
            <p class="break-words text-sm text-on-surface-variant">
                Skema {{ $grant->scheme }} <span aria-hidden="true">&bull;</span> {{ $grant->funding_source }}
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-outline-variant/70 bg-primary-container/60 px-3 py-2.5">
            <span class="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
                Plafon Maksimal
            </span>
            <span class="whitespace-nowrap font-headline text-base font-semibold tabular-nums text-primary sm:text-[17px]">
                {{ $grant->budget_max ? 'Rp ' . number_format((float) $grant->budget_max, 0, ',', '.') : '-' }}
            </span>
        </div>

        <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $grant->summary }}</p>
    </div>

    <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant pt-4">
        <span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 font-label text-xs font-semibold tabular-nums {{ $deadlineBadge }}">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
            {{ $deadlinePrefix }} {{ $grant->deadline_date?->format('d M Y') }}
        </span>
        <a href="{{ route('grants.show', $grant->slug) }}" class="inline-flex shrink-0 items-center justify-center rounded-lg px-4 py-2 font-label text-sm font-semibold transition-colors duration-150 {{ $buttonClass }}">
            Lihat Detail
        </a>
    </footer>
</article>
