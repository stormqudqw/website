<?php
require_once __DIR__ . '/../config.php';

// Текущая страница для подсветки активного пункта меню.
$current = basename($_SERVER['SCRIPT_NAME']);

$nav = [
    'index.php'    => 'Главная',
    'services.php' => 'Услуги',
    'team.php'     => 'Команда',
    'reviews.php'  => 'Отзывы',
    'contacts.php' => 'Контакты',
];

// Заголовок страницы можно задать в $page_title до подключения header.
$page_title = $page_title ?? COMPANY_NAME;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars(COMPANY_NAME) ?> — юридические услуги для бизнеса и частных лиц. Онлайн-консультация юриста.">
    <link rel="stylesheet" href="assets/css/style.css">
    <title><?= htmlspecialchars($page_title) ?></title>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="logo" href="index.php">
                <span class="logo-mark">ПС</span>
                <span class="logo-text"><?= htmlspecialchars(COMPANY_NAME) ?></span>
            </a>

            <button class="burger" aria-label="Меню" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="main-nav">
                <ul>
                    <?php foreach ($nav as $file => $label): ?>
                        <li>
                            <a href="<?= $file ?>"<?= $current === $file ? ' class="active"' : '' ?>>
                                <?= $label ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn btn-accent nav-cta" href="#" data-open-consult>Консультация</a>
            </nav>
        </div>
    </header>
