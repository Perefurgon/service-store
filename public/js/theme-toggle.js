/*
 * Переключение светлой и тёмной темы без перезагрузки страницы.
 * Выбор сохраняется в localStorage и в cookie "theme": по cookie сервер
 * сразу отдаёт страницу в нужной теме (атрибут data-theme у <html>).
 * Если JavaScript отключён, форма отправляется на POST /theme.
 */
(function () {
    'use strict';
    var root = document.documentElement;

    function systemTheme() {
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function currentTheme() {
        return root.getAttribute('data-theme') || systemTheme();
    }

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        try { localStorage.setItem('theme', theme); } catch (e) { /* приватный режим */ }
        document.cookie = 'theme=' + theme + '; path=/; max-age=31536000; SameSite=Lax';
    }

    // Если cookie потерялась, а в localStorage выбор остался - восстанавливаем его
    try {
        var saved = localStorage.getItem('theme');
        if (saved && !root.getAttribute('data-theme')) {
            applyTheme(saved);
        }
    } catch (e) { /* ignore */ }

    var form = document.getElementById('theme-form');
    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
        });
    }
})();
