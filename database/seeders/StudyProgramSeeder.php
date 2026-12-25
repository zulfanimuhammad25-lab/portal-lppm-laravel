<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Informatika', 'Fakultas Teknik', 'S1', 'Kecerdasan buatan, rekayasa perangkat lunak, dan keamanan siber.'],
            ['Teknik Elektro', 'Fakultas Teknik', 'S1', 'Energi terbarukan, sistem kendali, dan telekomunikasi.'],
            ['Teknik Sipil', 'Fakultas Teknik', 'S1', 'Infrastruktur berkelanjutan dan manajemen konstruksi.'],
            ['Agribisnis', 'Fakultas Pertanian', 'S1', 'Pemberdayaan petani dan rantai pasok pangan.'],
            ['Manajemen', 'Fakultas Ekonomi dan Bisnis', 'S2', 'Kewirausahaan sosial dan pengembangan UMKM.'],
            ['Pendidikan Guru Sekolah Dasar', 'Fakultas Keguruan dan Ilmu Pendidikan', 'S1', 'Literasi, numerasi, dan pendidikan inklusif.'],
            ['Teknologi Rekayasa Komputer', 'Sekolah Vokasi', 'D4', 'Internet of Things dan otomasi industri.'],
            ['Kesehatan Masyarakat', 'Fakultas Kesehatan', 'S1', 'Promosi kesehatan dan epidemiologi berbasis komunitas.'],
        ];

        foreach ($samples as $i => [$name, $faculty, $degree, $focus]) {
            StudyProgram::create([
                'name' => $name,
                'slug' => 'prodi-'.($i + 1).'-'.str($name)->slug(),
                'faculty' => $faculty,
                'degree_level' => $degree,
                'research_focus' => $focus,
                'description' => 'Program studi '.$name.' mendukung riset dan pengabdian LPPM.',
                'is_active' => true,
            ]);
        }
    }
}
