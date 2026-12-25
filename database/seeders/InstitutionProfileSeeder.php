<?php

namespace Database\Seeders;

use App\Models\InstitutionProfile;
use Illuminate\Database\Seeder;

class InstitutionProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            ['hero_title', 'Hero Title', 'Pusat Riset dan Pengabdian Masyarakat untuk Kemajuan Bangsa'],
            ['hero_subtitle', 'Hero Subtitle', 'LPPM memfasilitasi dosen, peneliti, dan mahasiswa dalam mengembangkan penelitian serta program pengabdian yang berdampak.'],
            ['chair_name', 'Nama Ketua LPPM', 'Dr. Nama Ketua LPPM, M.Kom.'],
            ['chair_message', 'Sambutan Ketua LPPM', 'Selamat datang di portal LPPM. Kami berkomitmen mendorong budaya riset dan pengabdian yang kolaboratif serta bermanfaat bagi masyarakat.'],
            ['chair_photo', 'Foto Ketua LPPM', null],
            ['vision', 'Visi', 'Menjadi lembaga penelitian dan pengabdian yang unggul, inovatif, dan berdaya saing nasional.'],
            ['mission', 'Misi', "1. Memfasilitasi penelitian berkualitas dan berdampak.\n2. Mengembangkan pengabdian masyarakat berbasis riset.\n3. Memperkuat kemitraan dengan pemerintah dan industri."],
            ['footer_address', 'Alamat Kantor', 'Jl. Pendidikan No. 1, Kampus Utama'],
            ['footer_email', 'Email Kontak', 'lppm@example.ac.id'],
            ['footer_phone', 'Telepon Kontak', '(021) 123-4567'],
            ['footer_hours', 'Jam Layanan', 'Senin - Jumat, 08.00 - 16.00 WIB'],
        ];

        foreach ($profiles as [$key, $label, $value]) {
            InstitutionProfile::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'value' => $value]
            );
        }
    }
}
