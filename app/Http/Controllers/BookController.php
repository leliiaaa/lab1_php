<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with(['category', 'tags', 'user'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('books.create', compact('categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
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

        $validated['available'] = $request->boolean('available');
        $validated['user_id'] = auth()->id();

        $book = Book::create($validated);
        $book->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('books.index')
            ->with('success', 'Книгу успішно додано до каталогу!');
    }

    public function show(Book $book): View
    {
        $book->load(['category', 'tags', 'user']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $book->load('tags');

        return view('books.edit', compact('book', 'categories', 'tags'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'author' => ['required', 'string', 'min:2', 'max:255'],
            'isbn' => ['required', 'string', 'min:10', 'max:20', Rule::unique('books', 'isbn')->ignore($book->id)],
            'publication_year' => ['required', 'integer', 'min:1450', 'max:2026'],
            'available' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['available'] = $request->boolean('available');
        $book->update($validated);
        $book->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('books.index')
            ->with('success', 'Інформацію про книгу успішно оновлено!');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Книгу успішно видалено!');
    }
}
