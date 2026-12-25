@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola akun admin dan editor beserta hak aksesnya.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-secondary px-4 py-2.5 font-label text-sm font-semibold text-on-secondary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Pengguna
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 border-b border-outline-variant p-4 sm:flex-row">
            <div class="relative flex-1">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant" aria-hidden="true">search</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." aria-label="Cari pengguna"
                       class="w-full rounded-lg border border-outline-variant bg-surface py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-primary px-5 py-2 font-label text-sm font-semibold text-on-primary transition hover:opacity-90 sm:flex-none">Cari</button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-4 py-2 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-secondary font-label text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Nama</th>
                        <th scope="col" class="px-5 py-3.5">Email</th>
                        <th scope="col" class="px-5 py-3.5">Peran</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-surface-secondary/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-sm font-semibold text-on-primary-container">
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="break-words font-semibold text-primary">
                                            {{ $user->name }}
                                            @if ($user->is(auth()->user()))
                                                <span class="ml-1 rounded-full bg-secondary-container px-2 py-0.5 font-label text-[10px] font-semibold text-on-secondary-container">Anda</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-[240px] px-5 py-3.5 break-words text-on-surface-secondary">{{ $user->email }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 font-label text-xs font-semibold {{ $user->role->value === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container' }}">
                                    <span class="material-symbols-outlined text-[13px]" aria-hidden="true">{{ $user->role->value === 'admin' ? 'shield_person' : 'edit_note' }}</span>
                                    {{ ucfirst($user->role->value) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($user->is_active)
                                    <span class="rounded-full bg-status-open px-2.5 py-0.5 font-label text-xs font-semibold text-on-status-open">Aktif</span>
                                @else
                                    <span class="rounded-full bg-status-closed px-2.5 py-0.5 font-label text-xs font-semibold text-on-status-closed">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-primary transition hover:bg-primary-container" title="Edit pengguna" aria-label="Edit {{ $user->name }}">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    @unless ($user->is(auth()->user()))
                                        <x-delete-form :action="route('admin.users.destroy', $user)" :name="'akun ' . $user->name" label="Hapus pengguna" />
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">group</span>
                                <p class="mt-2 font-label text-sm font-semibold text-primary">Belum ada pengguna</p>
                                <p class="mt-1 text-xs text-on-surface-variant">Tambahkan akun baru atau ubah kata kunci pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-5 py-3.5">
            <x-pagination :paginator="$users" info />
        </div>
    </div>
@endsection
