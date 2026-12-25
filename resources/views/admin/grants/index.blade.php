@extends('layouts.admin')

@section('title', 'Manajemen Hibah')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Manajemen Hibah</h1>
        <a href="{{ route('admin.grants.create') }}" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Tambah Hibah</a>
    </div>

    <form method="GET" class="mb-4 grid gap-2 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul / skema" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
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
        <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-3 py-2">Judul</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2">Deadline</th>
                    <th class="px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($grants as $grant)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2">
                            <p class="font-medium text-slate-900">{{ $grant->title }}</p>
                            <p class="text-xs text-slate-500">{{ $grant->slug }}</p>
                        </td>
                        <td class="px-3 py-2">{{ $grant->category->label() }}</td>
                        <td class="px-3 py-2"><x-grant-status-badge :status="$grant->status" /></td>
                        <td class="px-3 py-2">{{ $grant->deadline_date->format('d M Y') }}</td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.grants.edit', $grant) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold">Edit</a>
                                <x-delete-form :action="route('admin.grants.destroy', $grant)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-4 text-slate-500">Belum ada hibah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $grants->links() }}</div>
@endsection
