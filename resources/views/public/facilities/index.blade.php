@extends('layouts.public')

@section('title', 'Fasilitas LPPM')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900">Fasilitas</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Laboratorium, pusat studi, dan fasilitas pendukung riset/pengabdian.</p>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($facilities as $facility)
            <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                @if ($facility->image_path)
                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}" class="aspect-video w-full object-cover">
                @endif
                <div class="p-5">
                    <p class="text-xs font-semibold text-sky-700">{{ $facility->category }}</p>
                    <h2 class="mt-1 font-semibold text-slate-900"><a href="{{ route('facilities.show', $facility->slug) }}" class="hover:text-sky-700">{{ $facility->name }}</a></h2>
                    @if ($facility->location)
                        <p class="mt-1 text-xs text-slate-500">{{ $facility->location }}</p>
                    @endif
                    <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $facility->description }}</p>
                </div>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada fasilitas.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $facilities->links() }}</div>
@endsection
