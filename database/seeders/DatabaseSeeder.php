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
        $tags = Tag::factory()->count(10)->create();

        Category::factory()
            ->count(5)
            ->has(
                Book::factory()
                    ->count(8)
                    ->hasAttached($tags->random(2))
            )
            ->create();
    }
}
