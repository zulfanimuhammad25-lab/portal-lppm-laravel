@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Edit Pengumuman</h1>
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @method('PUT')
        @include('admin.announcements._form')
    </form>
@endsection
