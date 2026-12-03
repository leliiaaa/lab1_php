<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_reader_token_is_blocked_by_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/books', [
            'category_id' => $category->id,
            'title' => 'Місто',
            'author' => 'Валер\'ян Підмогильний',
            'isbn' => '978-966-03-8210-7',
            'publication_year' => 1928,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_reader_token_passes_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->withHeaders([
            'X-Reader-Token' => 'reader-kn41-token',
        ])->postJson('/books', [
            'category_id' => $category->id,
            'title' => 'Місто',
            'author' => 'Валер\'ян Підмогильний',
            'isbn' => '978-966-03-8210-7',
            'publication_year' => 1928,
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-BookSwap-Policy', 'Verified');
    }
}
