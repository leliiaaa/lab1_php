@extends('layouts.app')

@section('title', 'Категорії — BookSwap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Категорії книг</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-bookswap">Додати категорію</a>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-bordered table-striped align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>Slug</th>
                <th>Кількість книг</th>
                <th style="width: 215px;">Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td class="fw-semibold">{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td><span class="badge badge-tag">{{ $category->books_count }}</span></td>
                    <td>
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Редаг.</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Видалити категорію та всі її книги?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Категорій не знайдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection