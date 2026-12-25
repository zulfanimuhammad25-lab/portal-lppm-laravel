@php
    $footer = \App\Models\InstitutionProfile::whereIn('key', ['footer_address', 'footer_email', 'footer_phone', 'footer_hours'])->pluck('value', 'key');
@endphp
<footer class="mt-12 border-t border-slate-200 bg-slate-900 text-slate-300">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm sm:grid-cols-2 lg:grid-cols-3">
        <div>
            <p class="mb-2 font-semibold text-white">LPPM</p>
            <p>{{ $footer['footer_address'] ?? '-' }}</p>
        </div>
        <div>
            <p class="mb-2 font-semibold text-white">Kontak</p>
            <p>{{ $footer['footer_email'] ?? '-' }}</p>
            <p>{{ $footer['footer_phone'] ?? '-' }}</p>
        </div>
        <div>
            <p class="mb-2 font-semibold text-white">Jam Layanan</p>
            <p>{{ $footer['footer_hours'] ?? '-' }}</p>
        </div>
    </div>
    <div class="border-t border-slate-800 px-4 py-4 text-center text-xs text-slate-400">&copy; {{ date('Y') }} LPPM. Seluruh hak cipta dilindungi.</div>
</footer>
