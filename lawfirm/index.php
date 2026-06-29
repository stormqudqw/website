<?php
require_once __DIR__ . '/config.php';
$page_title = COMPANY_NAME . ' — юридические услуги для бизнеса и частных лиц';
require __DIR__ . '/partials/header.php';
?>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-content">
                <p class="eyebrow">Юридическая компания · с 2008 года</p>
                <h1>Защищаем ваши интересы<br>с правовой точностью</h1>
                <p class="hero-lead">
                    Комплексное юридическое сопровождение бизнеса и частных лиц.
                    Прозрачные условия, понятные сроки, результат, закреплённый в документах.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-accent" href="#" data-open-consult>Заказать консультацию</a>
                    <a class="btn btn-ghost" href="services.php">Наши услуги</a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat"><span class="stat__num">16</span><span class="stat__label">лет практики</span></div>
                <div class="stat"><span class="stat__num">1200+</span><span class="stat__label">выигранных дел</span></div>
                <div class="stat"><span class="stat__num">98%</span><span class="stat__label">дел в пользу клиента</span></div>
            </div>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Почему клиенты выбирают нас</h2>
            <div class="cards-3">
                <article class="feature">
                    <div class="feature__icon">⚖️</div>
                    <h3>Экспертиза</h3>
                    <p>Юристы с профильной специализацией в каждой отрасли права — вы работаете с тем, кто знает вашу тему.</p>
                </article>
                <article class="feature">
                    <div class="feature__icon">🛡️</div>
                    <h3>Гарантии в договоре</h3>
                    <p>Фиксируем объём работ, сроки и стоимость письменно. Никаких скрытых доплат по ходу дела.</p>
                </article>
                <article class="feature">
                    <div class="feature__icon">⏱️</div>
                    <h3>Скорость реакции</h3>
                    <p>Отвечаем на заявку в течение 15 минут в рабочее время и подключаемся к срочным вопросам.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- О компании -->
    <section class="section section--muted">
        <div class="container two-col">
            <div>
                <h2 class="section-title">О компании</h2>
                <p>
                    «Правовой Стандарт» — команда практикующих юристов, которая
                    сопровождает компании и частных клиентов с 2008 года. Мы ведём
                    дела в области корпоративного, договорного, налогового и
                    трудового права, защищаем бизнес в судах всех инстанций.
                </p>
                <p>
                    Наш подход — это не разовая консультация, а выстроенная правовая
                    защита: мы предупреждаем риски заранее и доводим каждое дело до
                    измеримого результата.
                </p>
                <a class="btn btn-outline" href="team.php">Познакомиться с командой</a>
            </div>
            <ul class="check-list">
                <li>Бесплатная первичная консультация</li>
                <li>Работа по договору и с отчётностью</li>
                <li>Сопровождение сделок «под ключ»</li>
                <li>Представительство в суде и госорганах</li>
                <li>Конфиденциальность на всех этапах</li>
            </ul>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <h2>Не уверены, с чего начать?</h2>
                <p>Опишите ситуацию — подберём услугу и оценим перспективы бесплатно.</p>
            </div>
            <a class="btn btn-accent btn-lg" href="#" data-open-consult>Получить консультацию</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
