<footer class="site-footer">
    <div class="container site-footer__inner">
        <p>&copy; {{ date('Y') }} Каталог сервисов. Учебный проект по дисциплине
            «Современные технологии серверной разработки».</p>
        <nav aria-label="Ссылки в подвале">
            <a href="{{ route('about') }}">О проекте</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('privacy') }}">Конфиденциальность</a>
            <a href="{{ route('feedback.create') }}">Обратная связь</a>
        </nav>
    </div>
</footer>
