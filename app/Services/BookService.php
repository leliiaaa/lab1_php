<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendBookCreatedNotificationJob;
use App\Models\Book;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BookService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Book::with(['category', 'tags', 'user'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createBook(array $data, User $author): Book
    {
        $book = DB::transaction(function () use ($data, $author): Book {
            $book = Book::create([
                'category_id' => $data['category_id'],
                'user_id' => $author->id,
                'title' => $data['title'],
                'author' => $data['author'],
                'isbn' => $data['isbn'],
                'publication_year' => $data['publication_year'],
                'available' => (bool) ($data['available'] ?? true),
            ]);

            if (array_key_exists('tags', $data)) {
                $book->tags()->sync($data['tags'] ?? []);
            }

            return $book->load(['category', 'tags', 'user']);
        });

        SendBookCreatedNotificationJob::dispatch($book);

        return $book;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateBook(Book $book, array $data): Book
    {
        return DB::transaction(function () use ($book, $data): Book {
            $payload = [];

            foreach (['category_id', 'title', 'author', 'isbn', 'publication_year', 'available'] as $field) {
                if (array_key_exists($field, $data)) {
                    $payload[$field] = $field === 'available'
                        ? (bool) $data[$field]
                        : $data[$field];
                }
            }

            if ($payload !== []) {
                $book->update($payload);
            }

            if (array_key_exists('tags', $data)) {
                $book->tags()->sync($data['tags'] ?? []);
            }

            return $book->load(['category', 'tags', 'user']);
        });
    }

    public function deleteBook(Book $book): void
    {
        DB::transaction(function () use ($book): void {
            $book->tags()->detach();
            $book->delete();
        });
    }

    public function calculateDiscountedPrice(float $price, float $discountPercent): float
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Відсоток знижки має бути в межах від 0 до 100.');
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
