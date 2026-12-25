@extends('layouts.admin')

@section('title', 'Manajemen Program Studi')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Manajemen Program Studi</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola daftar program studi dan fokus riset yang ditampilkan di portal.</p>
        </div>
        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Program Studi
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Program Studi</th>
                        <th scope="col" class="px-5 py-3.5">Fakultas</th>
                        <th scope="col" class="px-5 py-3.5">Jenjang</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($programs as $program)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="max-w-[280px] px-5 py-3.5">
                                <p class="break-words font-semibold text-primary">{{ $program->name }}</p>
                                <p class="mt-0.5 truncate text-xs text-on-surface-variant">{{ $program->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5">{{ $program->faculty }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-primary-container">{{ $program->degree_level }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($program->is_active)
                                    <span class="rounded-full bg-status-open px-2.5 py-0.5 font-label text-xs font-semibold text-on-status-open">Aktif</span>
                                @else
                                    <span class="rounded-full bg-status-closed px-2.5 py-0.5 font-label text-xs font-semibold text-on-status-closed">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($program->is_active)
                                        <a href="{{ route('study-programs.index') }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant transition hover:bg-primary-container hover:text-primary" title="Lihat di portal publik" aria-label="Lihat {{ $program->name }}">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit program studi" aria-label="Edit {{ $program->name }}">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <x-delete-form :action="route('admin.study-programs.destroy', $program)" :name="'program studi ' . $program->name" label="Hapus program studi" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">school</span>
                                <p class="mt-2 font-label text-sm font-semibold text-primary">Belum ada program studi</p>
                                <p class="mt-1 text-xs text-on-surface-variant">Tambahkan program studi baru untuk ditampilkan di portal publik.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-5 py-3.5">
            <x-pagination :paginator="$programs" info />
        </div>
    </div>
@endsection
