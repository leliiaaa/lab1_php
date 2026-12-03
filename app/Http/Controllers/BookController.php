<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::query()
            ->with(['category:id,name', 'tags:id,name'])
            ->where('available', true)
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $books,
        ], 200);
    }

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

        $book = Book::create($validated);

        if (! empty($validated['tags'])) {
            $book->tags()->sync($validated['tags']);
        }

        $book->load(['category:id,name', 'tags:id,name']);

        return response()->json([
            'status' => 'created',
            'data' => $book,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $book = Book::with(['category', 'tags'])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $book,
        ], 200);
    }
}
