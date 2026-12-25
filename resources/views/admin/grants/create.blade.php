@extends('layouts.admin')

@section('title', 'Tambah Hibah')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Tambah Hibah</h1>
    <form method="POST" action="{{ route('admin.grants.store') }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @include('admin.grants._form')
    </form>
@endsection
