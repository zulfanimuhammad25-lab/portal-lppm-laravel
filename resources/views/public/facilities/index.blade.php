@extends('layouts.public')

@section('title', 'Fasilitas LPPM')

@section('content')
    <x-page-header
        title="Fasilitas &amp; Pusat Studi"
        subtitle="Laboratorium, pusat riset, dan fasilitas pendukung yang dapat dimanfaatkan peneliti dan mitra kolaborasi LPPM."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Fasilitas']]" />

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 sm:py-10">
        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($facilities as $facility)
                <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition-shadow duration-150 hover:shadow-[0_8px_24px_-12px_rgba(15,41,74,0.25)]">
                    <a href="{{ route('facilities.show', $facility->slug) }}" class="block shrink-0 overflow-hidden">
                        <img src="{{ $facility->imageUrl() ?? asset('images/facility-' . ($loop->index % 3 + 1) . '.png') }}" alt="{{ $facility->name }}" class="aspect-video w-full object-cover transition-transform duration-200 hover:scale-[1.02]">
                    </a>
                    <div class="flex flex-1 flex-col gap-2 p-5 sm:p-6">
                        <span class="font-label text-xs font-semibold text-on-secondary-container">{{ $facility->category }}</span>
                        <h2 class="break-words font-headline text-lg font-semibold leading-[26px] text-primary">
                            <a href="{{ route('facilities.show', $facility->slug) }}" class="hover:text-secondary">{{ $facility->name }}</a>
                        </h2>
                        @if ($facility->location)
                            <p class="inline-flex items-start gap-1 text-sm text-secondary">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                                <span class="break-words">{{ $facility->location }}</span>
                            </p>
                        @endif
                        <p class="line-clamp-3 text-sm leading-[22px] text-on-surface-secondary">{{ $facility->description }}</p>
                        <a href="{{ route('facilities.show', $facility->slug) }}" class="mt-auto inline-flex items-center gap-1 pt-1 font-label text-sm font-semibold text-on-secondary-container hover:underline">
                            Lihat Fasilitas
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-outline-variant bg-surface p-8 text-center sm:col-span-2 lg:col-span-3">
                    <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">apartment</span>
                    <p class="mt-2 font-headline text-lg font-semibold text-primary">Belum ada data fasilitas</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Daftar fasilitas LPPM akan segera tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            <x-pagination :paginator="$facilities" />
        </div>
    </div>
@endsection
