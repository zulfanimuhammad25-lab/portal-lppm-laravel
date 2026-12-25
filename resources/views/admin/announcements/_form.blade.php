<div class="grid gap-4 sm:grid-cols-2">
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Judul</span>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $announcement->slug) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Status</span>
        <select name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach (['draft', 'published'] as $status)
                <option value="{{ $status }}" @selected(old('status', $announcement->status?->value ?? $announcement->status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tanggal Terbit (opsional)</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Tautan Lampiran (opsional)</span>
        <input type="url" name="attachment_url" value="{{ old('attachment_url', $announcement->attachment_url) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="hidden" name="is_pinned" value="0">
        <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned)) class="rounded border-slate-300"> Tandai sebagai Pinned
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Isi Pengumuman</span>
        <textarea name="content" rows="7" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('content', $announcement->content) }}</textarea>
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
