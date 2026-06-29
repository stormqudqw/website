<?php
require __DIR__ . '/auth.php';
require_once __DIR__ . '/../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author   = trim($_POST['author'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $text     = trim($_POST['text'] ?? '');
    $rating   = (int)($_POST['rating'] ?? 5);
    $rating   = max(1, min(5, $rating));

    if ($author === '' || $text === '') {
        $error = 'Заполните имя автора и текст отзыва.';
    } elseif (!$db_available) {
        $error = 'База данных недоступна — отзыв не сохранён.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reviews (author, position, text, rating) VALUES (?, ?, ?, ?)");
        $stmt->execute([$author, $position ?: null, $text, $rating]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить отзыв</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6fa; margin: 0; }
        .box { max-width: 520px; margin: 40px auto; background: #fff; padding: 32px; border-radius: 10px; box-shadow: 0 2px 14px rgba(0,0,0,.06); }
        h1 { font-size: 22px; margin-top: 0; }
        label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 16px; }
        input, textarea, select { width: 100%; margin-top: 6px; padding: 11px; border: 1px solid #dcdfe6; border-radius: 6px; font: inherit; }
        .btn { padding: 11px 22px; border: 0; border-radius: 6px; background: #c9a24b; color: #fff; font: inherit; cursor: pointer; }
        .back { display: inline-block; margin-left: 12px; color: #1a2b4a; }
        .err { background: #fdeaea; color: #c0392b; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Добавить отзыв</h1>
        <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Автор<input type="text" name="author" required value="<?= htmlspecialchars($_POST['author'] ?? '') ?>"></label>
            <label>Должность / компания (необязательно)<input type="text" name="position" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>"></label>
            <label>Текст отзыва<textarea name="text" rows="5" required><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea></label>
            <label>Оценка
                <select name="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>"<?= ($i === 5) ? ' selected' : '' ?>><?= str_repeat('★', $i) ?> (<?= $i ?>)</option>
                    <?php endfor; ?>
                </select>
            </label>
            <button class="btn" type="submit">Сохранить</button>
            <a class="back" href="index.php">← Назад</a>
        </form>
    </div>
</body>
</html>
