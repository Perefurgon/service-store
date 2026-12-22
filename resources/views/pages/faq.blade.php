@extends('layouts.main')

@section('title', 'FAQ')

@section('content')
    <article class="narrow prose">
        <h1>Частые вопросы</h1>
        <details class="faq" open>
            <summary>Как оставить отзыв?</summary>
            <p>Зарегистрируйтесь, откройте страницу сервиса и заполните форму внизу.
                На каждый сервис можно оставить один отзыв, потом его можно изменить или удалить.</p>
        </details>
        <details class="faq">
            <summary>Как считается рейтинг?</summary>
            <p>Это среднее арифметическое оценок всех видимых отзывов. Отзывы, скрытые модератором, не учитываются.</p>
        </details>
        <details class="faq">
            <summary>Как добавить сервис в каталог?</summary>
            <p>Напишите нам через <a href="{{ route('feedback.create') }}">форму обратной связи</a>: администратор проверит и добавит его.</p>
        </details>
        <details class="faq">
            <summary>Как включить тёмную тему?</summary>
            <p>Нажмите на кнопку с солнцем или луной в правом верхнем углу. Выбор запоминается.</p>
        </details>
    </article>
@endsection
