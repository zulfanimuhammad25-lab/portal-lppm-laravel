@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Tambah Pengumuman</h1>
        <p class="text-sm text-on-surface-variant">Buat pengumuman baru untuk portal publik LPPM.</p>
    </div>
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @include('admin.announcements._form')
    </form>
@endsection
