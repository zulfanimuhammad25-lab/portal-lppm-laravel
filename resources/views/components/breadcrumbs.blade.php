@props(['items' => []])
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-sm text-on-surface-variant">
    @foreach ($items as $item)
        @if (! $loop->first)
            <span class="text-outline" aria-hidden="true">/</span>
        @endif
        @if (! empty($item['url']) && ! $loop->last)
            <a href="{{ $item['url'] }}" class="hover:text-primary hover:underline">{{ $item['label'] }}</a>
        @else
            <span @if ($loop->last) aria-current="page" @endif class="{{ $loop->last ? 'font-semibold text-primary' : '' }} break-words">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
