<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Website Portofolio',
                'description' => 'Website portofolio pribadi yang dibangun menggunakan Hugo CMS dengan desain modern dan responsif.',
                'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'emoji' => '🌐',
                'tags' => ['Hugo', 'HTML', 'CSS', 'JavaScript'],
                'order' => 1,
            ],
            [
                'title' => 'Aplikasi Mobile',
                'description' => 'Aplikasi mobile berbasis Flutter untuk otomatisasi dan manajemen tugas sehari-hari.',
                'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'emoji' => '📱',
                'tags' => ['Flutter', 'Dart', 'SQLite'],
                'order' => 2,
            ],
            [
                'title' => 'Sistem Informasi Manajemen',
                'description' => 'Sistem informasi berbasis web dengan Laravel untuk mengelola data akademik secara efisien.',
                'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'emoji' => '🗄️',
                'tags' => ['Laravel', 'PHP', 'MySQL'],
                'order' => 3,
            ],
            [
                'title' => 'RESTful API',
                'description' => 'API backend menggunakan Laravel untuk sistem CRUD dengan autentikasi dan dokumentasi lengkap.',
                'gradient' => 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'emoji' => '🔗',
                'tags' => ['REST API', 'Laravel', 'Postman'],
                'order' => 4,
            ]
        ];

        foreach ($projects as $project) {
            \App\Models\Project::create($project);
        }
    }
}
