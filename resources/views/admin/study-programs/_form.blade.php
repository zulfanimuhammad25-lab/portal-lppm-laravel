<div class="grid gap-4 sm:grid-cols-2">
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Nama Program Studi</span>
        <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $program->slug) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Fakultas</span>
        <input type="text" name="faculty" value="{{ old('faculty', $program->faculty) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Jenjang</span>
        <select name="degree_level" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                <option value="{{ $level }}" @selected(old('degree_level', $program->degree_level) === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Fokus Riset &amp; Pengabdian</span>
        <textarea name="research_focus" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('research_focus', $program->research_focus) }}</textarea>
    </label>
    <label class="block sm:col-span-2">
        <span class="mb-1 block text-sm font-medium">Deskripsi</span>
        <textarea name="description" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
    </label>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active)) class="rounded border-slate-300"> Tampilkan di publik
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.study-programs.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
