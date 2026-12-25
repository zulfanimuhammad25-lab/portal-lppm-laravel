@props(['grant'])
@php
    $budget = $grant->budget_max ? 'Rp ' . number_format((float) $grant->budget_max, 0, ',', '.') : '-';
@endphp
<section {{ $attributes->merge(['class' => 'rounded-xl border border-outline-variant bg-surface p-5 sm:p-6']) }}>
    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-4">
        <h2 class="font-headline text-lg font-semibold text-primary">Ringkasan Hibah</h2>
        <x-grant-status-badge :status="$grant->status" />
    </div>

    <dl class="divide-y divide-outline-variant text-sm">
        <div class="flex items-start justify-between gap-4 py-3">
            <dt class="text-on-surface-variant">Skema</dt>
            <dd class="text-right font-semibold text-primary">{{ $grant->scheme }}</dd>
        </div>
        <div class="flex items-start justify-between gap-4 py-3">
            <dt class="text-on-surface-variant">Sumber Pendanaan</dt>
            <dd class="text-right font-semibold text-primary">{{ $grant->funding_source }}</dd>
        </div>
        <div class="flex items-start justify-between gap-4 py-3">
            <dt class="text-on-surface-variant">Tahun Anggaran</dt>
            <dd class="text-right font-semibold tabular-nums text-primary">{{ $grant->fiscal_year }}</dd>
        </div>
    </dl>

    <div class="my-3 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-outline-variant/70 bg-primary-container/60 px-3 py-2.5">
        <span class="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-on-surface-variant">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
            Plafon Maksimal
        </span>
        <span class="whitespace-nowrap font-headline text-base font-semibold tabular-nums text-primary">{{ $budget }}</span>
    </div>

    <dl class="divide-y divide-outline-variant text-sm">
        <div class="flex items-center justify-between gap-4 py-3">
            <dt class="text-on-surface-variant">Tanggal Buka</dt>
            <dd class="text-right font-semibold tabular-nums text-primary">{{ $grant->open_date?->format('j F Y') }}</dd>
        </div>
        <div class="flex items-center justify-between gap-4 py-3">
            <dt class="text-on-surface-variant">Batas Akhir</dt>
            <dd>
                <span class="inline-flex items-center gap-1.5 rounded-md bg-tertiary-container px-2.5 py-1.5 font-label text-xs font-semibold tabular-nums text-on-tertiary-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                    {{ $grant->deadline_date?->format('j F Y') }}
                </span>
            </dd>
        </div>
    </dl>

    <div class="mt-4 flex flex-col gap-2.5">
        @if ($grant->guideline_url)
            <a href="{{ $grant->guideline_url }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
                Unduh Panduan / Daftar
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
            </a>
        @endif
        <a href="{{ route('grants.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-outline-variant bg-surface px-4 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            Kembali ke Daftar Hibah
        </a>
    </div>
</section>
