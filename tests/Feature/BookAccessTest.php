<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BookAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('book.access')->post('/_test-book-access', function () {
            return response()->json(['status' => 'ok'], 201);
        });
    }

    public function test_request_without_reader_token_is_blocked_by_middleware(): void
    {
        $response = $this->postJson('/_test-book-access');

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_reader_token_passes_middleware(): void
    {
        $response = $this->withHeaders(['X-Reader-Token' => 'reader-kn41-token'])
            ->postJson('/_test-book-access');

        $response->assertStatus(201);
        $response->assertHeader('X-BookSwap-Policy', 'Verified');
    }
}
