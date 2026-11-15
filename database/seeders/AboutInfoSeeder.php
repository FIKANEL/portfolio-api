<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\AboutInfo::create([
            'full_name' => 'M. Fikkan El Haq',
            'tagline' => 'Mahasiswa D4 Manajemen Informatika',
            'university' => 'Universitas Negeri Surabaya',
            'program_studi' => 'D4 Manajemen Informatika',
            'description' => 'Saya adalah mahasiswa program D4 Manajemen Informatika di Universitas Negeri Surabaya (UNESA). Saya memiliki ketertarikan yang besar di bidang pengembangan web, desain sistem informasi, dan teknologi digital. Saya selalu berusaha mengasah kemampuan pemrograman, baik di sisi frontend maupun backend, untuk menciptakan solusi yang efektif dan efisien.',
            'location' => 'Surabaya, Jawa Timur',
            'focus' => 'Web Development & IT Solutions',
            'hero_greeting' => 'Halo, saya',
            'hero_subtitle' => 'Membangun solusi digital yang inovatif melalui kode dan kreativitas.',
            'email' => 'fikkan@example.com',
            'profile_image' => '/images/profile.jpg',
        ]);
    }
}
