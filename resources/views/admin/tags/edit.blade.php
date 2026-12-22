@extends('layouts.admin')

@section('title', 'Редактирование тега')

@section('admin-content')
    <h1>Редактирование тега</h1>
    <form class="card" action="{{ route('admin.tags.update', $tag) }}" method="post" novalidate>
        @csrf
        @method('PUT')
        @include('admin.tags.fields')
        <div class="form-actions">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('admin.tags.index') }}" class="btn btn--ghost">Отмена</a>
        </div>
    </form>
@endsection
