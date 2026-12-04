@extends('layouts.app')

@section('title', 'Додати книгу — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Додавання нової книги</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
        @endif

        <form action="{{ route('books.store') }}" method="POST" novalidate>
            @csrf

            <x-form.input name="title" label="Назва книги" placeholder="Наприклад: Кобзар" />
            <x-form.input name="author" label="Автор" placeholder="Наприклад: Тарас Шевченко" />
            <x-form.input name="isbn" label="ISBN" placeholder="978-966-01-0589-8" />
            <x-form.input name="publication_year" label="Рік видання" type="number" min="1450" max="2026" />

            <div class="mb-3">
                <label for="category_id" class="form-label fw-semibold">Категорія</label>
                <select name="category_id" id="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">-- Оберіть категорію --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold d-block">Теги / Маркери</label>
                @foreach ($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]"
                               id="tag_{{ $tag->id }}" value="{{ $tag->id }}"
                               {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
                @error('tags')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="available" value="0">
                <input class="form-check-input" type="checkbox" name="available" id="available" value="1"
                       {{ old('available', '1') == '1' ? 'checked' : '' }}>
                <label class="form-check-label" for="available">Доступна для обміну</label>
            </div>

            <button type="submit" class="btn btn-bookswap mt-2">Зберегти</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
        </form>
    </div>
</div>
@endsection