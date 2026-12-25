@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Tambah Pengumuman</h1>
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @include('admin.announcements._form')
    </form>
@endsection
