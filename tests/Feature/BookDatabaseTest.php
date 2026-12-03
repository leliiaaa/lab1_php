<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_books_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Українська класика']);
        Book::factory()->create([
            'category_id' => $category->id,
            'title' => 'Кобзар',
            'available' => true,
        ]);

        $response = $this->getJson('/books');

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Кобзар'])
            ->assertJsonFragment(['name' => 'Українська класика']);
    }

    public function test_can_create_book_with_category_and_tags_in_database(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $payload = [
            'category_id' => $category->id,
            'title' => 'Місто',
            'author' => 'Валер\'ян Підмогильний',
            'isbn' => '978-966-03-8210-7',
            'publication_year' => 1928,
            'available' => true,
            'tags' => $tags->pluck('id')->toArray(),
        ];

        $response = $this->withHeaders(['X-Reader-Token' => 'reader-kn41-token'])
            ->postJson('/books', $payload);

        $response->assertStatus(201);

        $this->assertDatabaseHas('books', [
            'isbn' => '978-966-03-8210-7',
            'title' => 'Місто',
            'category_id' => $category->id,
        ]);

        $bookId = $response->json('data.id');
        foreach ($tags as $tag) {
            $this->assertDatabaseHas('book_tag', [
                'book_id' => $bookId,
                'tag_id' => $tag->id,
            ]);
        }
    }
}
