<?php
require_once __DIR__ . '/db.php';
$page_title = 'Отзывы — ' . COMPANY_NAME;

// Отзывы из БД; если БД недоступна или пуста — показываем демо-отзывы.
$reviews = [];
if ($db_available) {
    $reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();
}

if (empty($reviews)) {
    $reviews = [
        ['author' => 'ООО «ТехноЛайн»',  'position' => 'Генеральный директор', 'text' => 'Сопровождали сделку по покупке доли в компании. Все риски выявили заранее, сделка прошла без сюрпризов. Рекомендуем.', 'rating' => 5, 'created_at' => '2025-11-12'],
        ['author' => 'Ирина М.',          'position' => 'Частный клиент',        'text' => 'Помогли выиграть трудовой спор с бывшим работодателем. Чёткая работа, всё объяснили простым языком.', 'rating' => 5, 'created_at' => '2025-10-03'],
        ['author' => 'ИП Кузнецов А.В.', 'position' => 'Предприниматель',       'text' => 'Обжаловали доначисления по налоговой проверке. Сумму снизили в несколько раз. Спасибо налоговой практике!', 'rating' => 5, 'created_at' => '2025-09-21'],
        ['author' => 'Группа «Вектор»',   'position' => 'Финансовый директор',   'text' => 'Взыскали крупную задолженность с контрагента через суд. Деньги вернули, юристы держали в курсе на каждом этапе.', 'rating' => 5, 'created_at' => '2025-08-15'],
    ];
}

require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-head">
        <div class="container">
            <p class="eyebrow">Отзывы</p>
            <h1>Что говорят клиенты</h1>
            <p class="page-head__lead">
                Реальные истории компаний и частных лиц, которым мы помогли
                решить правовые задачи.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cards-3 reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card">
                        <div class="review-card__stars" aria-label="Оценка <?= (int)($review['rating'] ?? 5) ?> из 5">
                            <?= str_repeat('★', max(0, min(5, (int)($review['rating'] ?? 5)))) ?><?= str_repeat('☆', 5 - max(0, min(5, (int)($review['rating'] ?? 5)))) ?>
                        </div>
                        <p class="review-card__text">«<?= htmlspecialchars($review['text']) ?>»</p>
                        <div class="review-card__author">
                            <strong><?= htmlspecialchars($review['author']) ?></strong>
                            <?php if (!empty($review['position'])): ?>
                                <span><?= htmlspecialchars($review['position']) ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <h2>Хотите такой же результат?</h2>
                <p>Начните с бесплатной консультации.</p>
            </div>
            <a class="btn btn-accent btn-lg" href="#" data-open-consult>Оставить заявку</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
