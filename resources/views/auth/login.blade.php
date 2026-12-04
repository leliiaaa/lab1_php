@extends('layouts.app')

@section('title', 'Вхід у систему — BookSwap')

@section('content')
<div class="card mx-auto shadow-sm border" style="max-width: 450px;">
    <div class="card-header bg-white">
        <h3 class="mb-0">Вхід у систему</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf

            <x-form.input name="email" label="Електронна пошта" type="email" required autofocus />
            <x-form.input name="password" label="Пароль" type="password" required />

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" value="1" class="form-check-input">
                <label class="form-check-label" for="remember">Запам'ятати мене</label>
            </div>

            <button type="submit" class="btn btn-bookswap w-100">Увійти</button>
        </form>
    </div>
</div>
@endsection