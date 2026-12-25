@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Tambah Fasilitas</h1>
        <p class="text-sm text-on-surface-variant">Daftarkan fasilitas baru untuk ditampilkan di portal publik.</p>
    </div>
    <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
        @csrf
        @include('admin.facilities._form')
    </form>
@endsection
