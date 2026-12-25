<div class="grid gap-4 sm:grid-cols-2">
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Nama Fasilitas</span>
        <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $facility->slug) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Kategori</span>
        <input type="text" name="category" value="{{ old('category', $facility->category) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Lokasi</span>
        <input type="text" name="location" value="{{ old('location', $facility->location) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Deskripsi</span>
        <textarea name="description" rows="5" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Foto (opsional)</span>
        <input type="file" name="image" accept="image/*" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        @if ($facility->exists && $facility->image_path)
            <img src="{{ $facility->imageUrl() }}" alt="Foto" class="mt-2 max-h-40 rounded-md">
        @endif
    </label>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active)) class="rounded border-slate-300"> Tampilkan di publik
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.facilities.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
