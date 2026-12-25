@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Edit Pengguna</h1>
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
@endsection
