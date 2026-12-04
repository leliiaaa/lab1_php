@extends('layouts.app')

@section('title', 'Головна — BookSwap')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <h1 class="display-5 fw-bold" style="color: #9d2b5b;">Платформа обміну книгами BookSwap</h1>
    <p class="col-md-9 fs-5 text-muted mt-3">
        Вебзастосунок на базі Laravel 13 із рендерингом на боці сервера (SSR) засобами шаблонізатора Blade,
        реляційною базою даних SQLite та повним CRUD-управлінням книгами, категоріями і тегами.
    </p>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('books.index') }}" class="btn btn-bookswap btn-lg">Каталог книг</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">Категорії</a>
        <a href="{{ route('tags.index') }}" class="btn btn-outline-secondary btn-lg">Теги</a>
    </div>
</div>
@endsection