<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Services\BookService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

    public function index(): View
    {
        $books = $this->bookService->getPaginatedList(10);

        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        $this->authorize('create', Book::class);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('books.create', compact('categories', 'tags'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $this->authorize('create', Book::class);

        $validated = $request->validated();
        $validated['available'] = $request->boolean('available');

        $this->bookService->createBook($validated, $request->user());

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

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $validated = $request->validated();
        if (array_key_exists('available', $validated) || $request->has('_method')) {
            $validated['available'] = $request->boolean('available');
        }

        $this->bookService->updateBook($book, $validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Інформацію про книгу успішно оновлено!');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $this->bookService->deleteBook($book);

        return redirect()
            ->route('books.index')
            ->with('success', 'Книгу успішно видалено!');
    }
}
