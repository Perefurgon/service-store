@extends('layouts.main')

@section('title', 'О проекте')

@section('content')
    <article class="narrow prose">
        <h1>О проекте</h1>
        <p><strong>Каталог сервисов</strong> собирает облачные сервисы в одном месте:
            CRM, мессенджеры, трекеры задач, графические редакторы, хранилища файлов и другие.
            У каждого сервиса есть описание, модель оплаты, теги, скриншоты и отзывы пользователей.</p>

        <h2>Учебные цели</h2>
        <p>Проект выполнен по дисциплине «Современные технологии серверной разработки» и показывает:</p>
        <ul>
            <li>серверный рендеринг страниц на Blade с наследованием шаблонов и компонентами;</li>
            <li>маршрутизацию, контроллеры, посредники (middleware) и валидацию форм в Laravel;</li>
            <li>работу с MySQL через Eloquent ORM, миграции и сидеры;</li>
            <li>регистрацию, вход, роли пользователей и политики доступа;</li>
            <li>наблюдателей (Observer), кэширование и небольшой <a href="{{ route('api.services.index') }}">REST API</a>;</li>
            <li>модульные и функциональные тесты на PHPUnit.</li>
        </ul>

        <h2>Технологии</h2>
        <p>PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}, Laravel {{ Illuminate\Foundation\Application::VERSION }}, Blade, Eloquent, MySQL, PHPUnit, Composer.</p>
    </article>
@endsection
