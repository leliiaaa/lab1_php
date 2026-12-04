@extends('layouts.app')

@section('title', 'Теги — BookSwap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Теги / Маркери</h1>
    <a href="{{ route('tags.create') }}" class="btn btn-bookswap">Додати тег</a>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-bordered table-striped align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>Slug</th>
                <th>Книг із тегом</th>
                <th style="width: 215px;">Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tags as $tag)
                <tr>
                    <td>{{ $tag->id }}</td>
                    <td class="fw-semibold">{{ $tag->name }}</td>
                    <td><code>{{ $tag->slug }}</code></td>
                    <td><span class="badge badge-tag">{{ $tag->books_count }}</span></td>
                    <td>
                        <a href="{{ route('tags.show', $tag) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                        <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">Редаг.</a>
                        <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Дійсно видалити цей тег?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Тегів не знайдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $tags->links('pagination::bootstrap-5') }}
</div>
@endsection