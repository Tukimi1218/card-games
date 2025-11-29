<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'クリーチャー', '呪文', '進化クリーチャー', '究極進化クリーチャー', 'ツインパクト', 'サイキック', 'ドラグハート', 'フィールド', '城', 'クロスギア', 'エグザイル・クリーチャー', 'GR', 'オーラ', 'タマシード', 'その他'
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}
