<?php
require_once __DIR__ . '/config.php';
$page_title = 'Услуги — ' . COMPANY_NAME;
require __DIR__ . '/partials/header.php';

// Описания услуг (демо-контент, заказчик заменит). Ключ совпадает с SERVICES.
$descriptions = [
    'Корпоративное право'   => 'Регистрация и реорганизация компаний, корпоративные споры, сопровождение сделок M&A, защита прав участников.',
    'Договорное право'      => 'Разработка и экспертиза договоров, претензионная работа, взыскание задолженности, сопровождение исполнения.',
    'Налоговые споры'       => 'Обжалование решений налоговых органов, сопровождение проверок, оптимизация налоговой нагрузки в рамках закона.',
    'Трудовые споры'        => 'Защита работодателя и работника, кадровый аудит, споры об увольнении и взыскании, охрана труда.',
    'Недвижимость и земля'  => 'Сопровождение сделок с недвижимостью, оформление прав, споры о границах и правах собственности.',
    'Банкротство'           => 'Сопровождение процедур банкротства физических и юридических лиц, защита от субсидиарной ответственности.',
    'Семейное право'        => 'Расторжение брака, раздел имущества, споры о детях, алименты, брачные договоры.',
    'Защита бизнеса в суде' => 'Представительство в арбитражных судах и судах общей юрисдикции на всех стадиях процесса.',
];

// Иконки для услуг (по порядку SERVICES).
$icons = ['🏢','📄','🧾','👔','🏠','📉','👪','⚖️'];
?>

<main>
    <section class="page-head">
        <div class="container">
            <p class="eyebrow">Услуги</p>
            <h1>Юридические услуги</h1>
            <p class="page-head__lead">
                Полный спектр правовой поддержки. Выберите направление —
                и закажите консультацию по конкретной задаче.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cards-3 services-grid">
                <?php foreach (SERVICES as $i => $service): ?>
                    <article class="service-card">
                        <div class="service-card__icon"><?= $icons[$i] ?? '⚖️' ?></div>
                        <h3><?= htmlspecialchars($service) ?></h3>
                        <p><?= htmlspecialchars($descriptions[$service] ?? '') ?></p>
                        <a class="btn btn-outline btn-block"
                           href="#"
                           data-open-consult
                           data-service="<?= htmlspecialchars($service) ?>">
                            Заказать консультацию
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <h2>Вашей задачи нет в списке?</h2>
                <p>Опишите ситуацию — подберём подходящего специалиста.</p>
            </div>
            <a class="btn btn-accent btn-lg" href="#" data-open-consult>Задать вопрос юристу</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
