<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $links = [
            [
                'platform' => 'GitHub',
                'url' => 'https://github.com/fikkanelhaq',
                'username' => '@fikkanelhaq',
                'order' => 1
            ],
            [
                'platform' => 'LinkedIn',
                'url' => 'https://linkedin.com/in/fikkanelhaq',
                'username' => 'M. Fikkan El Haq',
                'order' => 2
            ],
            [
                'platform' => 'Instagram',
                'url' => 'https://instagram.com/fikkanelhaq',
                'username' => '@fikkanelhaq',
                'order' => 3
            ]
        ];

        foreach ($links as $link) {
            \App\Models\SocialLink::create($link);
        }
    }
}
