<?php

namespace Database\Seeders;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Grant;
use Illuminate\Database\Seeder;

class GrantSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Penelitian Dasar Unggulan Perguruan Tinggi', GrantCategory::Penelitian, 'Penelitian Dasar', 'Kemendikbudristek', 85_000_000, GrantStatus::Open, 2026, '+14 days'],
            ['Penelitian Terapan Kolaborasi', GrantCategory::Penelitian, 'Penelitian Terapan', 'DRTPM', 150_000_000, GrantStatus::Open, 2026, '+21 days'],
            ['Penelitian Kompetitif Nasional', GrantCategory::Penelitian, 'Penelitian Kompetitif', 'Kemendikbudristek', 120_000_000, GrantStatus::Open, 2026, '+30 days'],
            ['Penelitian untuk Mahasiswa', GrantCategory::Penelitian, 'Penelitian Dasar', 'Internal LPPM', 15_000_000, GrantStatus::Upcoming, 2026, '+45 days'],
            ['Hibah Inovasi dan Hilirisasi Riset', GrantCategory::Penelitian, 'Penelitian Terapan', 'Internal LPPM', 75_000_000, GrantStatus::Closed, 2026, '-10 days'],
            ['Riset Dosen Muda', GrantCategory::Penelitian, 'Penelitian Dasar', 'Internal LPPM', 25_000_000, GrantStatus::Draft, 2026, '+60 days'],
            ['PKM Reguler Desa Binaan', GrantCategory::Pengabdian, 'PKM Reguler', 'Kemendikbudristek', 50_000_000, GrantStatus::Open, 2026, '+18 days'],
            ['PKM Kemitraan Masyarakat', GrantCategory::Pengabdian, 'PKM Kemitraan', 'DRTPM', 90_000_000, GrantStatus::Open, 2026, '+25 days'],
            ['PKM Teknologi Tepat Guna', GrantCategory::Pengabdian, 'PKM Reguler', 'Internal LPPM', 20_000_000, GrantStatus::Upcoming, 2026, '+40 days'],
            ['Pengabdian Berbasis Riset', GrantCategory::Pengabdian, 'PKM Kemitraan', 'DRTPM', 100_000_000, GrantStatus::Closed, 2025, '-30 days'],
            ['Kuliah Kerja Nyata Tematik', GrantCategory::Pengabdian, 'KKN Tematik', 'Internal LPPM', 12_000_000, GrantStatus::Closed, 2025, '-60 days'],
            ['Penguatan UMKM Lokal', GrantCategory::Pengabdian, 'PKM Reguler', 'Internal LPPM', 30_000_000, GrantStatus::Open, 2025, '+7 days'],
        ];

        foreach ($samples as $i => [$title, $category, $scheme, $source, $budget, $status, $year, $deadline]) {
            $deadlineDate = date('Y-m-d', strtotime($deadline));
            $openDate = date('Y-m-d', strtotime($deadlineDate.' -30 days'));

            Grant::create([
                'title' => $title,
                'slug' => 'hibah-'.($i + 1).'-'.str($title)->slug(),
                'category' => $category,
                'scheme' => $scheme,
                'funding_source' => $source,
                'budget_max' => $budget,
                'fiscal_year' => $year,
                'open_date' => $openDate,
                'deadline_date' => $deadlineDate,
                'status' => $status,
                'summary' => 'Informasi lengkap skema '.$scheme.' dari '.$source.' untuk tahun anggaran '.$year.'.',
                'description' => "Skema {$scheme} ini terbuka bagi dosen dan peneliti di lingkungan perguruan tinggi.\n\nPersyaratan:\n1. Pengusul berstatus dosen tetap.\n2. Anggota maksimal 3 orang.\n3. Proposal diunggah sebelum batas waktu.\n\nJadwal:\n- Pendaftaran: {$openDate}\n- Batas akhir: {$deadlineDate}",
                'guideline_url' => 'https://lppm.example.ac.id/panduan/'.($i + 1),
            ]);
        }
    }
}
