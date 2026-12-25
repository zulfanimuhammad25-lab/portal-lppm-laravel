@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Dashboard</h1>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @php
            $cards = [
                ['Hibah Dibuka', $stats['open_grants']],
                ['Total Hibah', $stats['total_grants']],
                ['Berita Terbit', $stats['published_news']],
                ['Pengumuman', $stats['announcements']],
                ['Fasilitas', $stats['facilities']],
            ];
            if (auth()->user()?->isAdmin()) {
                $cards[] = ['Pengguna', $stats['users']];
            }
        @endphp
        @foreach ($cards as [$label, $value])
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8 rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="mb-3 text-lg font-bold text-slate-900">Hibah Mendekati Batas Waktu</h2>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr><th class="py-2 pr-3">Judul</th><th class="py-2 pr-3">Skema</th><th class="py-2">Batas Akhir</th></tr>
                </thead>
                <tbody>
                    @forelse ($deadlines as $grant)
                        <tr class="border-b border-slate-100">
                            <td class="py-2 pr-3">{{ $grant->title }}</td>
                            <td class="py-2 pr-3">{{ $grant->scheme }}</td>
                            <td class="py-2">{{ $grant->deadline_date->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-3 text-slate-500">Tidak ada hibah dibuka.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
