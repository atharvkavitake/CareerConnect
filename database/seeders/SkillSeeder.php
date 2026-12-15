<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Programming Languages
            ['name' => 'Python', 'category' => 'Programming'],
            ['name' => 'Java', 'category' => 'Programming'],
            ['name' => 'C', 'category' => 'Programming'],
            ['name' => 'C++', 'category' => 'Programming'],
            ['name' => 'PHP', 'category' => 'Programming'],
            ['name' => 'JavaScript', 'category' => 'Programming'],

            // Database
            ['name' => 'SQL', 'category' => 'Database'],
            ['name' => 'MySQL', 'category' => 'Database'],
            ['name' => 'MongoDB', 'category' => 'Database'],
            ['name' => 'PostgreSQL', 'category' => 'Database'],

            // AI and Machine Learning
            ['name' => 'Machine Learning', 'category' => 'AI/ML'],
            ['name' => 'Deep Learning', 'category' => 'AI/ML'],
            ['name' => 'Natural Language Processing', 'category' => 'AI/ML'],
            ['name' => 'Computer Vision', 'category' => 'AI/ML'],
            ['name' => 'Data Science', 'category' => 'AI/ML'],

            // Web Development
            ['name' => 'HTML', 'category' => 'Web Development'],
            ['name' => 'CSS', 'category' => 'Web Development'],
            ['name' => 'Laravel', 'category' => 'Web Development'],
            ['name' => 'React', 'category' => 'Web Development'],
            ['name' => 'Bootstrap', 'category' => 'Web Development'],

            // Tools
            ['name' => 'Git', 'category' => 'Tools'],
            ['name' => 'GitHub', 'category' => 'Tools'],
            ['name' => 'Docker', 'category' => 'Tools'],

            // Soft Skills
            ['name' => 'Communication', 'category' => 'Soft Skills'],
            ['name' => 'Teamwork', 'category' => 'Soft Skills'],
            ['name' => 'Leadership', 'category' => 'Soft Skills'],
            ['name' => 'Problem Solving', 'category' => 'Soft Skills'],
            ['name' => 'Time Management', 'category' => 'Soft Skills'],
        ];

        foreach ($skills as $skill) {
            DB::table('skills')->updateOrInsert(
                ['name' => $skill['name']],
                array_merge($skill, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
