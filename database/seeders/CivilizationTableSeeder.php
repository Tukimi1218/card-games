<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Civilization;

class CivilizationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $civilizations = [
            '光', '水', '闇', '火', '自然', '無色'
        ];

        foreach ($civilizations as $civilization) {
            Civilization::create([
                'name' => $civilization
            ]);
        }
    }
}
