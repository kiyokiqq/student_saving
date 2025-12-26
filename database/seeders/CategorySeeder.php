<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Їжа',
                'slug' => 'yizha',
                'description' => 'Поради, як економити на їжі для студентів',
            ],
            [
                'name' => 'Оренда',
                'slug' => 'orenda',
                'description' => 'Економія на житлі для студентів',
            ],
            [
                'name' => 'Транспорт',
                'slug' => 'transport',
                'description' => 'Як заощаджувати на пересування',
            ],
            [
                'name' => 'Навчання',
                'slug' => 'navchannya',
                'description' => 'Книги, курси та матеріали для навчання',
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
