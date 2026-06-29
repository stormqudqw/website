<?php
require_once __DIR__ . '/config.php';
$page_title = 'Контакты — ' . COMPANY_NAME;
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-head">
        <div class="container">
            <p class="eyebrow">Контакты</p>
            <h1>Как с нами связаться</h1>
            <p class="page-head__lead">
                Приезжайте в офис или оставьте заявку — мы свяжемся с вами
                в удобное время.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contacts-grid">
            <div class="contacts-info">
                <div class="contact-item">
                    <span class="contact-item__label">Адрес</span>
                    <span class="contact-item__value"><?= htmlspecialchars(COMPANY_ADDRESS) ?></span>
                </div>
                <div class="contact-item">
                    <span class="contact-item__label">Телефон</span>
                    <a class="contact-item__value" href="tel:<?= preg_replace('/[^+\d]/', '', COMPANY_PHONE) ?>"><?= htmlspecialchars(COMPANY_PHONE) ?></a>
                </div>
                <div class="contact-item">
                    <span class="contact-item__label">Email</span>
                    <a class="contact-item__value" href="mailto:<?= htmlspecialchars(COMPANY_EMAIL) ?>"><?= htmlspecialchars(COMPANY_EMAIL) ?></a>
                </div>
                <div class="contact-item">
                    <span class="contact-item__label">Режим работы</span>
                    <span class="contact-item__value">Пн–Пт 9:00–19:00</span>
                </div>
                <a class="btn btn-accent" href="#" data-open-consult>Заказать консультацию</a>
            </div>

            <div class="contacts-map">
                <!-- Карта проезда. Заказчик заменит на свой адрес/координаты. -->
                <iframe
                    title="Карта проезда"
                    src="https://yandex.ru/map-widget/v1/?ll=37.611347%2C55.760241&z=16&pt=37.611347,55.760241,pm2rdm"
                    width="100%" height="420" frameborder="0" allowfullscreen
                    style="border:0;border-radius:12px;"></iframe>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
