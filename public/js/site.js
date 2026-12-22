/*
 * Общие мелочи интерфейса.
 * Логотипы сервисов загружаются по внешним ссылкам; если картинка не загрузилась,
 * подставляем заглушку из атрибута data-fallback.
 */
(function () {
    'use strict';
    function useFallback(img) {
        var fallback = img.getAttribute('data-fallback');
        if (fallback && img.src.indexOf(fallback) === -1) {
            img.src = fallback;
        }
    }
    document.querySelectorAll('img[data-fallback]').forEach(function (img) {
        if (img.complete && img.naturalWidth === 0) {
            useFallback(img);
        }
        img.addEventListener('error', function () { useFallback(img); });
    });
})();
