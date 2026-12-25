<div class="grid gap-4 sm:grid-cols-2">
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Nama</span>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Email</span>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</span>
        <input type="password" name="password" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" @required(! $user->exists)>
    </label>
    <label class="block">
        <span class="mb-1 block text-sm font-medium">Role</span>
        <select name="role" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
            @foreach (['admin', 'editor'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role?->value ?? $user->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </label>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-slate-300"> Akun aktif
    </label>
</div>
<div class="mt-5 flex gap-3">
    <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Simpan</button>
    <a href="{{ route('admin.users.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
</div>
