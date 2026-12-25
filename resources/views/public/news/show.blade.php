@extends('layouts.public')

@section('title', $news->title)

@section('content')
    <a href="{{ route('news.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">&larr; Kembali ke daftar berita</a>
    <article class="mt-4 rounded-xl border border-slate-200 bg-white p-6">
        <p class="text-xs font-semibold text-sky-700">{{ $news->category }} &middot; {{ $news->published_at?->format('d M Y') }}</p>
        <h1 class="mt-2 text-2xl font-bold leading-tight text-slate-900">{{ $news->title }}</h1>
        @if ($news->thumbnail_path)
            <img src="{{ $news->thumbnailUrl() }}" alt="{{ $news->title }}" class="mt-4 max-h-96 w-full rounded-lg object-cover">
        @endif
        <p class="mt-4 text-sm font-medium text-slate-700">{{ $news->excerpt }}</p>
        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $news->content }}</div>
    </article>
@endsection
