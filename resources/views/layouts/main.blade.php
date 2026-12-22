{{-- Базовый макет. Страницы расширяют его через @extends('layouts.main') и заполняют секции title и content --}}
<!DOCTYPE html>
<html lang="ru" @if($theme) data-theme="{{ $theme }}" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Главная') — Каталог сервисов</title>
    <meta name="description" content="Каталог облачных сервисов с отзывами и рейтингами">
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/themes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    @stack('styles')
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержимому</a>

@include('partials.header')

<main id="main" class="container">
    <div class="flash-area">
        @if(session('success'))
            <div class="alert alert--success" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert--error" role="alert">{{ session('error') }}</div>
        @endif
    </div>
    @yield('content')
</main>

@include('partials.footer')

<script src="{{ asset('js/theme-toggle.js') }}"></script>
<script src="{{ asset('js/confirm.js') }}"></script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
