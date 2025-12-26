<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Беремо категорії з бази
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->info('Спочатку потрібно створити категорії через CategorySeeder');
            return;
        }

        // Додаємо тестові статті
        Post::create([
            'category_id' => $categories->where('slug', 'yizha')->first()->id,
            'title' => 'Як економити на їжі студенту',
            'slug' => 'yak-ekonomyty-na-yizhi-studentu',
            'excerpt' => 'Прості способи економити на харчуванні без стресу',
            'content' => '<p>Порада 1: купувати сезонні продукти.</p>
                          <p>Порада 2: планувати меню на тиждень.</p>
                          <p>Порада 3: використовувати студентські знижки та акції.</p>',
            'is_published' => true,
            'published_at' => Carbon::now(),
        ]);

        Post::create([
            'category_id' => $categories->where('slug', 'orenda')->first()->id,
            'title' => 'Економія на житлі для студентів',
            'slug' => 'ekonomiya-na-zhytli-studenty',
            'excerpt' => 'Як зменшити витрати на оренду та комунальні послуги',
            'content' => '<p>Порада 1: ділити квартиру з іншими студентами.</p>
                          <p>Порада 2: шукати пропозиції через університетські групи.</p>
                          <p>Порада 3: економити на комунальних платежах.</p>',
            'is_published' => true,
            'published_at' => Carbon::now(),
        ]);

        Post::create([
            'category_id' => $categories->where('slug', 'transport')->first()->id,
            'title' => 'Як заощаджувати на транспорті',
            'slug' => 'yak-zaoshchadzhuvaty-na-transporti',
            'excerpt' => 'Поради для студентів щодо економії на поїздках',
            'content' => '<p>Порада 1: купувати студентський проїзний.</p>
                          <p>Порада 2: користуватися велосипедом або пішки.</p>
                          <p>Порада 3: обирати каршерінг та спільні поїздки.</p>',
            'is_published' => true,
            'published_at' => Carbon::now(),
        ]);

        Post::create([
            'category_id' => $categories->where('slug', 'navchannya')->first()->id,
            'title' => 'Економія на навчанні та матеріалах',
            'slug' => 'ekonomiya-na-navchanni',
            'excerpt' => 'Як купувати книги та курси дешевше або безкоштовно',
            'content' => '<p>Порада 1: використовувати бібліотеки та відкриті ресурси.</p>
                          <p>Порада 2: купувати підручники з рук.</p>
                          <p>Порада 3: шукати безкоштовні онлайн-курси.</p>',
            'is_published' => true,
            'published_at' => Carbon::now(),
        ]);
    }
}
