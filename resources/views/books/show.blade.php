@extends('layouts.app')

@section('title', $book->title . ' — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h2 class="h4 mb-0">{{ $book->title }}</h2>
        @if ($book->available)
            <span class="badge bg-success">Доступна для обміну</span>
        @else
            <span class="badge bg-secondary">Тимчасово недоступна</span>
        @endif
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">ID</dt>
            <dd class="col-sm-8">{{ $book->id }}</dd>

            <dt class="col-sm-4">Автор</dt>
            <dd class="col-sm-8">{{ $book->author }}</dd>

            <dt class="col-sm-4">ISBN</dt>
            <dd class="col-sm-8"><code>{{ $book->isbn }}</code></dd>

            <dt class="col-sm-4">Рік видання</dt>
            <dd class="col-sm-8">{{ $book->publication_year }}</dd>

            <dt class="col-sm-4">Категорія (1:M)</dt>
            <dd class="col-sm-8">
                @if ($book->category)
                    <a href="{{ route('categories.show', $book->category) }}">{{ $book->category->name }}</a>
                @else
                    <span class="text-muted">Не вказано</span>
                @endif
            </dd>

            <dt class="col-sm-4">Теги (M:M)</dt>
            <dd class="col-sm-8">
                @forelse ($book->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" class="badge badge-tag text-decoration-none me-1">
                        {{ $tag->name }}
                    </a>
                @empty
                    <span class="text-muted">Теги відсутні</span>
                @endforelse
            </dd>
        </dl>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Редагувати</a>
        <form action="{{ route('books.destroy', $book) }}" method="POST"
              onsubmit="return confirm('Дійсно видалити цю книгу?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Видалити</button>
        </form>
        <a href="{{ route('books.index') }}" class="btn btn-secondary ms-auto">Назад до каталогу</a>
    </div>
</div>
@endsection