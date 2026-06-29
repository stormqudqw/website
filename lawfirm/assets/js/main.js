/* Интерактив сайта: мобильное меню, модалка консультации, AJAX-отправка заявки. */
(function () {
    'use strict';

    /* ---- Мобильное (бургер) меню ---- */
    var burger = document.querySelector('.burger');
    var nav = document.querySelector('.main-nav');
    if (burger && nav) {
        burger.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---- Модальное окно консультации ---- */
    var modal = document.getElementById('consultModal');
    var form = document.getElementById('consultForm');
    var result = document.getElementById('consultResult');

    function openModal(service) {
        if (!modal) return;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        if (nav) { nav.classList.remove('open'); }
        // Предвыбор услуги (например, с кнопки на странице «Услуги»).
        if (service && form) {
            var select = form.querySelector('[name="service"]');
            if (select) {
                var matched = false;
                Array.prototype.forEach.call(select.options, function (opt) {
                    if (opt.value === service) { opt.selected = true; matched = true; }
                });
                if (!matched) {
                    var other = select.querySelector('option[value="Другое"]');
                    if (other) { other.selected = true; }
                }
            }
        }
        var first = modal.querySelector('select, input');
        if (first) { first.focus(); }
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
        document.body.style.overflow = '';
    }

    // Открытие по любому элементу с data-open-consult.
    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-open-consult]');
        if (opener) {
            e.preventDefault();
            openModal(opener.getAttribute('data-service'));
            return;
        }
        if (e.target.closest('[data-close-consult]')) {
            e.preventDefault();
            closeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.hidden) { closeModal(); }
    });

    /* ---- Валидация + AJAX-отправка ---- */
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            result.textContent = '';
            result.className = 'form-result';

            var fields = form.querySelectorAll('[required]');
            var valid = true;
            fields.forEach(function (f) {
                f.classList.remove('input-error');
                if (!f.value.trim()) { f.classList.add('input-error'); valid = false; }
            });
            var email = form.querySelector('[name="email"]');
            if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('input-error');
                valid = false;
            }
            if (!valid) {
                result.textContent = 'Заполните все поля корректно.';
                result.classList.add('err');
                return;
            }

            var submitBtn = form.querySelector('[type="submit"]');
            var originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Отправляем…';

            fetch('lead.php', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data && data.success) {
                        result.textContent = data.message || 'Заявка отправлена! Мы свяжемся с вами.';
                        result.classList.add('ok');
                        form.reset();
                    } else {
                        result.textContent = (data && data.message) || 'Не удалось отправить. Попробуйте позже.';
                        result.classList.add('err');
                    }
                })
                .catch(function () {
                    result.textContent = 'Ошибка сети. Попробуйте позже.';
                    result.classList.add('err');
                })
                .finally(function () {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
        });
    }
})();
