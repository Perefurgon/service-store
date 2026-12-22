@extends('layouts.main')

@section('title', 'Регистрация')

@section('content')
    <section class="auth card">
        <h1>Регистрация</h1>
        <form action="{{ route('register') }}" method="post" novalidate>
            @csrf
            <x-field name="username" label="Логин" autocomplete="username" />
            <x-field name="email" label="E-mail" type="email" autocomplete="email" />
            <x-field name="password" label="Пароль" type="password" autocomplete="new-password" hint="Не менее 3 символов" />
            <x-field name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" />
            <button type="submit" class="btn btn--block">Зарегистрироваться</button>
        </form>
        <p class="small">Уже есть аккаунт? <a href="{{ route('login') }}">Войдите</a></p>
    </section>
@endsection
