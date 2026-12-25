@extends('layouts.public')

@section('title', 'Info Hibah Penelitian & Pengabdian')

@section('content')
    <x-page-header
        title="Info Hibah Penelitian &amp; Pengabdian"
        subtitle="Telusuri seluruh skema pendanaan penelitian dan pengabdian masyarakat yang dikelola oleh LPPM Universitas beserta jadwal pengajuannya."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Info Hibah']]" />

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 sm:py-10">
        {{-- Filter --}}
        <form method="GET" action="{{ route('grants.index') }}" class="mb-8 rounded-xl border border-outline-variant bg-surface p-4 sm:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-3">
                    <label for="filter-q" class="font-label text-xs font-semibold text-on-surface">Cari Judul atau Skema</label>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="filter-q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Riset Terapan, Desa..."
                               class="w-full rounded-lg border border-outline-variant bg-surface py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5 lg:col-span-2">
                    <label for="filter-category" class="font-label text-xs font-semibold text-on-surface">Kategori</label>
                    <select id="filter-category" name="category" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(request('category') === $category->value)>{{ $category->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5 lg:col-span-2">
                    <label for="filter-status" class="font-label text-xs font-semibold text-on-surface">Status</label>
                    <select id="filter-status" name="status" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5 lg:col-span-2">
                    <label for="filter-year" class="font-label text-xs font-semibold text-on-surface">Tahun Anggaran</label>
                    <select id="filter-year" name="year" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row lg:col-span-3 lg:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-secondary px-4 py-2 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('grants.index') }}" class="inline-flex flex-1 items-center justify-center rounded-lg border border-outline-variant bg-surface px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <p class="mb-4 text-sm tabular-nums text-on-surface-variant">Menampilkan {{ $grants->total() }} skema hibah</p>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($grants as $grant)
                <x-grant-card :grant="$grant" />
            @empty
                <div class="flex flex-col items-center gap-3 rounded-xl border border-outline-variant bg-surface p-8 text-center sm:col-span-2 lg:col-span-3">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">search_off</span>
                    <p class="font-headline text-lg font-semibold text-primary">Tidak ada hibah yang sesuai filter</p>
                    <p class="text-sm text-on-surface-variant">Coba ubah kata kunci, kategori, status, atau tahun anggaran.</p>
                    <a href="{{ route('grants.index') }}" class="mt-1 inline-flex rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary hover:bg-surface-secondary">Hapus Filter</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            <x-pagination :paginator="$grants" />
        </div>
    </div>
@endsection
