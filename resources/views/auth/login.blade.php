@extends('layouts.main')

@section('title', 'Вход')

@section('content')
    <section class="auth card">
        <h1>Вход</h1>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <x-field name="username" label="Логин" autocomplete="username" required autofocus />
            <x-field name="password" label="Пароль" type="password" autocomplete="current-password" required />
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1"> Запомнить меня
            </label>
            <button type="submit" class="btn btn--block">Войти</button>
        </form>
        <p class="small">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрируйтесь</a></p>
        <p class="small muted">Демо: admin / admin (администратор), alexey / alexey (пользователь).</p>
    </section>
@endsection
