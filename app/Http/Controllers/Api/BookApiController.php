<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class BookApiController extends Controller
{
    #[OA\Get(
        path: '/books',
        summary: 'Отримати список книг із пагінацією',
        tags: ['Books'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку книг'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $books = Book::with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])
            ->orderByDesc('id')
            ->paginate(10);

        return BookResource::collection($books);
    }

    #[OA\Post(
        path: '/books',
        summary: 'Створити нову книгу (потрібен Bearer-токен)',
        security: [['bearerAuth' => []]],
        tags: ['Books'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['category_id', 'title', 'author', 'isbn', 'publication_year'],
                properties: [
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'title', type: 'string', example: 'Тіні забутих предків'),
                    new OA\Property(property: 'author', type: 'string', example: 'Михайло Коцюбинський'),
                    new OA\Property(property: 'isbn', type: 'string', example: '978-966-03-8800-0'),
                    new OA\Property(property: 'publication_year', type: 'integer', example: 1911),
                    new OA\Property(property: 'available', type: 'boolean', example: true),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Книгу успішно створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ (відсутній токен)'),
            new OA\Response(response: 422, description: 'Помилка валідації вхідних даних'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'author' => ['required', 'string', 'min:2', 'max:255'],
            'isbn' => ['required', 'string', 'min:10', 'max:20', 'unique:books,isbn'],
            'publication_year' => ['required', 'integer', 'min:1450', 'max:2026'],
            'available' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['available'] = $request->boolean('available', true);
        $validated['user_id'] = $request->user()->id;

        $book = Book::create($validated);
        $book->tags()->sync($validated['tags'] ?? []);
        $book->load(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name']);

        return (new BookResource($book))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/books/{book}',
        summary: 'Отримати деталі книги за ID',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(name: 'book', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Детальна інформація про книгу'),
            new OA\Response(response: 404, description: 'Книгу не знайдено'),
        ]
    )]
    public function show(Book $book): BookResource
    {
        $book->load(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name']);

        return new BookResource($book);
    }

    #[OA\Put(
        path: '/books/{book}',
        summary: 'Оновити книгу (лише власник запису)',
        security: [['bearerAuth' => []]],
        tags: ['Books'],
        parameters: [
            new OA\Parameter(name: 'book', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Тіні забутих предків (оновлене)'),
                    new OA\Property(property: 'available', type: 'boolean', example: false),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Книгу оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: ви не є власником запису'),
            new OA\Response(response: 404, description: 'Книгу не знайдено'),
        ]
    )]
    public function update(Request $request, Book $book): BookResource
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'author' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'isbn' => ['sometimes', 'required', 'string', 'min:10', 'max:20', Rule::unique('books', 'isbn')->ignore($book->id)],
            'publication_year' => ['sometimes', 'required', 'integer', 'min:1450', 'max:2026'],
            'available' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        if (array_key_exists('available', $validated)) {
            $validated['available'] = $request->boolean('available');
        }

        $book->update($validated);

        if (array_key_exists('tags', $validated)) {
            $book->tags()->sync($validated['tags'] ?? []);
        }

        $book->load(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name']);

        return new BookResource($book);
    }

    #[OA\Delete(
        path: '/books/{book}',
        summary: 'Видалити книгу (лише власник запису)',
        security: [['bearerAuth' => []]],
        tags: ['Books'],
        parameters: [
            new OA\Parameter(name: 'book', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Книгу видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: ви не є власником запису'),
            new OA\Response(response: 404, description: 'Книгу не знайдено'),
        ]
    )]
    public function destroy(Book $book): JsonResponse
    {
        $this->authorize('delete', $book);

        $book->delete();

        return response()->json([
            'message' => 'Книгу успішно видалено.',
        ]);
    }
}
