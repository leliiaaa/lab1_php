<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class BookApiController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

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
        $books = $this->bookService->getPaginatedList(10);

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
    public function store(StoreBookRequest $request): JsonResponse
    {
        $this->authorize('create', Book::class);

        $validated = $request->validated();
        $validated['available'] = $request->boolean('available', true);

        $book = $this->bookService->createBook($validated, $request->user());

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
        return new BookResource($book->load(['category', 'tags', 'user']));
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
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $this->authorize('update', $book);

        $updatedBook = $this->bookService->updateBook($book, $request->validated());

        return new BookResource($updatedBook);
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

        $this->bookService->deleteBook($book);

        return response()->json([
            'message' => 'Книгу успішно видалено.',
        ]);
    }
}
