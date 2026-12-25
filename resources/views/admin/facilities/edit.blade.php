@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Edit Fasilitas</h1>
        <p class="text-sm text-on-surface-variant">Perbarui informasi fasilitas &ldquo;{{ $facility->name }}&rdquo;.</p>
    </div>
    <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @method('PUT')
        @include('admin.facilities._form')
    </form>
@endsection
