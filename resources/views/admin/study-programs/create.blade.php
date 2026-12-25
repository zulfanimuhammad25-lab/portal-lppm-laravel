@extends('layouts.admin')

@section('title', 'Tambah Program Studi')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Tambah Program Studi</h1>
        <p class="text-sm text-on-surface-variant">Daftarkan program studi baru beserta fokus risetnya.</p>
    </div>
    <form method="POST" action="{{ route('admin.study-programs.store') }}" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @include('admin.study-programs._form')
    </form>
@endsection
