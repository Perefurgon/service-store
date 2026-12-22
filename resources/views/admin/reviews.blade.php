@extends('layouts.admin')

@section('title', 'Модерация отзывов')

@section('admin-content')
    <h1>Отзывы</h1>
    <p class="muted small">Скрытые отзывы не видны на сайте и не учитываются в рейтинге.</p>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Дата</th><th>Сервис</th><th>Автор</th><th>Оценка</th><th>Текст</th><th></th></tr></thead>
            <tbody>
            @foreach($reviews as $review)
                <tr @class(['is-muted' => $review->hidden])>
                    <td class="nowrap">{{ $review->created_at->format('d.m.Y') }}</td>
                    <td><a href="{{ route('services.show', $review->service->slug) }}">{{ $review->service->name }}</a></td>
                    <td>{{ $review->user->username }}</td>
                    <td>{{ $review->rating }}</td>
                    <td>{{ Str::limit($review->text, 120) }}</td>
                    <td class="table__actions">
                        <form action="{{ route('admin.reviews.toggle', $review) }}" method="post" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="link-button">{{ $review->hidden ? 'Показать' : 'Скрыть' }}</button>
                        </form>
                        <x-delete-button :action="route('reviews.destroy', $review)" confirm="Удалить отзыв?" />
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $reviews->links() }}
@endsection
