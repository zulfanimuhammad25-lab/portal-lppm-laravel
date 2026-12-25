@php
    $isEdit = isset($article) && $article->exists;
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Judul</span>
        <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Kategori</span>
        <input type="text" name="category" value="{{ old('category', $article->category) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Status</span>
        <select name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach (['draft', 'published'] as $status)
                <option value="{{ $status }}" @selected(old('status', $article->status?->value ?? $article->status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tanggal Terbit (opsional)</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Kutipan</span>
        <textarea name="excerpt" rows="3" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Isi Berita</span>
        <textarea name="content" rows="7" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('content', $article->content) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Thumbnail (opsional)</span>
        <input type="file" name="thumbnail" accept="image/*" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        @if ($isEdit && $article->thumbnail_path)
            <img src="{{ $article->thumbnailUrl() }}" alt="Thumbnail" class="mt-2 max-h-40 rounded-md">
        @endif
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.news.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
