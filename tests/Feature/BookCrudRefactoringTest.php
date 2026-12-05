<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendBookCreatedNotificationJob;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_book_with_tags_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/books', [
            'category_id' => $category->id,
            'title' => 'Архітектурний курс Laravel',
            'author' => 'Тейлор Отвелл',
            'isbn' => '978-966-03-9001-1',
            'publication_year' => 2025,
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Архітектурний курс Laravel');

        $this->assertDatabaseHas('books', [
            'title' => 'Архітектурний курс Laravel',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('book_tag', 2);
        Queue::assertPushed(SendBookCreatedNotificationJob::class);
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        $webResponse = $this->actingAs($user)->post('/books', [
            'category_id' => $category->id,
            'title' => 'Книга через Web',
            'author' => 'Автор Web',
            'isbn' => '978-966-03-9002-8',
            'publication_year' => 2024,
            'available' => '1',
        ]);

        $webResponse->assertRedirect(route('books.index'));

        Sanctum::actingAs($user);

        $apiResponse = $this->postJson('/api/v1/books', [
            'category_id' => $category->id,
            'title' => 'Книга через API',
            'author' => 'Автор API',
            'isbn' => '978-966-03-9003-5',
            'publication_year' => 2024,
        ]);

        $apiResponse->assertStatus(201);

        $this->assertDatabaseCount('books', 2);
        Queue::assertPushed(SendBookCreatedNotificationJob::class, 2);
    }
}
