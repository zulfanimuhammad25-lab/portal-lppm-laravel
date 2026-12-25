@extends('layouts.public')

@section('title', 'Pengumuman LPPM')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900">Pengumuman</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Pengumuman resmi LPPM.</p>

    <div class="space-y-3">
        @forelse ($announcements as $item)
            <article class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($item->is_pinned)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Pinned</span>
                    @endif
                    <span class="text-xs text-slate-500">{{ $item->published_at?->format('d M Y') }}</span>
                </div>
                <h2 class="mt-2 font-semibold text-slate-900"><a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-sky-700">{{ $item->title }}</a></h2>
                <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $item->content }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $announcements->links() }}</div>
@endsection
