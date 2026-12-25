@extends('layouts.public')

@section('title', 'Profil LPPM')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900">Profil LPPM</h1>
    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-bold text-sky-800">Visi</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $profile['vision'] ?? '-' }}</p>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-bold text-sky-800">Misi</h2>
            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $profile['mission'] ?? '-' }}</p>
        </section>
    </div>
@endsection
