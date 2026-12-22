@extends('layouts.main')

@section('title', 'Главная')

@section('content')
    <section class="hero">
        <h1>Найдите облачный сервис для своей задачи</h1>
        <p class="hero__lead">
            В каталоге <strong>{{ $servicesCount }}</strong> сервисов: CRM, мессенджеры, трекеры задач,
            редакторы и многое другое. Сравнивайте, читайте отзывы и сохраняйте лучшее в избранное.
        </p>
        <form action="{{ route('services.index') }}" method="get" class="search-form" role="search">
            <input type="search" name="q" aria-label="Поиск по каталогу">
            <button type="submit" class="btn">Найти</button>
        </form>
    </section>

    <section class="section">
        <h2>Категории</h2>
        <div class="category-grid">
            @foreach($categories as $category)
                <a class="card category-card" href="{{ route('categories.show', $category->slug) }}">
                    <strong>{{ $category->name }}</strong>
                    <span class="muted small">{{ $category->description }}</span>
                    <span class="badge">{{ $category->services_count }} серв.</span>
                </a>
            @endforeach
        </div>
    </section>

    @if($topRated->isNotEmpty())
        <section class="section">
            <div class="section__head">
                <h2>Высокий рейтинг</h2>
                <a href="{{ route('services.index', ['sort' => 'rating']) }}">Все по рейтингу &rarr;</a>
            </div>
            <div class="card-grid">
                @foreach($topRated as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section__head">
            <h2>Новые в каталоге</h2>
            <a href="{{ route('services.index', ['sort' => 'new']) }}">Все новинки &rarr;</a>
        </div>
        <div class="card-grid">
            @foreach($newest as $service)
                <x-service-card :service="$service" />
            @endforeach
        </div>
    </section>
@endsection
