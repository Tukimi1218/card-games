<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rare;

class RareTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rares = [
            'C', 'UC', 'R', 'VR', 'SR', 'ZR'
        ];

        foreach ($rares as $rare) {
            Rare::create([
                'name' => $rare
            ]);
        }
    }
}
