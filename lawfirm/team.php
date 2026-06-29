<?php
require_once __DIR__ . '/config.php';
$page_title = 'Команда — ' . COMPANY_NAME;
require __DIR__ . '/partials/header.php';

// Демо-команда (заказчик заменит фото и тексты).
$team = [
    ['name' => 'Анна Соколова',   'position' => 'Управляющий партнёр',      'about' => 'Корпоративное право и M&A, более 18 лет практики. Ведёт ключевые сделки компании.', 'initials' => 'АС'],
    ['name' => 'Дмитрий Орлов',   'position' => 'Партнёр, судебная практика', 'about' => 'Арбитражные споры и защита бизнеса. Свыше 400 выигранных дел в судах всех инстанций.', 'initials' => 'ДО'],
    ['name' => 'Елена Васильева', 'position' => 'Руководитель налоговой практики', 'about' => 'Налоговые споры и сопровождение проверок. Экс-сотрудник ФНС, кандидат юридических наук.', 'initials' => 'ЕВ'],
    ['name' => 'Игорь Петров',    'position' => 'Старший юрист',            'about' => 'Договорное право и взыскание задолженности. Сопровождает сделки с недвижимостью.', 'initials' => 'ИП'],
    ['name' => 'Мария Кузнецова', 'position' => 'Юрист по трудовому праву', 'about' => 'Кадровый аудит, трудовые споры, защита работодателей при проверках ГИТ.', 'initials' => 'МК'],
    ['name' => 'Сергей Новиков',  'position' => 'Юрист по банкротству',     'about' => 'Сопровождение банкротства и защита от субсидиарной ответственности.', 'initials' => 'СН'],
];
?>

<main>
    <section class="page-head">
        <div class="container">
            <p class="eyebrow">Команда</p>
            <h1>Наши специалисты</h1>
            <p class="page-head__lead">
                Практикующие юристы с профильной специализацией. С вашим делом
                работает тот, кто разбирается именно в этой области права.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cards-3 team-grid">
                <?php foreach ($team as $member): ?>
                    <article class="team-card">
                        <div class="team-card__photo" aria-hidden="true"><?= htmlspecialchars($member['initials']) ?></div>
                        <h3><?= htmlspecialchars($member['name']) ?></h3>
                        <p class="team-card__role"><?= htmlspecialchars($member['position']) ?></p>
                        <p class="team-card__about"><?= htmlspecialchars($member['about']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <h2>Готовы обсудить ваше дело</h2>
                <p>Запишитесь на консультацию к профильному специалисту.</p>
            </div>
            <a class="btn btn-accent btn-lg" href="#" data-open-consult>Записаться</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
