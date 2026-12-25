@extends('layouts.public')

@section('title', $facility->name)

@section('content')
    @php
        $imageUrl = $facility->imageUrl() ?: asset('images/facility-1.png');
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 pb-12 pt-6 sm:px-6">
        <x-breadcrumbs :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas', 'url' => route('facilities.index')],
            ['label' => $facility->name],
        ]" />

        <div class="mt-5 grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface lg:col-span-7">
                <img src="{{ $imageUrl }}" alt="{{ $facility->name }}" class="aspect-video w-full object-cover lg:aspect-[4/3]">
            </div>

            <div class="flex min-w-0 flex-col gap-5 lg:col-span-5">
                <div class="flex flex-col gap-2">
                    <span class="inline-flex w-fit rounded-full bg-secondary-container px-3 py-1 font-label text-xs font-semibold text-on-secondary-container">{{ $facility->category }}</span>
                    <h1 class="break-words font-headline text-2xl font-bold leading-9 tracking-tight text-primary sm:text-[32px] sm:leading-[42px]">{{ $facility->name }}</h1>
                    @if ($facility->location)
                        <p class="inline-flex items-start gap-1.5 text-sm font-medium text-secondary">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span>
                            <span class="break-words">{{ $facility->location }}</span>
                        </p>
                    @endif
                </div>

                <div class="rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
                    <h2 class="font-headline text-lg font-semibold text-primary">Deskripsi Fasilitas</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-on-surface-secondary sm:text-[15px]">{{ $facility->description }}</p>
                </div>

                <div class="flex flex-col gap-2.5">
                    <a href="{{ route('facilities.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-outline-variant bg-surface px-4 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Fasilitas
                    </a>
                    <a href="{{ route('grants.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
                        Lihat Info Hibah Penelitian
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
