@props(['category'])
@php
    $value = $category instanceof \BackedEnum ? $category->value : $category;
    $class = $value === 'pengabdian'
        ? 'bg-tertiary-container text-on-tertiary-container'
        : 'bg-secondary-container text-on-secondary-container';
    $label = $category instanceof \App\Enums\GrantCategory ? $category->label() : ucfirst((string) $value);
@endphp
<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center rounded-full px-3 py-1 font-label text-xs font-semibold $class"]) }}>
    {{ $label }}
</span>
