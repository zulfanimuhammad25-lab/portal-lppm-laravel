<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Seminar Nasional Riset Terapan 2026', 'Seminar', 'Seminar nasional riset terapan digelar di kampus utama.'],
            ['Workshop Penulisan Proposal Hibah', 'Penelitian', 'Pelatihan penulisan proposal hibah untuk dosen muda.'],
            ['Pengabdian Desa Binaan Dimulai', 'Pengabdian', 'Tim LPPM memulai program pengabdian di desa binaan.'],
            ['Pembukaan Pendaftaran Hibah Internal', 'Penelitian', 'Pendaftaran hibah internal tahun anggaran 2026 resmi dibuka.'],
            ['Evaluasi Program Pengabdian Semester Ganjil', 'Pengabdian', 'LPPM melaksanakan evaluasi capaian program pengabdian.'],
            ['Kolaborasi Riset dengan Mitra Industri', 'Penelitian', 'Penandatanganan kerja sama riset dengan mitra industri.'],
            ['Pelatihan Manajemen Data Penelitian', 'Seminar', 'Pelatihan pengelolaan data penelitian untuk peneliti.'],
            ['Pengumuman Jadwal Monev Internal', 'Umum', 'Jadwal monitoring dan evaluasi internal telah dirilis.'],
            ['Lokakarya Publikasi Jurnal Internasional', 'Seminar', 'Lokakarya peningkatan kualitas publikasi internasional.'],
            ['Program Inkubasi Startup Mahasiswa', 'Pengabdian', 'Inkubasi startup mahasiswa dibuka untuk umum.'],
            ['Bimbingan Teknis Laporan Akhir Hibah', 'Penelitian', 'Bimtek penyusunan laporan akhir hibah penelitian.'],
            ['Festival Inovasi Masyarakat', 'Pengabdian', 'Festival inovasi masyarakat menampilkan hasil pengabdian.'],
        ];

        foreach ($samples as $i => [$title, $category, $excerpt]) {
            News::create([
                'title' => $title,
                'slug' => 'berita-'.($i + 1).'-'.str($title)->slug(),
                'category' => $category,
                'excerpt' => $excerpt,
                'content' => $excerpt."\n\n".'Berita lengkap kegiatan ini diselenggarakan oleh LPPM bersama seluruh program studi mitra.',
                'status' => ContentStatus::Published,
                'published_at' => now()->subDays($i + 1),
            ]);
        }
    }
}
