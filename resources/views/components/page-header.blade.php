@props(['title', 'subtitle' => null, 'breadcrumbs' => []])
<section class="border-b border-outline-variant bg-surface">
    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 sm:py-8">
        @if (count($breadcrumbs))
            <x-breadcrumbs :items="$breadcrumbs" />
        @endif
        <h1 class="mt-3 break-words font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[28px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-sm leading-[22px] text-on-surface-variant sm:text-base">{{ $subtitle }}</p>
        @endif
    </div>
</section>
