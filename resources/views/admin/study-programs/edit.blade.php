@extends('layouts.admin')

@section('title', 'Edit Program Studi')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Edit Program Studi</h1>
        <p class="text-sm text-on-surface-variant">Perbarui informasi program studi &ldquo;{{ $program->name }}&rdquo;.</p>
    </div>
    <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @method('PUT')
        @include('admin.study-programs._form')
    </form>
@endsection
