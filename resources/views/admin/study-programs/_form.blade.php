@php
    $isEdit = isset($program) && $program->exists;
    $input = 'w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20';
    $label = 'font-label text-xs font-semibold text-on-surface';
@endphp

<div class="flex flex-col gap-6">
    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Informasi Program Studi</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Nama, fakultas, dan jenjang pendidikan.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Nama Program Studi <span class="text-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $program->name) }}" required placeholder="Teknik Informatika" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Slug URL <span class="font-normal text-on-surface-variant">(opsional)</span></span>
                <input type="text" name="slug" value="{{ old('slug', $program->slug) }}" placeholder="dibuat-otomatis" class="{{ $input }}">
                <span class="text-xs text-on-surface-variant">Kosongkan untuk dibuat otomatis dari nama.</span>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Fakultas <span class="text-error">*</span></span>
                <input type="text" name="faculty" value="{{ old('faculty', $program->faculty) }}" required placeholder="Fakultas Teknik" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Jenjang <span class="text-error">*</span></span>
                <select name="degree_level" class="{{ $input }}">
                    @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                        <option value="{{ $level }}" @selected(old('degree_level', $program->degree_level) === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex items-center gap-2 font-label text-xs font-semibold text-on-surface sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active ?? true)) class="h-4 w-4 rounded border-outline-variant text-secondary focus:ring-secondary/20">
                Tampilkan di portal publik
            </label>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Konten Akademik</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Fokus riset, pengabdian, dan deskripsi program studi.</p>
        </div>
        <label class="flex flex-col gap-1.5">
            <span class="{{ $label }}">Fokus Riset & Pengabdian <span class="font-normal text-on-surface-variant">(opsional)</span></span>
            <textarea name="research_focus" rows="4" placeholder="Contoh: Rekayasa perangkat lunak, IoT, data analitik..." class="{{ $input }}">{{ old('research_focus', $program->research_focus) }}</textarea>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="{{ $label }}">Deskripsi <span class="font-normal text-on-surface-variant">(opsional)</span></span>
            <textarea name="description" rows="5" placeholder="Deskripsi singkat program studi..." class="{{ $input }}">{{ old('description', $program->description) }}</textarea>
        </label>
    </section>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
    </button>
</div>
