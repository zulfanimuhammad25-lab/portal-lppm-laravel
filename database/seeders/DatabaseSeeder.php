<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin LPPM',
            'email' => 'admin@lppm.test',
            'password' => 'password',
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Editor LPPM',
            'email' => 'editor@lppm.test',
            'password' => 'password',
            'role' => UserRole::Editor,
            'is_active' => true,
        ]);

        $this->call([
            GrantSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            FacilitySeeder::class,
            StudyProgramSeeder::class,
            InstitutionProfileSeeder::class,
        ]);
    }
}
