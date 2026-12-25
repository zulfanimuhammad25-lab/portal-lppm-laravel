@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Manajemen Fasilitas</h1>
        <a href="{{ route('admin.facilities.create') }}" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Tambah Fasilitas</a>
    </div>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Kategori</th><th class="px-3 py-2">Lokasi</th><th class="px-3 py-2">Aktif</th><th class="px-3 py-2">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($facilities as $facility)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2"><p class="font-medium">{{ $facility->name }}</p><p class="text-xs text-slate-500">{{ $facility->slug }}</p></td>
                        <td class="px-3 py-2">{{ $facility->category }}</td>
                        <td class="px-3 py-2">{{ $facility->location ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $facility->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold">Edit</a>
                                <x-delete-form :action="route('admin.facilities.destroy', $facility)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-4 text-slate-500">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $facilities->links() }}</div>
@endsection
