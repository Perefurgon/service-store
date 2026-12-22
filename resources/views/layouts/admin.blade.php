{{-- Макет админки сам расширяет основной макет: наследование шаблонов в два уровня --}}
@extends('layouts.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
    <section class="admin">
        <nav class="admin-nav" aria-label="Меню администратора">
            <h2 class="admin-nav__title">Админка</h2>
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Панель</a>
            @foreach([
                'services' => 'Сервисы',
                'categories' => 'Категории',
                'tags' => 'Теги',
                'reviews' => 'Отзывы',
                'feedback' => 'Обращения',
                'users' => 'Пользователи',
            ] as $name => $title)
                <a href="{{ route("admin.$name.index") }}" @class(['active' => request()->routeIs("admin.$name.*")])>{{ $title }}</a>
            @endforeach
        </nav>
        <div class="admin-content">
            @yield('admin-content')
        </div>
    </section>
@endsection
