@extends('layouts.public')

@section('title', 'Info Hibah Penelitian & Pengabdian')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Info Hibah Penelitian &amp; Pengabdian</h1>
        <p class="mt-1 text-sm text-slate-600">Direktori skema hibah penelitian dan pengabdian masyarakat.</p>
    </div>

    <form method="GET" action="{{ route('grants.index') }}" class="mb-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-5">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau skema" class="rounded-md border border-slate-300 px-3 py-2 text-sm lg:col-span-2">
        <select name="category" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->value }}" @selected(request('category') === $category->value)>{{ $category->label() }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="year" class="min-w-0 flex-1 rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Tahun</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Filter</button>
        </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($grants as $grant)
            <x-grant-card :grant="$grant" />
        @empty
            <p class="text-sm text-slate-500">Tidak ada hibah yang sesuai filter.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $grants->links() }}</div>
@endsection
