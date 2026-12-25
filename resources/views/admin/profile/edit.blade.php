@extends('layouts.admin')

@section('title', 'Profil Institusi')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Pengaturan Profil Institusi</h1>
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @method('PUT')
        @foreach ($profiles as $profile)
            <div class="grid gap-3 border-b border-slate-100 pb-4 md:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-medium">{{ $profile->label }} <span class="text-xs text-slate-400">({{ $profile->key }})</span></span>
                    <textarea name="values[{{ $profile->key }}]" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('values.' . $profile->key, $profile->value) }}</textarea>
                </label>
                <div>
                    <span class="mb-1 block text-sm font-medium">Gambar (opsional)</span>
                    <input type="file" name="images[{{ $profile->key }}]" accept="image/*" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                    @if ($profile->image_path)
                        <img src="{{ $profile->imageUrl() }}" alt="{{ $profile->label }}" class="mt-2 max-h-32 rounded-md">
                    @endif
                </div>
            </div>
        @endforeach
        <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    </form>
@endsection
