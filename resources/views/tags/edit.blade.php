@extends('layouts.app')

@section('title', 'Редагувати тег — BookSwap')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 640px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Редагування тегу #{{ $tag->id }}</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
        @endif

        <form action="{{ route('tags.update', $tag) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <x-form.input name="name" label="Назва тегу" :value="$tag->name" />
            <x-form.input name="slug" label="Slug" :value="$tag->slug" />

            <button type="submit" class="btn btn-bookswap mt-2">Оновити</button>
            <a href="{{ route('tags.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
        </form>
    </div>
</div>
@endsection