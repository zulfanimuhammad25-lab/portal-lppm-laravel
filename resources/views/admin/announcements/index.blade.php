@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Manajemen Pengumuman</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola pengumuman penting, jadwal terbit, dan status publikasi.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Pengumuman
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[740px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Judul</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5">Ditandai</th>
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Tanggal Terbit</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($announcements as $item)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="max-w-[320px] px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <p class="break-words font-semibold text-primary">{{ $item->title }}</p>
                                    @if ($item->is_pinned)
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-tertiary-container px-2 py-0.5 font-label text-[10px] font-semibold tabular-nums text-on-tertiary-container">
                                            <span class="material-symbols-outlined text-[11px]" aria-hidden="true">push_pin</span>
                                            Dipin
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-xs text-on-surface-variant">{{ $item->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 font-label text-xs font-semibold {{ $item->status->value === 'published' ? 'bg-status-open text-on-status-open' : 'bg-status-closed text-on-status-closed' }}">
                                    {{ $item->status->value === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($item->is_pinned)
                                    <span class="rounded-full bg-tertiary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-tertiary-container">Ya</span>
                                @else
                                    <span class="text-on-surface-variant/50">Tidak</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-on-surface-secondary">{{ $item->published_at?->format('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($item->status->value === 'published')
                                        <a href="{{ route('news.show', $item->slug) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant transition hover:bg-primary-container hover:text-primary" title="Lihat di portal publik" aria-label="Lihat {{ $item->title }}">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit pengumuman" aria-label="Edit {{ $item->title }}">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <x-delete-form :action="route('admin.announcements.destroy', $item)" :name="'pengumuman ' . $item->title" label="Hapus pengumuman" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">newspaper</span>
                                <p class="mt-2 font-label text-sm font-semibold text-primary">Belum ada pengumuman</p>
                                <p class="mt-1 text-xs text-on-surface-variant">Tambahkan pengumuman baru untuk ditampilkan di portal publik.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-5 py-3.5">
            <x-pagination :paginator="$announcements" info />
        </div>
    </div>
@endsection
