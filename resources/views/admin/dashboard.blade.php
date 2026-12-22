@extends('layouts.admin')

@section('title', 'Панель администратора')

@section('admin-content')
    <h1>Панель администратора</h1>
    <div class="stats">
        <a class="card stat" href="{{ route('admin.services.index') }}"><span class="stat__value">{{ $servicesCount }}</span>сервисов</a>
        <a class="card stat" href="{{ route('admin.categories.index') }}"><span class="stat__value">{{ $categoriesCount }}</span>категорий</a>
        <a class="card stat" href="{{ route('admin.users.index') }}"><span class="stat__value">{{ $usersCount }}</span>пользователей</a>
        <a @class(['card stat', 'stat--accent' => $newFeedbackCount > 0]) href="{{ route('admin.feedback.index', ['status' => 'NEW']) }}">
            <span class="stat__value">{{ $newFeedbackCount }}</span>новых обращений</a>
    </div>
    <p><a class="btn" href="{{ route('admin.services.create') }}">+ Добавить сервис</a></p>
@endsection
