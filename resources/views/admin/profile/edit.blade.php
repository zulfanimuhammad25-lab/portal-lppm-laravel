@extends('layouts.admin')

@section('title', 'Profil Institusi')

@section('content')
    <div class="mb-6 flex flex-col gap-1">
        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">Pengaturan Profil Institusi</h1>
        <p class="text-sm text-on-surface-variant">Perbarui teks profil dan gambar pendukung yang ditampilkan di halaman publik.</p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        @foreach ($profiles as $profile)
            <section class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-3">
                    <div class="min-w-0">
                        <h2 class="font-headline text-base font-semibold text-primary">{{ $profile->label }}</h2>
                        <p class="mt-0.5 font-label text-xs text-on-surface-variant">{{ $profile->key }}</p>
                    </div>
                    @if ($profile->image_path)
                        <span class="inline-flex items-center gap-1 rounded-full bg-secondary-container px-2.5 py-0.5 font-label text-xs font-semibold text-on-secondary-container">
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">image</span>
                            Bergambar
                        </span>
                    @endif
                </div>
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-xs font-semibold text-on-surface">Teks Profil <span class="font-normal text-on-surface-variant">(mendukung banyak baris)</span></span>
                        <textarea name="values[{{ $profile->key }}]" rows="5" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">{{ old('values.' . $profile->key, $profile->value) }}</textarea>
                    </label>
                    <x-image-upload name="images[{{ $profile->key }}]" :label="'Gambar ' . strtolower($profile->label)" :current="$profile->image_path ? $profile->imageUrl() : null" hint="Ukuran maksimal 2 MB, disarankan rasio 4:3" />
                </div>
            </section>
        @endforeach

        <div class="flex flex-col-reverse gap-2.5 rounded-xl border border-outline-variant bg-surface p-5 sm:flex-row sm:justify-end sm:p-6">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Kembali</a>
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                Simpan Profil
            </button>
        </div>
    </form>
@endsection
