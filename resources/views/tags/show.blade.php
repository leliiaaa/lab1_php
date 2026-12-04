@extends('layouts.app')

@section('title', $tag->name . ' — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Тег: {{ $tag->name }}</h2>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">ID</dt>
            <dd class="col-sm-8">{{ $tag->id }}</dd>

            <dt class="col-sm-4">Slug</dt>
            <dd class="col-sm-8"><code>{{ $tag->slug }}</code></dd>
        </dl>

        <h5 class="mt-4">Книги з цим тегом ({{ $tag->books->count() }})</h5>
        @if ($tag->books->isNotEmpty())
            <ul class="list-group">
                @foreach ($tag->books as $book)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('books.show', $book) }}" class="text-decoration-none fw-semibold">
                            {{ $book->title }}
                        </a>
                        <span class="text-muted small">{{ $book->author }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted mb-0">Книг із цим тегом ще немає.</p>
        @endif
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="{{ route('tags.edit', $tag) }}" class="btn btn-warning">Редагувати</a>
        <a href="{{ route('tags.index') }}" class="btn btn-secondary ms-auto">Назад до тегів</a>
    </div>
</div>
@endsection