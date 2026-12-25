@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Edit Fasilitas</h1>
    <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @method('PUT')
        @include('admin.facilities._form')
    </form>
@endsection
