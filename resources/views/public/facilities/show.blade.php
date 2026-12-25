@extends('layouts.public')

@section('title', $facility->name)

@section('content')
    <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900">&larr; Kembali ke daftar fasilitas</a>
    <article class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
        @if ($facility->image_path)
            <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}" class="max-h-96 w-full object-cover">
        @endif
        <div class="p-6">
            <p class="text-xs font-semibold text-sky-700">{{ $facility->category }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $facility->name }}</h1>
            @if ($facility->location)
                <p class="mt-1 text-sm text-slate-500">{{ $facility->location }}</p>
            @endif
            <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $facility->description }}</p>
        </div>
    </article>
@endsection
