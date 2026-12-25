@php
    $footer = \App\Models\InstitutionProfile::whereIn('key', ['footer_address', 'footer_email', 'footer_phone', 'footer_hours'])->pluck('value', 'key');
@endphp

<footer class="bg-primary pb-6 pt-12 text-on-primary sm:pb-8 sm:pt-16">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
        <div class="grid grid-cols-1 gap-8 border-b border-on-primary/20 pb-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
            <div class="flex flex-col gap-3">
                <span class="font-title text-base font-semibold text-on-primary">LPPM Universitas</span>
                <p class="max-w-xs text-sm leading-relaxed text-primary-container">
                    Lembaga Penelitian dan Pengabdian kepada Masyarakat. Membangun ekosistem riset unggul dan pengabdian berdampak.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <span class="font-title text-base font-semibold text-on-primary">Tautan Cepat</span>
                <ul class="flex flex-col gap-2 text-sm text-primary-container">
                    <li><a href="{{ route('home') }}" class="hover:text-on-primary hover:underline">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-on-primary hover:underline">Profil &amp; Sambutan</a></li>
                    <li><a href="{{ route('profile') }}#visi-misi" class="hover:text-on-primary hover:underline">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-on-primary hover:underline">Berita &amp; Pengumuman</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3">
                <span class="font-title text-base font-semibold text-on-primary">Layanan Hibah</span>
                <ul class="flex flex-col gap-2 text-sm text-primary-container">
                    <li><a href="{{ route('grants.index') }}" class="hover:text-on-primary hover:underline">Info Hibah Penelitian</a></li>
                    <li><a href="{{ route('grants.index', ['category' => 'pengabdian']) }}" class="hover:text-on-primary hover:underline">Program Pengabdian</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-on-primary hover:underline">Direktori Prodi Mitra</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-on-primary hover:underline">Fasilitas &amp; Pusat Studi</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-2.5">
                <span class="font-title text-base font-semibold text-on-primary">Kontak &amp; Alamat</span>
                <p class="break-words text-sm leading-relaxed text-primary-container">{{ $footer['footer_address'] ?? 'Gedung Rektorat Lt. 3, Jl. Pendidikan No. 12, Kota Akademik 55281' }}</p>
                <p class="break-words text-sm text-primary-container">Email: {{ $footer['footer_email'] ?? 'lppm@universitas.ac.id' }}</p>
                @if (! empty($footer['footer_phone']))
                    <p class="break-words text-sm text-primary-container">Telp: {{ $footer['footer_phone'] }}</p>
                @endif
                @if (! empty($footer['footer_hours']))
                    <p class="text-sm text-primary-container">{{ $footer['footer_hours'] }}</p>
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-2 pt-6 text-sm text-primary-container sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} LPPM Universitas. Seluruh hak cipta dilindungi.</span>
            <span>Tata Kelola Riset &amp; Pengabdian Terpadu</span>
        </div>
    </div>
</footer>
