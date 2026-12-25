@php
    $isEdit = isset($grant) && $grant->exists;
    $input = 'w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20';
    $label = 'font-label text-xs font-semibold text-on-surface';
@endphp

<div class="flex flex-col gap-6">
    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Informasi Utama</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Judul, slug, kategori, dan skema pendanaan.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="{{ $label }}">Judul Hibah <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $grant->title) }}" required placeholder="Contoh: Hibah Riset Unggulan Terapan" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Slug URL <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="text" name="slug" value="{{ old('slug', $grant->slug) }}" placeholder="hibah-riset-terapan" class="{{ $input }}">
                <span class="text-xs text-on-surface-variant">Kosongkan untuk dibuat otomatis dari judul.</span>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Kategori <span class="text-error">*</span></span>
                <select name="category" required class="{{ $input }}">
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(old('category', $grant->category?->value ?? $grant->category) === $category->value)>{{ $category->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Skema <span class="text-error">*</span></span>
                <input type="text" name="scheme" value="{{ old('scheme', $grant->scheme) }}" required placeholder="Penelitian Terapan" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Sumber Pendanaan <span class="text-error">*</span></span>
                <input type="text" name="funding_source" value="{{ old('funding_source', $grant->funding_source) }}" required placeholder="Internal LPPM" class="{{ $input }}">
            </label>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Anggaran &amp; Periode</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Plafon pendanaan, tahun anggaran, dan jadwal pengajuan.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Plafon Maksimal (Rp)</span>
                <input type="number" step="0.01" min="0" name="budget_max" value="{{ old('budget_max', $grant->budget_max) }}" placeholder="50000000" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Tahun Anggaran <span class="text-error">*</span></span>
                <input type="number" name="fiscal_year" value="{{ old('fiscal_year', $grant->fiscal_year ?? date('Y')) }}" required class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Tanggal Buka <span class="text-error">*</span></span>
                <input type="date" name="open_date" value="{{ old('open_date', $grant->open_date?->format('Y-m-d')) }}" required class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Batas Akhir <span class="text-error">*</span></span>
                <input type="date" name="deadline_date" value="{{ old('deadline_date', $grant->deadline_date?->format('Y-m-d')) }}" required class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Status Publikasi <span class="text-error">*</span></span>
                <select name="status" required class="{{ $input }}">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $grant->status?->value ?? $grant->status) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-on-surface-variant">Status Draft tidak ditampilkan di portal publik.</span>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Tautan Panduan <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="url" name="guideline_url" value="{{ old('guideline_url', $grant->guideline_url) }}" placeholder="https://..." class="{{ $input }}">
            </label>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Konten &amp; Poster</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Ringkasan singkat, deskripsi lengkap, dan banner hibah.</p>
        </div>
        <label class="flex flex-col gap-1.5">
            <span class="{{ $label }}">Ringkasan <span class="text-error">*</span></span>
            <textarea name="summary" rows="3" required placeholder="Ringkasan singkat hibah..." class="{{ $input }}">{{ old('summary', $grant->summary) }}</textarea>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="{{ $label }}">Deskripsi &amp; Persyaratan <span class="text-error">*</span></span>
            <textarea name="description" rows="8" required placeholder="Deskripsi&#10;Persyaratan&#10;Jadwal" class="{{ $input }}">{{ old('description', $grant->description) }}</textarea>
            <span class="text-xs text-on-surface-variant">Gunakan baris <span class="font-semibold">Deskripsi</span>, <span class="font-semibold">Persyaratan</span>, dan <span class="font-semibold">Jadwal</span> untuk memisahkan bagian pada halaman detail.</span>
        </label>
        <div class="flex flex-col gap-1.5">
            <x-image-upload name="banner" label="Unggah Poster Hibah (Rasio 16:9)" :current="$isEdit && $grant->banner_path ? $grant->bannerUrl() : null" />
        </div>
    </section>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Hibah' }}
    </button>
</div>
