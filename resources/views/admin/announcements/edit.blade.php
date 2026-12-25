@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Edit Pengumuman</h1>
        <p class="text-sm text-on-surface-variant">Perbarui informasi pengumuman &ldquo;{{ $announcement->title }}&rdquo;.</p>
    </div>
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @method('PUT')
        @include('admin.announcements._form')
    </form>
@endsection
