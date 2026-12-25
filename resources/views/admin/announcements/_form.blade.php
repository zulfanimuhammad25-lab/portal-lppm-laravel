@php
    $isEdit = isset($announcement) && $announcement->exists;
    $input = 'w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20';
    $label = 'font-label text-xs font-semibold text-on-surface';
@endphp

<div class="flex flex-col gap-6">
    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Informasi Pengumuman</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Judul, slug, status, dan jadwal terbit.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="{{ $label }}">Judul Pengumuman <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required placeholder="Contoh: Penerimaan Proposal Hibah Tahun 2026" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Slug URL <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="text" name="slug" value="{{ old('slug', $announcement->slug) }}" placeholder="dibuat-otomatis" class="{{ $input }}">
                <span class="text-xs text-on-surface-variant">Kosongkan untuk dibuat otomatis dari judul.</span>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Status <span class="text-error">*</span></span>
                <select name="status" required class="{{ $input }}">
                    @foreach (['draft', 'published'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $announcement->status?->value ?? $announcement->status) === $status)>{{ $status === 'published' ? 'Terbit' : 'Draft' }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Tanggal Terbit <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}">
                <span class="text-xs text-on-surface-variant">Kosongkan untuk otomatis saat berstatus Terbit.</span>
            </label>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Opsi &amp; Isi</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Tandai pengumuman penting, lampiran, dan konten lengkap.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Tautan Lampiran <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="url" name="attachment_url" value="{{ old('attachment_url', $announcement->attachment_url) }}" placeholder="https://..." class="{{ $input }}">
            </label>
            <label class="flex items-center gap-2 font-label text-xs font-semibold text-on-surface">
                <input type="hidden" name="is_pinned" value="0">
                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned)) class="h-4 w-4 rounded border-outline-variant text-secondary focus:ring-secondary/20">
                Tandai sebagai Pinned (penting)
            </label>
        </div>
        <label class="flex flex-col gap-1.5 sm:col-span-2">
            <span class="{{ $label }}">Isi Pengumuman <span class="text-error">*</span></span>
            <textarea name="content" rows="9" required placeholder="Tulis isi pengumuman lengkap..." class="{{ $input }}">{{ old('content', $announcement->content) }}</textarea>
        </label>
    </section>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
    </button>
</div>
