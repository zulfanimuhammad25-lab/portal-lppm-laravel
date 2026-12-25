@php
    $isEdit = isset($grant) && $grant->exists;
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Judul</span>
        <input type="text" name="title" value="{{ old('title', $grant->title) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $grant->slug) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Kategori</span>
        <select name="category" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach ($categories as $category)
                <option value="{{ $category->value }}" @selected(old('category', $grant->category?->value ?? $grant->category) === $category->value)>{{ $category->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Skema</span>
        <input type="text" name="scheme" value="{{ old('scheme', $grant->scheme) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Sumber Pendanaan</span>
        <input type="text" name="funding_source" value="{{ old('funding_source', $grant->funding_source) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Plafon Maksimal (Rp)</span>
        <input type="number" step="0.01" min="0" name="budget_max" value="{{ old('budget_max', $grant->budget_max) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tahun Anggaran</span>
        <input type="number" name="fiscal_year" value="{{ old('fiscal_year', $grant->fiscal_year ?? date('Y')) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tanggal Buka</span>
        <input type="date" name="open_date" value="{{ old('open_date', $grant->open_date?->format('Y-m-d')) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Batas Akhir</span>
        <input type="date" name="deadline_date" value="{{ old('deadline_date', $grant->deadline_date?->format('Y-m-d')) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Status</span>
        <select name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $grant->status?->value ?? $grant->status) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tautan Panduan</span>
        <input type="url" name="guideline_url" value="{{ old('guideline_url', $grant->guideline_url) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Ringkasan</span>
        <textarea name="summary" rows="3" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('summary', $grant->summary) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Deskripsi &amp; Persyaratan</span>
        <textarea name="description" rows="6" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('description', $grant->description) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Banner / Poster (gambar, opsional)</span>
        <input type="file" name="banner" accept="image/*" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        @if ($isEdit && $grant->banner_path)
            <img src="{{ $grant->bannerUrl() }}" alt="Banner" class="mt-2 max-h-40 rounded-md">
        @endif
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.grants.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
