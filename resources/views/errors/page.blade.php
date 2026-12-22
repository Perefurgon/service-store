{{-- Общая страница ошибки. Laravel сам выбирает шаблон errors/<код>.blade.php --}}
@extends('layouts.main')

@section('title', $heading)

@section('content')
    <section class="error-page">
        <p class="error-page__code">{{ $code }}</p>
        <h1>{{ $heading }}</h1>
        <p class="muted">{{ $text }}</p>
        <p>
            <a href="{{ route('home') }}" class="btn">На главную</a>
            <a href="{{ route('services.index') }}" class="btn btn--ghost">В каталог</a>
        </p>
    </section>
@endsection
