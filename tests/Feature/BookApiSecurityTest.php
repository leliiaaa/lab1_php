<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_book_via_api(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/v1/books', [
            'category_id' => $category->id,
            'title' => 'Тестова книга',
            'author' => 'Автор Тест',
            'isbn' => '978-966-03-9999-1',
            'publication_year' => 2024,
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_and_owner_can_update_book_via_api(): void
    {
        $owner = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($owner);

        $createResponse = $this->postJson('/api/v1/books', [
            'category_id' => $category->id,
            'title' => 'Власна книга',
            'author' => 'Власник Тест',
            'isbn' => '978-966-03-9999-2',
            'publication_year' => 2025,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'Власна книга')
            ->assertJsonPath('data.owner_id', $owner->id);

        $bookId = $createResponse->json('data.id');

        $this->putJson("/api/v1/books/{$bookId}", [
            'title' => 'Оновлена власна книга',
        ])->assertStatus(200)
            ->assertJsonPath('data.title', 'Оновлена власна книга');
    }

    public function test_user_cannot_delete_another_users_book_via_api(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/v1/books/{$book->id}")
            ->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $this->get('/books/create')
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_book_via_web(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($intruder)
            ->get("/books/{$book->id}/edit")
            ->assertStatus(403);
    }
}
