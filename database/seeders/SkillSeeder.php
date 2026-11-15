<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'HTML & CSS', 'icon' => '🌐', 'level' => 90, 'order' => 1],
            ['name' => 'JavaScript', 'icon' => '⚡', 'level' => 80, 'order' => 2],
            ['name' => 'PHP & Laravel', 'icon' => '🐘', 'level' => 85, 'order' => 3],
            ['name' => 'Database MySQL', 'icon' => '🗄️', 'level' => 80, 'order' => 4],
            ['name' => 'Flutter / Dart', 'icon' => '📱', 'level' => 75, 'order' => 5],
            ['name' => 'Python', 'icon' => '🐍', 'level' => 70, 'order' => 6],
            ['name' => 'Git & GitHub', 'icon' => '🔧', 'level' => 85, 'order' => 7],
            ['name' => 'UI/UX Design', 'icon' => '🎨', 'level' => 75, 'order' => 8],
        ];

        foreach ($skills as $skill) {
            \App\Models\Skill::create($skill);
        }
    }
}
