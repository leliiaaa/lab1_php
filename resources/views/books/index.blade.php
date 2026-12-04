@extends('layouts.app')

@section('title', 'Каталог книг — BookSwap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Каталог книг</h2>
    @auth
        <a href="{{ route('books.create') }}" class="btn btn-bookswap">Додати нову книгу</a>
    @endauth
</div>

<div class="card shadow-sm border">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Назва</th>
                    <th>Автор</th>
                    <th>Категорія</th>
                    <th>Теги</th>
                    <th>Рік</th>
                    <th>Статус</th>
                    <th class="text-end">Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('books.show', $book) }}" class="text-decoration-none text-dark">
                                {{ $book->title }}
                            </a>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category?->name ?? '—' }}</td>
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
                                <span class="badge bg-secondary">Обміняно</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary">Перегляд</a>
                            @can('update', $book)
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Редаг.</a>
                            @endcan
                            @can('delete', $book)
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Дійсно видалити книгу?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Книг поки немає.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $books->links('pagination::bootstrap-5') }}
</div>
@endsection