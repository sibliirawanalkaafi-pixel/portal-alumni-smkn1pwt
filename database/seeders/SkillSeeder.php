<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'Laravel', 'category' => 'Pemrograman'],
            ['name' => 'PHP', 'category' => 'Pemrograman'],
            ['name' => 'MySQL', 'category' => 'Basis Data'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend'],
            ['name' => 'JavaScript', 'category' => 'Pemrograman'],
            ['name' => 'MikroTik', 'category' => 'Jaringan'],
            ['name' => 'Linux Server', 'category' => 'Infrastruktur'],
            ['name' => 'Fiber Optik', 'category' => 'Jaringan'],
            ['name' => 'Figma UI/UX', 'category' => 'Desain'],
            ['name' => 'Adobe Illustrator', 'category' => 'Desain'],
            ['name' => 'Accurate Accounting', 'category' => 'Keuangan'],
            ['name' => 'Perpajakan', 'category' => 'Keuangan'],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['slug' => Str::slug($skill['name'])],
                [
                    'name' => $skill['name'],
                    'category' => $skill['category'],
                ]
            );
        }
    }
}
