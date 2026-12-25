@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900">Program Studi</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Program studi mitra LPPM beserta fokus riset dan pengabdian.</p>

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($programs as $program)
            <article class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">{{ $program->degree_level }}</span>
                    <span class="text-xs text-slate-500">{{ $program->faculty }}</span>
                </div>
                <h2 class="mt-2 font-semibold text-slate-900">{{ $program->name }}</h2>
                @if ($program->research_focus)
                    <p class="mt-2 text-sm text-slate-600"><span class="font-medium">Fokus:</span> {{ $program->research_focus }}</p>
                @endif
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada data program studi.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $programs->links() }}</div>
@endsection
