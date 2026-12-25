@props(['action', 'name' => 'data ini', 'label' => 'Hapus'])
<button type="button"
        @click="$dispatch('open-delete', { action: @js($action), name: @js($name) })"
        {{ $attributes->merge(['class' => 'inline-flex h-8 w-8 items-center justify-center rounded-lg text-error transition-colors hover:bg-error/10']) }}
        aria-label="{{ $label }}" title="{{ $label }}">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
</button>
