@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <a href="{{ route('admin.news.index') }}" class="mb-1 inline-flex w-fit items-center gap-1 font-label text-xs font-semibold text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Manajemen Berita
        </a>
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Edit Berita</h1>
        <p class="text-sm text-on-surface-variant">Perbarui konten, thumbnail, dan status publikasi berita.</p>
    </div>

    <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @method('PUT')
        @include('admin.news._form')
    </form>
@endsection
