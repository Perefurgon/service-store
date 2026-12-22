/*
 * Галерея скриншотов с просмотром в увеличенном виде (lightbox).
 * Без JavaScript ссылки просто открывают изображение.
 * Управление: клик по фону или Esc - закрыть, стрелки влево/вправо - листать.
 */
(function () {
    'use strict';
    var gallery = document.querySelector('[data-gallery]');
    if (!gallery) {
        return;
    }
    var items = Array.prototype.slice.call(gallery.querySelectorAll('.gallery__item'));
    var index = 0;

    var box = document.createElement('div');
    box.className = 'lightbox';
    box.hidden = true;
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', 'Просмотр скриншота');
    box.innerHTML =
        '<figure><img alt=""><figcaption></figcaption></figure>' +
        '<button type="button" class="lightbox__close" aria-label="Закрыть">&times;</button>' +
        '<button type="button" class="lightbox__prev" aria-label="Предыдущий">&#8249;</button>' +
        '<button type="button" class="lightbox__next" aria-label="Следующий">&#8250;</button>';
    document.body.appendChild(box);

    var img = box.querySelector('img');
    var caption = box.querySelector('figcaption');
    var single = items.length < 2;
    box.querySelector('.lightbox__prev').hidden = single;
    box.querySelector('.lightbox__next').hidden = single;

    function show(i) {
        index = (i + items.length) % items.length;
        var item = items[index];
        img.src = item.getAttribute('href');
        img.alt = item.querySelector('img').alt;
        caption.textContent = item.getAttribute('data-caption') || '';
        box.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function close() {
        box.hidden = true;
        document.body.style.overflow = '';
        items[index].focus();
    }

    items.forEach(function (item, i) {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            show(i);
        });
    });

    box.querySelector('.lightbox__close').addEventListener('click', close);
    box.querySelector('.lightbox__prev').addEventListener('click', function () { show(index - 1); });
    box.querySelector('.lightbox__next').addEventListener('click', function () { show(index + 1); });
    box.addEventListener('click', function (e) {
        if (e.target === box) {
            close();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (box.hidden) {
            return;
        }
        if (e.key === 'Escape') { close(); }
        if (e.key === 'ArrowLeft' && !single) { show(index - 1); }
        if (e.key === 'ArrowRight' && !single) { show(index + 1); }
    });
})();
