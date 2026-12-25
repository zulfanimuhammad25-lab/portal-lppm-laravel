@extends('layouts.public')

@section('title', $grant->title)

@section('content')
    <a href="{{ route('grants.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">&larr; Kembali ke daftar hibah</a>

    <article class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
        @if ($grant->banner_path)
            <img src="{{ $grant->bannerUrl() }}" alt="{{ $grant->title }}" class="max-h-80 w-full object-cover">
        @endif
        <div class="p-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">{{ $grant->category->label() }}</span>
                <x-grant-status-badge :status="$grant->status" />
                <span class="text-xs text-slate-500">Tahun Anggaran {{ $grant->fiscal_year }}</span>
            </div>
            <h1 class="mt-3 text-2xl font-bold leading-tight text-slate-900">{{ $grant->title }}</h1>
            <p class="mt-3 text-sm text-slate-600">{{ $grant->summary }}</p>

            <dl class="mt-6 grid gap-4 rounded-lg bg-slate-50 p-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-xs font-medium text-slate-500">Skema</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $grant->scheme }}</dd></div>
                <div><dt class="text-xs font-medium text-slate-500">Sumber Pendanaan</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $grant->funding_source }}</dd></div>
                <div><dt class="text-xs font-medium text-slate-500">Plafon Maksimal</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $grant->budget_max ? 'Rp ' . number_format((float) $grant->budget_max, 0, ',', '.') : '-' }}</dd></div>
                <div><dt class="text-xs font-medium text-slate-500">Pembukaan</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $grant->open_date->format('d M Y') }}</dd></div>
                <div><dt class="text-xs font-medium text-slate-500">Batas Akhir</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $grant->deadline_date->format('d M Y') }}</dd></div>
            </dl>

            <h2 class="mt-6 text-lg font-bold text-slate-900">Deskripsi &amp; Persyaratan</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $grant->description }}</p>

            @if ($grant->guideline_url)
                <a href="{{ $grant->guideline_url }}" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Unduh / Buka Panduan</a>
            @endif
        </div>
    </article>
@endsection
