<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Jadwal Monitoring dan Evaluasi Internal 2026', true, 'Monev internal dilaksanakan pada minggu kedua Februari 2026.'],
            ['Batas Akhir Unggah Laporan Akhir Hibah', true, 'Laporan akhir hibah tahun 2025 diunggah paling lambat 31 Januari 2026.'],
            ['Pembukaan Pendaftaran Hibah 2026', false, 'Pendaftaran hibah penelitian dan pengabdian tahun 2026 dibuka.'],
            ['Peminjaman Laboratorium Riset', false, 'Prosedur peminjaman laboratorium riset terbaru.'],
            ['Pengumuman Penerima Hibah Internal', false, 'Daftar penerima hibah internal telah diumumkan.'],
            ['Reminder Unggah Proposal', false, 'Batas unggah proposal tinggal 7 hari lagi.'],
        ];

        foreach ($samples as $i => [$title, $pinned, $content]) {
            Announcement::create([
                'title' => $title,
                'slug' => 'pengumuman-'.($i + 1).'-'.str($title)->slug(),
                'content' => $content."\n\n".'Silakan menghubungi sekretariat LPPM untuk informasi lebih lanjut.',
                'attachment_url' => 'https://lppm.example.ac.id/lampiran/'.($i + 1),
                'is_pinned' => $pinned,
                'status' => ContentStatus::Published,
                'published_at' => now()->subDays($i + 1),
            ]);
        }
    }
}
