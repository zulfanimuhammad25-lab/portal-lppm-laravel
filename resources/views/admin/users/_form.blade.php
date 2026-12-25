@php
    $isEdit = isset($user) && $user->exists;
    $input = 'w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20';
    $label = 'font-label text-xs font-semibold text-on-surface';
@endphp

<div class="flex flex-col gap-6">
    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Informasi Akun</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Nama, email, dan kata sandi untuk masuk panel admin.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Nama <span class="text-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Nama lengkap" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Email <span class="text-error">*</span></span>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@universitas.ac.id" class="{{ $input }}">
            </label>
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="{{ $label }}">Kata Sandi @if ($isEdit)<span class="font-normal text-on-surface-variant">(kosongkan jika tidak diubah)</span>@else<span class="text-error">*</span>@endif</span>
                <input type="password" name="password" @required(! $isEdit) placeholder="{{ $isEdit ? 'Biarkan kosong untuk mempertahankan' : 'Minimal 8 karakter' }}" class="{{ $input }}">
            </label>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <div class="border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-semibold text-primary">Peran & Status</h2>
            <p class="mt-0.5 text-xs text-on-surface-variant">Admin memiliki akses penuh; editor hanya mengelola konten.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Peran <span class="text-error">*</span></span>
                <select name="role" class="{{ $input }}">
                    @foreach (['admin', 'editor'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->role?->value ?? $user->role) === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-on-surface-variant">Peran menentukan menu dan modul yang dapat diakses.</span>
            </label>
            <label class="flex items-center gap-2 font-label text-xs font-semibold text-on-surface">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="h-4 w-4 rounded border-outline-variant text-secondary focus:ring-secondary/20">
                Akun aktif (dapat masuk)
            </label>
        </div>
    </section>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition hover:bg-surface-secondary">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary transition hover:opacity-90">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
    </button>
</div>
