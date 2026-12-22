@extends('layouts.admin')

@section('title', 'Теги')

@section('admin-content')
    <h1>Теги</h1>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Название</th><th>Slug</th><th></th></tr></thead>
            <tbody>
            @foreach($tags as $tag)
                <tr>
                    <td>{{ $tag->name }}</td>
                    <td><code>{{ $tag->slug }}</code></td>
                    <td class="table__actions">
                        <a href="{{ route('admin.tags.edit', $tag) }}">Изменить</a>
                        <x-delete-button :action="route('admin.tags.destroy', $tag)" confirm="Удалить тег «{{ $tag->name }}»? Он пропадёт у всех сервисов." />
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <h2>Новый тег</h2>
    <form class="card" action="{{ route('admin.tags.store') }}" method="post" novalidate>
        @csrf
        @include('admin.tags.fields', ['tag' => null])
        <button type="submit" class="btn">Добавить</button>
    </form>
@endsection
