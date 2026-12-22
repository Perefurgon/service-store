<header class="site-header">
    <div class="container site-header__inner">
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset('img/logo.svg') }}" alt="" width="32" height="32">
            <span>Магазин&nbsp;сервисов</span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Открыть меню">
        <label for="nav-toggle" class="nav-toggle__btn" aria-hidden="true">&#9776;</label>

        <nav class="main-nav" aria-label="Основное меню">
            <a href="{{ route('services.index') }}" @class(['active' => request()->routeIs('services.*')])>Каталог</a>
            <details class="dropdown">
                <summary @class(['active' => request()->routeIs('categories.*')])>Категории</summary>
                <div class="dropdown__menu">
                    @foreach($menuCategories as $slug => $name)
                        <a href="{{ route('categories.show', $slug) }}">{{ $name }}</a>
                    @endforeach
                </div>
            </details>
            <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>О проекте</a>
            <a href="{{ route('faq') }}" @class(['active' => request()->routeIs('faq')])>FAQ</a>
            <a href="{{ route('feedback.create') }}" @class(['active' => request()->routeIs('feedback.*')])>Обратная связь</a>

            <span class="main-nav__spacer"></span>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.*')])>Админка</a>
                @endif
                <a href="{{ route('favorites.index') }}" @class(['active' => request()->routeIs('favorites.*')])>Избранное</a>
                <a href="{{ route('profile.show') }}" @class(['active' => request()->routeIs('profile.*')])>{{ auth()->user()->visible_name }}</a>
                <form action="{{ route('logout') }}" method="post" class="inline-form">
                    @csrf
                    <button type="submit" class="link-button">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Войти</a>
                <a href="{{ route('register') }}" class="btn btn--small">Регистрация</a>
            @endauth
        </nav>

        {{-- Без JavaScript форма отправится на сервер; с JavaScript тема переключится сразу --}}
        <form action="{{ route('theme') }}" method="post" class="theme-form" id="theme-form">
            @csrf
            <input type="hidden" name="theme" value="{{ $theme === 'dark' ? 'light' : 'dark' }}">
            <button type="submit" class="theme-toggle" title="Сменить тему" aria-label="Сменить тему оформления">
                <span class="theme-toggle__light" aria-hidden="true">&#9728;</span>
                <span class="theme-toggle__dark" aria-hidden="true">&#9790;</span>
            </button>
        </form>
    </div>
</header>
