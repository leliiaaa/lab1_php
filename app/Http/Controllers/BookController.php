<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * @var array<int, array<string, mixed>>
     */
    private array $books = [
        [
            'id' => 1,
            'title' => 'Кобзар',
            'author' => 'Тарас Шевченко',
            'isbn' => '978-966-01-0589-8',
            'publication_year' => 1840,
            'available' => true,
        ],
        [
            'id' => 2,
            'title' => 'Тигролови',
            'author' => 'Іван Багряний',
            'isbn' => '978-966-03-7812-4',
            'publication_year' => 1944,
            'available' => true,
        ],
        [
            'id' => 3,
            'title' => 'Тіні забутих предків',
            'author' => 'Михайло Коцюбинський',
            'isbn' => '978-617-12-4510-2',
            'publication_year' => 1911,
            'available' => false,
        ],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->books,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'author' => ['required', 'string', 'min:2', 'max:255'],
            'isbn' => ['required', 'string', 'min:10', 'max:20'],
            'publication_year' => ['required', 'integer', 'min:1450', 'max:2026'],
        ]);

        $newBook = [
            'id' => count($this->books) + 1,
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'],
            'publication_year' => (int) $validated['publication_year'],
            'available' => true,
        ];

        $this->books[] = $newBook;

        return response()->json([
            'status' => 'created',
            'data' => $newBook,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $bookId = (int) $id;

        foreach ($this->books as $book) {
            if ($book['id'] === $bookId) {
                return response()->json([
                    'status' => 'success',
                    'data' => $book,
                ], 200);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Книгу із зазначеним ідентифікатором не знайдено.',
        ], 404);
    }
}
