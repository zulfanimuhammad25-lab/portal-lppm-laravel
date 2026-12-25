@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Tambah Pengguna</h1>
    <form method="POST" action="{{ route('admin.users.store') }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @include('admin.users._form')
    </form>
@endsection
