<?php
require __DIR__ . '/auth.php';
require_once __DIR__ . '/../db.php';

$leads = [];
$reviews = [];
$dbError = !$db_available;

if ($db_available) {
    $leads   = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC")->fetchAll();
    $reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админка — <?= htmlspecialchars(COMPANY_NAME) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f6fa; color: #1c1c1c; }
        .wrap { max-width: 1100px; margin: 0 auto; padding: 30px 20px 80px; }
        h1 { font-size: 24px; }
        h2 { margin-top: 40px; }
        table { border-collapse: collapse; width: 100%; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.05); }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eef0f4; font-size: 14px; }
        th { background: #1a2b4a; color: #fff; }
        tr:hover td { background: #fafbfc; }
        .tag { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 12px; }
        .tag.ok { background: #e3f6e9; color: #1a7f37; }
        .tag.no { background: #fdeaea; color: #c0392b; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; border: 0; cursor: pointer; }
        .btn-add { background: #c9a24b; color: #fff; }
        .btn-rem { background: #fdeaea; color: #c0392b; }
        .empty { color: #888; padding: 16px 0; }
        .notice { background: #fff3cd; border: 1px solid #ffe69c; padding: 14px; border-radius: 8px; }
        .stars { color: #c9a24b; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Админ-панель · <?= htmlspecialchars(COMPANY_NAME) ?></h1>

        <?php if ($dbError): ?>
            <p class="notice">База данных недоступна. Проверьте параметры подключения в <code>config.php</code>.</p>
        <?php endif; ?>

        <h2>Заявки на консультацию (<?= count($leads) ?>)</h2>
        <?php if ($leads): ?>
            <table>
                <tr><th>#</th><th>Дата</th><th>Услуга</th><th>Имя</th><th>Телефон</th><th>Email</th><th>CRM</th></tr>
                <?php foreach ($leads as $i => $lead): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($lead['created_at']) ?></td>
                        <td><?= htmlspecialchars($lead['service']) ?></td>
                        <td><?= htmlspecialchars($lead['name']) ?></td>
                        <td><?= htmlspecialchars($lead['phone']) ?></td>
                        <td><?= htmlspecialchars($lead['email']) ?></td>
                        <td><?= $lead['sent_to_crm'] ? '<span class="tag ok">отправлено</span>' : '<span class="tag no">только БД</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">Заявок пока нет.</p>
        <?php endif; ?>

        <h2>Отзывы (<?= count($reviews) ?>)</h2>
        <p><a class="btn btn-add" href="review-add.php">+ Добавить отзыв</a></p>
        <?php if ($reviews): ?>
            <table>
                <tr><th>#</th><th>Автор</th><th>Должность</th><th>Текст</th><th>Оценка</th><th>Дата</th><th></th></tr>
                <?php foreach ($reviews as $i => $review): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($review['author']) ?></td>
                        <td><?= htmlspecialchars($review['position'] ?? '') ?></td>
                        <td><?= htmlspecialchars($review['text']) ?></td>
                        <td class="stars"><?= str_repeat('★', max(0, min(5, (int)$review['rating']))) ?></td>
                        <td><?= htmlspecialchars($review['created_at']) ?></td>
                        <td><a class="btn btn-rem" href="review-remove.php?id=<?= (int)$review['id'] ?>" onclick="return confirm('Удалить отзыв?')">Удалить</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">Отзывов пока нет. На сайте показываются демонстрационные отзывы, пока вы не добавите свои.</p>
        <?php endif; ?>
    </div>
</body>
</html>
