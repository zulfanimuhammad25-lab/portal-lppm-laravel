@props(['action'])
<form method="POST" action="{{ $action }}" x-data @submit.prevent="if (confirm('Yakin ingin menghapus data ini?')) $el.submit()">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'rounded-md bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700']) }}>Hapus</button>
</form>
