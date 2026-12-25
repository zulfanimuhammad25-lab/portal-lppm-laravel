@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Manajemen Berita</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola berita, artikel kegiatan, dan liputan penelitian &amp; pengabdian LPPM.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Berita
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col gap-2 border-b border-outline-variant p-4 sm:flex-row">
            <div class="relative flex-1">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant" aria-hidden="true">search</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..." aria-label="Cari berita"
                       class="w-full rounded-lg border border-outline-variant bg-surface py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-primary px-5 py-2 font-label text-sm font-semibold text-on-primary transition hover:opacity-90 sm:flex-none">Cari</button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Judul</th>
                        <th scope="col" class="px-5 py-3.5">Kategori</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5">Tanggal Terbit</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($news as $item)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="max-w-[360px] px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->thumbnailUrl() ?? asset('images/news-' . ($loop->index % 3 + 1) . '.png') }}" alt="" class="hidden h-12 w-16 shrink-0 rounded-lg border border-outline-variant object-cover sm:block">
                                    <div class="min-w-0">
                                        <p class="break-words font-semibold text-primary">{{ $item->title }}</p>
                                        <p class="mt-0.5 truncate text-xs text-on-surface-variant">{{ $item->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5"><span class="rounded-full bg-secondary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-secondary-container">{{ $item->category }}</span></td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 font-label text-xs font-semibold {{ $item->status->value === 'published' ? 'bg-status-open text-on-status-open' : 'bg-status-closed text-on-status-closed' }}">
                                    {{ $item->status->value === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-on-surface-secondary">{{ $item->published_at?->format('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($item->status->value === 'published')
                                        <a href="{{ route('news.show', $item->slug) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant transition hover:bg-primary-container hover:text-primary" title="Lihat di portal publik" aria-label="Lihat {{ $item->title }}">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.news.edit', $item) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit berita" aria-label="Edit {{ $item->title }}">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <x-delete-form :action="route('admin.news.destroy', $item)" :name="'berita ' . $item->title" label="Hapus berita" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">newspaper</span>
                                <p class="mt-2 font-label text-sm font-semibold text-primary">Belum ada berita</p>
                                <p class="mt-1 text-xs text-on-surface-variant">Tambahkan berita baru untuk ditampilkan di portal publik.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-5 py-3.5">
            <x-pagination :paginator="$news" info />
        </div>
    </div>
@endsection
