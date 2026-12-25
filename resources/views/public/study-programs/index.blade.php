@extends('layouts.public')

@section('title', 'Program Studi Mitra')

@section('content')
    <x-page-header
        title="Program Studi Mitra LPPM"
        subtitle="Klaster keilmuan lintas fakultas yang aktif mengembangkan riset unggulan dan program pengabdian masyarakat."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Program Studi']]" />

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 sm:py-10">
        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <article class="flex h-full flex-col gap-4 rounded-xl border border-t-4 border-outline-variant border-t-secondary bg-surface p-5 sm:p-6">
                    <div class="flex flex-col gap-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-primary-container px-3 py-1 font-label text-xs font-semibold text-on-primary-container">{{ $program->degree_level }}</span>
                            <span class="break-words text-right font-label text-xs font-semibold text-on-surface-variant">{{ $program->faculty }}</span>
                        </div>
                        <h2 class="break-words font-headline text-lg font-semibold leading-[26px] text-primary">{{ $program->name }}</h2>
                    </div>
                    @if ($program->research_focus)
                        <div class="rounded-lg bg-surface-secondary p-3.5">
                            <p class="font-label text-xs font-semibold text-on-secondary-container">Fokus Riset &amp; Pengabdian</p>
                            <p class="mt-1.5 text-sm leading-[22px] text-on-surface-secondary">{{ $program->research_focus }}</p>
                        </div>
                    @endif
                    @if ($program->description)
                        <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $program->description }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-outline-variant bg-surface p-8 text-center sm:col-span-2 lg:col-span-3">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">school</span>
                    <p class="mt-2 font-headline text-lg font-semibold text-primary">Belum ada program studi</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Data program studi mitra akan segera ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            <x-pagination :paginator="$programs" />
        </div>
    </div>
@endsection
