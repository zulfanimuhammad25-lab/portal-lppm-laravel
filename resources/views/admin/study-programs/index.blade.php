@extends('layouts.admin')

@section('title', 'Manajemen Program Studi')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Manajemen Program Studi</h1>
        <a href="{{ route('admin.study-programs.create') }}" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Tambah Program Studi</a>
    </div>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Fakultas</th><th class="px-3 py-2">Jenjang</th><th class="px-3 py-2">Aktif</th><th class="px-3 py-2">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2"><p class="font-medium">{{ $program->name }}</p><p class="text-xs text-slate-500">{{ $program->slug }}</p></td>
                        <td class="px-3 py-2">{{ $program->faculty }}</td>
                        <td class="px-3 py-2">{{ $program->degree_level }}</td>
                        <td class="px-3 py-2">{{ $program->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold">Edit</a>
                                <x-delete-form :action="route('admin.study-programs.destroy', $program)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-4 text-slate-500">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $programs->links() }}</div>
@endsection
