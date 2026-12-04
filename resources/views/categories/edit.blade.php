@extends('layouts.app')

@section('title', 'Редагувати категорію — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 640px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Редагування категорії #{{ $category->id }}</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
        @endif

        <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <x-form.input name="name" label="Назва категорії" :value="$category->name" />
            <x-form.input name="slug" label="Slug (URL-ідентифікатор)" :value="$category->slug" />

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Опис</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-bookswap mt-2">Оновити</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
        </form>
    </div>
</div>
@endsection