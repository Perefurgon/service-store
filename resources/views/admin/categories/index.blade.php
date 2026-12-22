@extends('layouts.admin')

@section('title', 'Категории')

@section('admin-content')
    <h1>Категории</h1>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Название</th><th>Slug</th><th>Сервисов</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->services_count }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.categories.edit', $category) }}">Изменить</a>
                        <x-delete-button :action="route('admin.categories.destroy', $category)" confirm="Удалить категорию «{{ $category->name }}»?" />
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <h2>Новая категория</h2>
    <form class="card" action="{{ route('admin.categories.store') }}" method="post" novalidate>
        @csrf
        @include('admin.categories.fields', ['category' => null])
        <button type="submit" class="btn">Добавить</button>
    </form>
@endsection
