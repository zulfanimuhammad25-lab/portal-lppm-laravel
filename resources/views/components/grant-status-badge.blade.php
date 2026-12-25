@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : $status;
    $class = match ($value) {
        'open' => 'bg-status-open text-on-status-open',
        'upcoming' => 'bg-status-upcoming text-on-status-upcoming',
        'closed' => 'bg-status-closed text-on-status-closed',
        default => 'bg-surface-secondary text-on-surface-variant',
    };
    $label = match ($value) {
        'open' => 'Dibuka',
        'upcoming' => 'Segera',
        'closed' => 'Ditutup',
        'draft' => 'Draft',
        default => ucfirst((string) $value),
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 font-label text-xs font-semibold $class"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $label }}
</span>
