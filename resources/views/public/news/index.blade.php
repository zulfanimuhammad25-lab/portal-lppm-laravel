@extends('layouts.public')

@section('title', 'Berita LPPM')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Berita</h1>
            <p class="mt-1 text-sm text-slate-600">Kegiatan penelitian, seminar, dan pengabdian LPPM.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white">Cari</button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($news as $item)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                @if ($item->thumbnail_path)
                    <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->title }}" class="mb-3 aspect-video w-full rounded-lg object-cover">
                @endif
                <p class="text-xs font-semibold text-sky-700">{{ $item->category }} &middot; {{ $item->published_at?->format('d M Y') }}</p>
                <h2 class="mt-2 font-semibold text-slate-900"><a href="{{ route('news.show', $item->slug) }}" class="hover:text-sky-700">{{ $item->title }}</a></h2>
                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $item->excerpt }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada berita.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $news->links() }}</div>
@endsection
