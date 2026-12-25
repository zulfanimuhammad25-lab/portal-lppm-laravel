@extends('layouts.public')

@section('title', 'Profil LPPM')

@section('content')
    @php
        $missionLines = collect(preg_split('/\R/', (string) ($profile['mission'] ?? '')))
            ->map(fn ($line) => trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($line))))
            ->filter()
            ->values();
        $chairProfile = \App\Models\InstitutionProfile::where('key', 'chair_photo')->first();
        $chairPhotoUrl = $chairProfile?->imageUrl() ?: asset('images/chair.png');
    @endphp

    <x-page-header
        title="Profil LPPM"
        subtitle="Mengenal lebih dekat Lembaga Penelitian dan Pengabdian kepada Masyarakat, visi misi, serta komitmen kami."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil']]" />

    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-8 sm:px-6 sm:py-12">
        {{-- Sambutan --}}
        <section class="grid grid-cols-1 items-center gap-6 rounded-xl border border-outline-variant bg-surface p-5 sm:p-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img src="{{ $chairPhotoUrl }}" alt="Potret Ketua LPPM" class="h-72 w-full rounded-xl border border-outline-variant object-cover object-top sm:h-80">
            </div>
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-8">
                <span class="font-label text-xs font-semibold uppercase tracking-wide text-on-secondary-container">Sambutan Ketua LPPM</span>
                <blockquote class="text-pretty text-base leading-relaxed text-on-surface-secondary sm:text-lg">
                    &ldquo;{{ $profile['chair_message'] ?? '' }}&rdquo;
                </blockquote>
                <div class="flex flex-col gap-1 border-t border-outline-variant pt-4">
                    <span class="font-headline text-lg font-semibold text-primary">{{ $profile['chair_name'] ?? 'Ketua LPPM' }}</span>
                    <span class="text-sm text-on-surface-variant">Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
                </div>
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section id="visi-misi" class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
            <div class="flex flex-col justify-center gap-4 rounded-xl border border-l-4 border-outline-variant border-l-secondary bg-surface p-6 sm:p-8 lg:col-span-5">
                <span class="font-label text-xs font-semibold uppercase tracking-wide text-on-secondary-container">Visi LPPM</span>
                <h2 class="text-balance font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">
                    {{ $profile['vision'] ?? '-' }}
                </h2>
            </div>
            <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface p-6 sm:p-8 lg:col-span-7">
                <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">Misi Strategis</h2>
                <ol class="flex flex-col gap-4">
                    @forelse ($missionLines as $line)
                        <li class="flex items-start gap-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary font-label text-xs font-semibold tabular-nums text-on-primary">{{ $loop->iteration }}</span>
                            <p class="text-sm leading-[22px] text-on-surface-secondary">{{ $line }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-on-surface-variant">-</li>
                    @endforelse
                </ol>
            </div>
        </section>

        {{-- Kontak & Layanan --}}
        <section class="rounded-xl border border-outline-variant bg-surface p-6 sm:p-8">
            <h2 class="font-headline text-xl font-semibold leading-[30px] text-primary sm:text-[22px]">Informasi &amp; Layanan LPPM</h2>
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex min-w-0 items-start gap-3 rounded-lg bg-surface-secondary p-4">
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">location_on</span>
                    <div class="min-w-0">
                        <p class="font-label text-xs font-semibold text-on-surface-variant">Alamat Kantor</p>
                        <p class="mt-1 break-words text-sm text-on-surface">{{ $profile['footer_address'] ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex min-w-0 items-start gap-3 rounded-lg bg-surface-secondary p-4">
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">mail</span>
                    <div class="min-w-0">
                        <p class="font-label text-xs font-semibold text-on-surface-variant">Email</p>
                        <p class="mt-1 break-words text-sm text-on-surface">{{ $profile['footer_email'] ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex min-w-0 items-start gap-3 rounded-lg bg-surface-secondary p-4">
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">call</span>
                    <div class="min-w-0">
                        <p class="font-label text-xs font-semibold text-on-surface-variant">Telepon</p>
                        <p class="mt-1 break-words text-sm text-on-surface">{{ $profile['footer_phone'] ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex min-w-0 items-start gap-3 rounded-lg bg-surface-secondary p-4">
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">schedule</span>
                    <div class="min-w-0">
                        <p class="font-label text-xs font-semibold text-on-surface-variant">Jam Layanan</p>
                        <p class="mt-1 break-words text-sm text-on-surface">{{ $profile['footer_hours'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
