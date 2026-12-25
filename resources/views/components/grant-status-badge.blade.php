@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : $status;
    $class = match ($value) {
        'open' => 'bg-emerald-100 text-emerald-800',
        'upcoming' => 'bg-amber-100 text-amber-800',
        'closed' => 'bg-slate-200 text-slate-700',
        default => 'bg-slate-100 text-slate-600',
    };
    $label = match ($value) {
        'open' => 'Dibuka',
        'upcoming' => 'Segera',
        'closed' => 'Ditutup',
        default => ucfirst($value),
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold $class"]) }}>{{ $label }}</span>
