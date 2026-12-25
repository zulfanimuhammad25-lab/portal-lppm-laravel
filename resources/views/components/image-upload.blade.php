@props(['name', 'label', 'current' => null, 'hint' => 'Ukuran maksimal 2 MB, disarankan 1280×720px'])
<div x-data="{ preview: null }" class="flex flex-col gap-1.5">
    <span class="font-label text-xs font-semibold text-on-surface">{{ $label }}</span>
    <label class="relative flex min-h-[132px] cursor-pointer flex-col items-center justify-center gap-1.5 rounded-xl border-2 border-dashed border-outline bg-surface-secondary p-4 text-center transition-colors hover:border-secondary hover:bg-secondary-container/30">
        <input type="file" name="{{ $name }}" accept="image/*" class="sr-only"
               @change="preview = $event.target.files && $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
        <template x-if="preview">
            <img :src="preview" alt="Pratinjau gambar" class="max-h-40 rounded-lg border border-outline-variant object-contain">
        </template>
        <template x-if="!preview">
            <div class="flex flex-col items-center gap-1.5">
                @if ($current)
                    <img src="{{ $current }}" alt="Gambar saat ini" class="mb-1 max-h-32 rounded-lg border border-outline-variant object-contain">
                    <span class="font-label text-xs font-semibold text-primary">Klik untuk mengganti gambar</span>
                @else
                    <span class="material-symbols-outlined text-[28px] text-primary" aria-hidden="true">cloud_upload</span>
                    <span class="font-label text-sm font-semibold text-primary">Klik untuk unggah berkas JPG/PNG</span>
                @endif
                <span class="text-xs text-on-surface-variant">{{ $hint }}</span>
            </div>
        </template>
    </label>
</div>
