@extends('layouts.app')

@section('title', 'Реєстрація — BookSwap')

@section('content')
<div class="card mx-auto shadow-sm border" style="max-width: 450px;">
    <div class="card-header bg-white">
        <h3 class="mb-0">Реєстрація</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf

            <x-form.input name="name" label="Ім'я" type="text" required autofocus />
            <x-form.input name="email" label="Електронна пошта" type="email" required />
            <x-form.input name="password" label="Пароль" type="password" required />
            <x-form.input name="password_confirmation" label="Підтвердження пароля" type="password" required />

            <button type="submit" class="btn btn-bookswap w-100">Зареєструватися</button>
        </form>
    </div>
</div>
@endsection