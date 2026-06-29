<?php require_once __DIR__ . '/../config.php'; ?>

<!-- Плавающая кнопка: заметна на всех страницах (ТЗ п.7) -->
<button class="consult-fab" data-open-consult aria-label="Заказать консультацию">
    <span class="consult-fab__icon">✎</span>
    <span class="consult-fab__text">Консультация</span>
</button>

<!-- Модальное окно формы консультации -->
<div class="modal" id="consultModal" hidden>
    <div class="modal__overlay" data-close-consult></div>
    <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="consultTitle">
        <button class="modal__close" data-close-consult aria-label="Закрыть">&times;</button>
        <h3 id="consultTitle">Бесплатная консультация юриста</h3>
        <p class="modal__lead">Оставьте заявку — перезвоним в течение 15 минут.</p>

        <form id="consultForm" novalidate>
            <label>
                Услуга
                <select name="service" required>
                    <option value="" disabled selected>Выберите услугу</option>
                    <?php foreach (SERVICES as $service): ?>
                        <option value="<?= htmlspecialchars($service) ?>"><?= htmlspecialchars($service) ?></option>
                    <?php endforeach; ?>
                    <option value="Другое">Другое</option>
                </select>
            </label>
            <label>
                Имя
                <input type="text" name="name" placeholder="Как к вам обращаться" required>
            </label>
            <label>
                Телефон
                <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required>
            </label>
            <label>
                Email
                <input type="email" name="email" placeholder="you@example.com" required>
            </label>

            <button type="submit" class="btn btn-accent btn-block">Отправить заявку</button>
            <p class="form-note">Нажимая кнопку, вы соглашаетесь с обработкой персональных данных.</p>
            <div class="form-result" id="consultResult" role="status"></div>
        </form>
    </div>
</div>
