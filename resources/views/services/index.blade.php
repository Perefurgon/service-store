@extends('layouts.main')

@section('title', $category->name ?? 'Каталог')

@php($listUrl = $category ? route('categories.show', $category->slug) : route('services.index'))

@section('content')
    <nav class="breadcrumbs" aria-label="Навигация">
        <a href="{{ route('home') }}">Главная</a> /
        <a href="{{ route('services.index') }}">Каталог</a>
        @if($category) / <span>{{ $category->name }}</span> @endif
    </nav>

    <h1>{{ $category->name ?? 'Каталог сервисов' }}</h1>
    @if($category?->description)
        <p class="muted">{{ $category->description }}</p>
    @endif

    <div class="catalog">
        {{-- Фильтры отправляются GET-запросом: адрес страницы можно сохранить и отправить другу --}}
        <aside class="filters card">
            <form action="{{ $listUrl }}" method="get">
                <label for="q">Поиск</label>
                <input type="search" id="q" name="q" value="{{ $filter->q }}" placeholder="Название или описание">

                @unless($category)
                    <label for="category">Категория</label>
                    <select id="category" name="category">
                        <option value="">Все категории</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->slug }}" @selected($filter->category === $c->slug)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                @endunless

                <label for="tag">Тег</label>
                <select id="tag" name="tag">
                    <option value="">Любой</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->slug }}" @selected($filter->tag === $tag->slug)>{{ $tag->name }}</option>
                    @endforeach
                </select>

                <label for="pricing">Оплата</label>
                <select id="pricing" name="pricing">
                    <option value="">Любая</option>
                    @foreach($pricingModels as $model)
                        <option value="{{ $model->value }}" @selected($filter->pricing === $model)>{{ $model->title() }}</option>
                    @endforeach
                </select>

                <label for="sort">Сортировка</label>
                <select id="sort" name="sort">
                    @foreach(['name' => 'По названию', 'rating' => 'По рейтингу', 'new' => 'Сначала новые'] as $value => $title)
                        <option value="{{ $value }}" @selected($filter->sort === $value)>{{ $title }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn--block">Применить</button>
                @if($filter->isActive())
                    <a class="btn btn--ghost btn--block" href="{{ $listUrl }}">Сбросить</a>
                @endif
            </form>
        </aside>

        <section class="catalog__results">
            <p class="muted small">
                Найдено: <strong>{{ $services->total() }}</strong>
                @if($services->hasPages())
                    · страница {{ $services->currentPage() }} из {{ $services->lastPage() }}
                @endif
            </p>
            @if($services->isNotEmpty())
                <div class="card-grid">
                    @foreach($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>
            @else
                <div class="empty">
                    <p>По вашему запросу ничего не найдено. Попробуйте изменить фильтры.</p>
                </div>
            @endif
            {{ $services->links() }}
        </section>
    </div>
@endsection
