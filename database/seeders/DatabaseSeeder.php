<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Українська класика', 'slug' => 'ukrainian-classics', 'description' => 'Класичні твори української літератури'],
            ['name' => 'Фентезі', 'slug' => 'fantasy', 'description' => 'Магічні світи, пригоди та епічні саги'],
            ['name' => 'Сучасна проза', 'slug' => 'contemporary-fiction', 'description' => 'Сучасні романи українських та зарубіжних авторів'],
            ['name' => 'Детективи та трилери', 'slug' => 'detective-thriller', 'description' => 'Заплутані розслідування й напружені сюжети'],
            ['name' => 'Нон-фікшн', 'slug' => 'non-fiction', 'description' => 'Психологія, історія та саморозвиток'],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $item) {
            return [$item['slug'] => Category::create($item)];
        });

        $tagsData = [
            ['name' => 'Бестселер', 'slug' => 'bestseller'],
            ['name' => 'Топ обмінів', 'slug' => 'top-swap'],
            ['name' => 'Новинка', 'slug' => 'new-arrival'],
            ['name' => 'Тверда обкладинка', 'slug' => 'hardcover'],
            ['name' => 'Ідеальний стан', 'slug' => 'mint-condition'],
            ['name' => 'Українське видання', 'slug' => 'ukrainian-edition'],
            ['name' => 'Романтика', 'slug' => 'romance'],
            ['name' => 'Екранізовано', 'slug' => 'adapted'],
        ];

        $tags = collect($tagsData)->mapWithKeys(function (array $item) {
            return [$item['slug'] => Tag::create($item)];
        });

        $booksData = [
            ['category' => 'ukrainian-classics', 'title' => 'Місто', 'author' => 'Валер\'ян Підмогильний', 'isbn' => '978-966-03-8210-1', 'publication_year' => 1928, 'available' => true, 'tags' => ['bestseller', 'ukrainian-edition', 'hardcover']],
            ['category' => 'ukrainian-classics', 'title' => 'Тигролови', 'author' => 'Іван Багряний', 'isbn' => '978-966-03-8211-8', 'publication_year' => 1944, 'available' => true, 'tags' => ['top-swap', 'ukrainian-edition']],
            ['category' => 'ukrainian-classics', 'title' => 'Кобзар', 'author' => 'Тарас Шевченко', 'isbn' => '978-966-03-8212-5', 'publication_year' => 1840, 'available' => true, 'tags' => ['hardcover', 'ukrainian-edition']],
            ['category' => 'ukrainian-classics', 'title' => 'Тіні забутих предків', 'author' => 'Михайло Коцюбинський', 'isbn' => '978-966-03-8213-2', 'publication_year' => 1911, 'available' => false, 'tags' => ['adapted', 'ukrainian-edition']],
            ['category' => 'fantasy', 'title' => 'Із крові й попелу', 'author' => 'Дженніфер Арментраут', 'isbn' => '978-617-12-9401-1', 'publication_year' => 2020, 'available' => true, 'tags' => ['bestseller', 'romance', 'top-swap']],
            ['category' => 'fantasy', 'title' => 'Відьмак. Останнє бажання', 'author' => 'Анджей Сапковський', 'isbn' => '978-617-12-9402-8', 'publication_year' => 1993, 'available' => true, 'tags' => ['bestseller', 'adapted', 'hardcover']],
            ['category' => 'fantasy', 'title' => 'Двір шипів і троянд', 'author' => 'Сара Дж. Маас', 'isbn' => '978-617-12-9403-5', 'publication_year' => 2015, 'available' => true, 'tags' => ['romance', 'top-swap']],
            ['category' => 'fantasy', 'title' => 'Шістка воронів', 'author' => 'Лі Бардуґо', 'isbn' => '978-617-12-9404-2', 'publication_year' => 2015, 'available' => false, 'tags' => ['bestseller', 'adapted']],
            ['category' => 'contemporary-fiction', 'title' => 'Захопити 13', 'author' => 'Хлоя Волш', 'isbn' => '978-617-54-8101-4', 'publication_year' => 2018, 'available' => true, 'tags' => ['romance', 'new-arrival', 'mint-condition']],
            ['category' => 'contemporary-fiction', 'title' => 'У пошуках Попелюшки', 'author' => 'Коллін Гувер', 'isbn' => '978-617-54-8102-1', 'publication_year' => 2013, 'available' => true, 'tags' => ['romance', 'bestseller']],
            ['category' => 'contemporary-fiction', 'title' => 'Я бачу, вас цікавить пітьма', 'author' => 'Ілларіон Павлюк', 'isbn' => '978-617-54-8103-8', 'publication_year' => 2020, 'available' => true, 'tags' => ['bestseller', 'ukrainian-edition', 'top-swap']],
            ['category' => 'detective-thriller', 'title' => 'Хірург', 'author' => 'Тесс Ґеррітсен', 'isbn' => '978-617-12-7701-4', 'publication_year' => 2001, 'available' => true, 'tags' => ['bestseller', 'hardcover']],
            ['category' => 'detective-thriller', 'title' => 'Мовчазна пацієнтка', 'author' => 'Алекс Майклідіс', 'isbn' => '978-617-12-7702-1', 'publication_year' => 2019, 'available' => true, 'tags' => ['top-swap', 'mint-condition']],
            ['category' => 'non-fiction', 'title' => 'Атомні звички', 'author' => 'Джеймс Клір', 'isbn' => '978-617-75-4301-7', 'publication_year' => 2018, 'available' => true, 'tags' => ['bestseller', 'hardcover']],
            ['category' => 'non-fiction', 'title' => 'Фактор Черчилля', 'author' => 'Борис Джонсон', 'isbn' => '978-617-75-4302-4', 'publication_year' => 2014, 'available' => false, 'tags' => ['hardcover', 'mint-condition']],
        ];

        foreach ($booksData as $data) {
            $book = Book::create([
                'category_id' => $categories[$data['category']]->id,
                'title' => $data['title'],
                'author' => $data['author'],
                'isbn' => $data['isbn'],
                'publication_year' => $data['publication_year'],
                'available' => $data['available'],
            ]);

            $tagIds = collect($data['tags'])->map(fn (string $slug) => $tags[$slug]->id)->all();
            $book->tags()->attach($tagIds);
        }
    }
}
