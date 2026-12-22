@extends('layouts.admin')

@section('title', 'Сервисы')

@section('admin-content')
    <div class="section__head">
        <h1>Сервисы</h1>
        <a class="btn" href="{{ route('admin.services.create') }}">+ Добавить</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Название</th><th>Категория</th><th>Оплата</th><th>Рейтинг</th><th></th></tr></thead>
            <tbody>
            @foreach($services as $service)
                <tr>
                    <td><a href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a></td>
                    <td>{{ $service->category->name }}</td>
                    <td>{{ $service->pricing_model->title() }}</td>
                    <td>{{ number_format($service->avg_rating, 1) }} ({{ $service->reviews_count }})</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.services.edit', $service) }}">Изменить</a>
                        <x-delete-button :action="route('admin.services.destroy', $service)"
                                         confirm="Удалить сервис «{{ $service->name }}» вместе с отзывами и скриншотами?" />
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $services->links() }}
@endsection
