<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Laboratorium Komputasi Cerdas', 'Laboratorium', 'Gedung A Lt. 2', 'Laboratorium dengan fasilitas GPU untuk riset kecerdasan buatan.'],
            ['Laboratorium Teknologi Pangan', 'Laboratorium', 'Gedung B Lt. 1', 'Laboratorium pengujian mutu dan pengolahan pangan.'],
            ['Pusat Studi Energi Terbarukan', 'Pusat Studi', 'Gedung C Lt. 3', 'Pusat pengembangan riset energi surya dan biomassa.'],
            ['Pusat Studi Pemberdayaan Masyarakat', 'Pusat Studi', 'Gedung D Lt. 1', 'Pusat pendampingan program pengabdian masyarakat.'],
            ['Inkubator Bisnis Mahasiswa', 'Inkubator', 'Gedung Inkubasi', 'Ruang kerja bersama dan pendampingan startup mahasiswa.'],
            ['Laboratorium Penginderaan Jauh', 'Laboratorium', 'Gedung A Lt. 4', 'Pengolahan citra satelit dan analisis geospasial.'],
            ['Ruang Diskusi Kolaboratif', 'Fasilitas Pendukung', 'Perpustakaan Lt. 2', 'Ruang diskusi tim riset dengan perangkat presentasi.'],
            ['Kebun Percobaan', 'Fasilitas Pendukung', 'Area Belakang Kampus', 'Lahan percobaan pertanian dan biologi terapan.'],
            ['Pusat Layanan Kekayaan Intelektual', 'Pusat Studi', 'Gedung D Lt. 2', 'Pendampingan pendaftaran paten dan hak cipta.'],
            ['Laboratorium Material Maju', 'Laboratorium', 'Gedung B Lt. 3', 'Karakterisasi material dan pengujian mekanik.'],
        ];

        foreach ($samples as $i => [$name, $category, $location, $description]) {
            Facility::create([
                'name' => $name,
                'slug' => 'fasilitas-'.($i + 1).'-'.str($name)->slug(),
                'category' => $category,
                'location' => $location,
                'description' => $description,
                'is_active' => true,
            ]);
        }
    }
}
