@extends('layouts.main')

@section('title', 'Профиль')

@section('content')
    <h1>Профиль</h1>
    <p class="muted">Логин: <strong>{{ $user->username }}</strong> · на сайте с {{ $user->created_at->format('d.m.Y') }}</p>

    <div class="two-columns">
        <section class="card">
            <h2>Личные данные</h2>
            <form action="{{ route('profile.update') }}" method="post" novalidate>
                @csrf
                @method('PUT')
                <x-field name="display_name" label="Отображаемое имя" :value="$user->display_name" />
                <x-field name="email" label="E-mail" type="email" :value="$user->email" />
                <button type="submit" class="btn">Сохранить</button>
            </form>
        </section>

        <section class="card">
            <h2>Смена пароля</h2>
            <form action="{{ route('profile.password') }}" method="post" novalidate>
                @csrf
                @method('PUT')
                <x-field name="current_password" label="Текущий пароль" type="password" autocomplete="current-password" />
                <x-field name="new_password" label="Новый пароль" type="password" autocomplete="new-password" />
                <x-field name="new_password_confirmation" label="Повторите новый пароль" type="password" autocomplete="new-password" />
                <button type="submit" class="btn">Изменить пароль</button>
            </form>
        </section>
    </div>

    <section class="section">
        <h2>Мои отзывы <span class="muted">{{ $reviews->total() }}</span></h2>
        @forelse($reviews as $review)
            <article class="review card">
                <header class="review__head">
                    <a href="{{ route('services.show', $review->service->slug) }}">{{ $review->service->name }}</a>
                    <x-stars :value="$review->rating" />
                    <span class="small muted">{{ $review->created_at->format('d.m.Y') }}</span>
                    @if($review->hidden)
                        <span class="badge badge--paid">Скрыт модератором</span>
                    @endif
                </header>
                <p class="review__text">{{ $review->text }}</p>
            </article>
        @empty
            <p class="muted">Вы ещё не оставили ни одного отзыва.</p>
        @endforelse
        {{ $reviews->links() }}
    </section>
@endsection
