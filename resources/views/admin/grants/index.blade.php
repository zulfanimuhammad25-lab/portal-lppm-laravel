@extends('layouts.admin')

@section('title', 'Manajemen Info Hibah')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Manajemen Info Hibah</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola daftar skema hibah penelitian dan pengabdian, jadwal pengumpulan, serta status pendaftaran.</p>
        </div>
        <a href="{{ route('admin.grants.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Hibah
        </a>
    </div>

    <div class="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div class="rounded-xl border border-outline-variant bg-surface p-4">
            <p class="font-label text-xs font-semibold text-on-surface-variant">Total Hibah</p>
            <p class="mt-1 font-headline text-2xl font-bold tabular-nums text-primary">{{ $summary['total'] }}</p>
        </div>
        <div class="rounded-xl border border-outline-variant bg-surface p-4">
            <p class="font-label text-xs font-semibold text-on-status-open">Sedang Dibuka</p>
            <p class="mt-1 font-headline text-2xl font-bold tabular-nums text-on-status-open">{{ $summary['open'] }}</p>
        </div>
        <div class="rounded-xl border border-outline-variant bg-surface p-4">
            <p class="font-label text-xs font-semibold text-on-status-upcoming">Segera Dibuka</p>
            <p class="mt-1 font-headline text-2xl font-bold tabular-nums text-on-status-upcoming">{{ $summary['upcoming'] }}</p>
        </div>
        <div class="rounded-xl border border-outline-variant bg-surface p-4">
            <p class="font-label text-xs font-semibold text-on-surface-variant">Ditutup</p>
            <p class="mt-1 font-headline text-2xl font-bold tabular-nums text-primary">{{ $summary['closed'] }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
        <form method="GET" action="{{ route('admin.grants.index') }}" class="grid grid-cols-1 gap-3 border-b border-outline-variant p-4 sm:grid-cols-2 lg:grid-cols-12">
            <div class="relative sm:col-span-2 lg:col-span-5">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant" aria-hidden="true">search</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau skema..." aria-label="Cari hibah"
                       class="w-full rounded-lg border border-outline-variant bg-surface py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
            </div>
            <select name="category" aria-label="Filter kategori" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20 lg:col-span-3">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->value }}" @selected(request('category') === $category->value)>{{ $category->label() }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20 lg:col-span-2">
                <option value="">Semua Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <div class="flex gap-2 lg:col-span-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-primary px-4 py-2 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">Filter</button>
                @if (request()->hasAny(['q', 'category', 'status']))
                    <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-3 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary" title="Reset filter" aria-label="Reset filter">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Judul &amp; Skema</th>
                        <th scope="col" class="px-5 py-3.5">Kategori</th>
                        <th scope="col" class="px-5 py-3.5">Plafon Maksimal</th>
                        <th scope="col" class="px-5 py-3.5">Periode / Deadline</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($grants as $grant)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="max-w-[280px] px-5 py-3.5">
                                <p class="break-words font-semibold text-primary">{{ $grant->title }}</p>
                                <p class="mt-0.5 break-words text-xs text-on-surface-variant">{{ $grant->scheme }} &bull; {{ $grant->funding_source }}</p>
                            </td>
                            <td class="px-5 py-3.5"><x-grant-category-badge :category="$grant->category" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-primary">
                                {{ $grant->budget_max ? 'Rp ' . number_format((float) $grant->budget_max, 0, ',', '.') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="font-medium tabular-nums text-primary">{{ $grant->deadline_date->format('d M Y') }}</p>
                                <p class="mt-0.5 text-xs tabular-nums text-on-surface-variant">{{ $grant->open_date?->format('d M Y') }} &ndash; {{ $grant->deadline_date->format('d M Y') }}</p>
                            </td>
                            <td class="px-5 py-3.5"><x-grant-status-badge :status="$grant->status" /></td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($grant->status !== \App\Enums\GrantStatus::Draft)
                                        <a href="{{ route('grants.show', $grant->slug) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant transition hover:bg-primary-container hover:text-primary" title="Lihat di portal publik" aria-label="Lihat {{ $grant->title }} di portal publik">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.grants.edit', $grant) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit hibah" aria-label="Edit {{ $grant->title }}">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <x-delete-form :action="route('admin.grants.destroy', $grant)" :name="'hibah ' . $grant->title" label="Hapus hibah" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">search_off</span>
                                <p class="mt-2 font-label text-sm font-semibold text-primary">Belum ada data hibah</p>
                                <p class="mt-1 text-xs text-on-surface-variant">Tambahkan hibah baru atau ubah filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-5 py-3.5">
            <x-pagination :paginator="$grants" info />
        </div>
    </div>
@endsection
