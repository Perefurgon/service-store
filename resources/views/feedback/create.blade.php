@extends('layouts.main')

@section('title', 'Обратная связь')

@section('content')
    <section class="narrow">
        <h1>Обратная связь</h1>
        <p class="muted">Предложите новый сервис для каталога, сообщите об ошибке или просто напишите нам.</p>

        <div class="card">
            {{-- novalidate: проверяем на сервере, чтобы были видны сообщения валидации Laravel --}}
            <form action="{{ route('feedback.store') }}" method="post" novalidate>
                @csrf
                <div class="two-columns two-columns--tight">
                    <div><x-field name="name" label="Имя" :value="auth()->user()?->visible_name" autocomplete="name" /></div>
                    <div><x-field name="email" label="E-mail" type="email" :value="auth()->user()?->email" autocomplete="email" /></div>
                </div>
                <x-field name="subject" label="Тема" />
                <x-field name="message" label="Сообщение" type="textarea" rows="6" maxlength="4000" />
                <button type="submit" class="btn">Отправить</button>
            </form>
        </div>
    </section>
@endsection
