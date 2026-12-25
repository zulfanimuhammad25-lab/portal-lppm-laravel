@props(['paginator', 'info' => false])
@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        if ($last <= 7) {
            $pages = range(1, $last);
        } else {
            $pages = [1];
            if ($current > 3) {
                $pages[] = null;
            }
            foreach (range(max(2, $current - 1), min($last - 1, $current + 1)) as $p) {
                $pages[] = $p;
            }
            if ($current < $last - 2) {
                $pages[] = null;
            }
            $pages[] = $last;
        }
    @endphp
    <nav aria-label="Navigasi halaman" {{ $attributes->merge(['class' => 'flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between']) }}>
        @if ($info)
            <p class="text-sm tabular-nums text-on-surface-variant">
                Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
            </p>
        @endif
        <div class="flex flex-wrap items-center gap-1.5 {{ $info ? 'sm:justify-end' : 'justify-center' }}">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex cursor-not-allowed items-center rounded-lg border border-outline-variant bg-surface px-3 py-1.5 font-label text-xs font-semibold text-on-surface-variant/50 sm:text-sm">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-lg border border-outline-variant bg-surface px-3 py-1.5 font-label text-xs font-semibold text-primary transition hover:bg-surface-secondary sm:text-sm">Sebelumnya</a>
            @endif

            @foreach ($pages as $page)
                @if ($page === null)
                    <span class="px-1 text-sm text-on-surface-variant" aria-hidden="true">&hellip;</span>
                @elseif ($page === $current)
                    <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-primary px-2 font-label text-xs font-semibold tabular-nums text-on-primary sm:text-sm">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-outline-variant bg-surface px-2 font-label text-xs font-semibold tabular-nums text-primary transition hover:bg-surface-secondary sm:text-sm">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-lg border border-outline-variant bg-surface px-3 py-1.5 font-label text-xs font-semibold text-primary transition hover:bg-surface-secondary sm:text-sm">Berikutnya</a>
            @else
                <span aria-disabled="true" class="inline-flex cursor-not-allowed items-center rounded-lg border border-outline-variant bg-surface px-3 py-1.5 font-label text-xs font-semibold text-on-surface-variant/50 sm:text-sm">Berikutnya</span>
            @endif
        </div>
    </nav>
@elseif ($info)
    <p class="text-sm tabular-nums text-on-surface-variant">
        Menampilkan {{ $paginator->total() }} data
    </p>
@endif
