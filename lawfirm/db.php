<?php
/**
 * Подключение к БД (паттерн корневого db.php) с graceful degradation:
 * если MySQL недоступен, сайт продолжает работать на демо-контенте,
 * а $db_available = false.
 */

require_once __DIR__ . '/config.php';

$pdo = null;
$db_available = false;

try {
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    ]);

    // Автосоздание таблиц, чтобы сайт заводился без ручного импорта schema.sql.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS leads (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            service     VARCHAR(255) NOT NULL,
            name        VARCHAR(255) NOT NULL,
            phone       VARCHAR(64)  NOT NULL,
            email       VARCHAR(255) NOT NULL,
            sent_to_crm TINYINT(1)   NOT NULL DEFAULT 0,
            created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reviews (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            author     VARCHAR(255) NOT NULL,
            position   VARCHAR(255) NULL,
            text       TEXT         NOT NULL,
            rating     TINYINT      NOT NULL DEFAULT 5,
            created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db_available = true;
} catch (PDOException $e) {
    // Тихо переходим в режим без БД — страницы рендерятся на демо-данных.
    $db_available = false;
}
