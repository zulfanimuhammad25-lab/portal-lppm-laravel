@if (session('success'))
    <div x-data="{ show: true }" x-show="show" role="status" class="mb-5 flex items-start gap-3 rounded-xl border border-status-open bg-status-open px-4 py-3 text-sm text-on-status-open">
        <span class="material-symbols-outlined mt-0.5 text-[20px]" aria-hidden="true">check_circle</span>
        <p class="flex-1 pt-0.5 font-medium">{{ session('success') }}</p>
        <button type="button" class="rounded p-0.5 opacity-70 hover:opacity-100" @click="show = false" aria-label="Tutup pesan">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-error/30 bg-error/10 px-4 py-3 text-sm text-error">
        <span class="material-symbols-outlined mt-0.5 text-[20px]" aria-hidden="true">error</span>
        <p class="flex-1 pt-0.5 font-medium">{{ session('error') }}</p>
        <button type="button" class="rounded p-0.5 opacity-70 hover:opacity-100" @click="show = false" aria-label="Tutup pesan">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-error/30 bg-error/10 px-4 py-3 text-sm text-error">
        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]" aria-hidden="true">error</span>
        <div class="min-w-0 pt-0.5">
            <p class="font-semibold">Periksa kembali isian berikut:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                @foreach ($errors->all() as $error)
                    <li class="break-words">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
