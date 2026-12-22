/*
 * Подтверждение опасных действий: формы с атрибутом data-confirm="Текст вопроса"
 * перед отправкой спрашивают пользователя.
 */
document.addEventListener('submit', function (event) {
    'use strict';
    var form = event.target;
    var question = form.getAttribute && form.getAttribute('data-confirm');
    if (question && !window.confirm(question)) {
        event.preventDefault();
    }
});
