@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">&larr; Kembali ke pengumuman</a>
    <article class="mt-4 rounded-xl border border-slate-200 bg-white p-6">
        <div class="flex flex-wrap items-center gap-2">
            @if ($announcement->is_pinned)
                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Pinned</span>
            @endif
            <span class="text-xs text-slate-500">{{ $announcement->published_at?->format('d M Y') }}</span>
        </div>
        <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-900">{{ $announcement->title }}</h1>
        <div class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $announcement->content }}</div>
        @if ($announcement->attachment_url)
            <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Buka Lampiran</a>
        @endif
    </article>
@endsection
