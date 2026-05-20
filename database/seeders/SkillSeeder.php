<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skill::create([
            'name' => 'Laravel',
            'level' => 5,
            'description' => 'Framework PHP modern dengan ekosistem lengkap.',
        ]);

        Skill::create([
            'name' => 'Bootstrap',
            'level' => 4,
            'description' => 'CSS framework responsif untuk UI cepat.',
        ]);

        Skill::create([
            'name' => 'Vue.js',
            'level' => 3,
            'description' => 'Frontend reactive yang ringan.',
        ]);
    }
}
?>
