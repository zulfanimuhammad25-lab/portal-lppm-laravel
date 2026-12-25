@extends('layouts.admin')

@section('title', 'Tambah Program Studi')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Tambah Program Studi</h1>
    <form method="POST" action="{{ route('admin.study-programs.store') }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @include('admin.study-programs._form')
    </form>
@endsection
