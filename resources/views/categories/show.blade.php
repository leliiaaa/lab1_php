@extends('layouts.app')

@section('title', $category->name . ' — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">{{ $category->name }}</h2>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">ID</dt>
            <dd class="col-sm-8">{{ $category->id }}</dd>

            <dt class="col-sm-4">Slug</dt>
            <dd class="col-sm-8"><code>{{ $category->slug }}</code></dd>

            <dt class="col-sm-4">Опис</dt>
            <dd class="col-sm-8">{{ $category->description ?? 'Опис відсутній' }}</dd>
        </dl>

        <h5 class="mt-4">Книги цієї категорії ({{ $category->books->count() }})</h5>
        @if ($category->books->isNotEmpty())
            <ul class="list-group">
                @foreach ($category->books as $book)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('books.show', $book) }}" class="text-decoration-none fw-semibold">
                            {{ $book->title }}
                        </a>
                        <span class="text-muted small">{{ $book->author }} ({{ $book->publication_year }})</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted mb-0">У цій категорії ще немає книг.</p>
        @endif
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Редагувати</a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-auto">Назад до категорій</a>
    </div>
</div>
@endsection