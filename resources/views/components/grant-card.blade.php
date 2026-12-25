@props(['grant'])
@php
    $categoryLabel = $grant->category instanceof \BackedEnum ? $grant->category->label() : ucfirst($grant->category);
@endphp
<article class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-center gap-2">
        <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">{{ $categoryLabel }}</span>
        <x-grant-status-badge :status="$grant->status" />
        <span class="text-xs text-slate-500">TA {{ $grant->fiscal_year }}</span>
    </div>
    <h3 class="text-base font-semibold leading-snug text-slate-900">
        <a href="{{ route('grants.show', $grant->slug) }}" class="hover:text-sky-700">{{ $grant->title }}</a>
    </h3>
    <p class="line-clamp-3 text-sm text-slate-600">{{ $grant->summary }}</p>
    <dl class="grid grid-cols-2 gap-2 text-xs text-slate-500">
        <div><dt class="font-medium text-slate-700">Skema</dt><dd>{{ $grant->scheme }}</dd></div>
        <div><dt class="font-medium text-slate-700">Sumber Dana</dt><dd>{{ $grant->funding_source }}</dd></div>
        <div><dt class="font-medium text-slate-700">Plafon Maks.</dt><dd>{{ $grant->budget_max ? 'Rp ' . number_format((float) $grant->budget_max, 0, ',', '.') : '-' }}</dd></div>
        <div><dt class="font-medium text-slate-700">Batas Akhir</dt><dd>{{ $grant->deadline_date?->format('d M Y') }}</dd></div>
    </dl>
    <a href="{{ route('grants.show', $grant->slug) }}" class="mt-auto inline-flex items-center text-sm font-semibold text-sky-700 hover:text-sky-900">Lihat Detail &rarr;</a>
</article>
