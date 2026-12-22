@extends('layouts.admin')

@section('title', 'Редактирование категории')

@section('admin-content')
    <h1>Редактирование категории</h1>
    <form class="card" action="{{ route('admin.categories.update', $category) }}" method="post" novalidate>
        @csrf
        @method('PUT')
        @include('admin.categories.fields')
        <div class="form-actions">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn--ghost">Отмена</a>
        </div>
    </form>
@endsection
