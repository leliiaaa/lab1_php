@extends('layouts.app')

@section('title', 'Каталог книг — BookSwap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Каталог книг</h1>
    <a href="{{ route('books.create') }}" class="btn btn-bookswap">Додати нову книгу</a>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-bordered table-striped align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>Автор</th>
                <th>Категорія</th>
                <th>Теги</th>
                <th>Рік</th>
                <th>Статус</th>
                <th style="width: 215px;">Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td class="fw-semibold">{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name ?? 'Немає' }}</td>
                    <td>
                        @forelse ($book->tags as $tag)
                            <span class="badge badge-tag">{{ $tag->name }}</span>
                        @empty
                            <span class="text-muted small">—</span>
                        @endforelse
                    </td>
                    <td>{{ $book->publication_year }}</td>
                    <td>
                        @if ($book->available)
                            <span class="badge bg-success">Доступна</span>
                        @else
                            <span class="badge bg-secondary">В обміні</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Редаг.</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Дійсно видалити книгу «{{ $book->title }}»?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Книг у каталозі не знайдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $books->links('pagination::bootstrap-5') }}
</div>
@endsection