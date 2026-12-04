@extends('layouts.app')

@section('title', 'Додати тег — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 640px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Створення нового тегу</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
        @endif

        <form action="{{ route('tags.store') }}" method="POST" novalidate>
            @csrf

            <x-form.input name="name" label="Назва тегу" placeholder="Наприклад: Новинка" />
            <x-form.input name="slug" label="Slug" placeholder="new" />

            <button type="submit" class="btn btn-bookswap mt-2">Зберегти</button>
            <a href="{{ route('tags.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
        </form>
    </div>
</div>
@endsection