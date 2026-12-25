@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Manajemen Berita</h1>
        <a href="{{ route('admin.news.create') }}" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Tambah Berita</a>
    </div>
    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita" class="w-full max-w-xs rounded-md border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Cari</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-3 py-2">Judul</th><th class="px-3 py-2">Kategori</th><th class="px-3 py-2">Status</th><th class="px-3 py-2">Terbit</th><th class="px-3 py-2">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($news as $item)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2"><p class="font-medium">{{ $item->title }}</p><p class="text-xs text-slate-500">{{ $item->slug }}</p></td>
                        <td class="px-3 py-2">{{ $item->category }}</td>
                        <td class="px-3 py-2">{{ ucfirst($item->status->value) }}</td>
                        <td class="px-3 py-2">{{ $item->published_at?->format('d M Y') ?? '-' }}</td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.news.edit', $item) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold">Edit</a>
                                <x-delete-form :action="route('admin.news.destroy', $item)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-4 text-slate-500">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $news->links() }}</div>
@endsection
