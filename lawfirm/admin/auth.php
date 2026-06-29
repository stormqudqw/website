<?php
/** Простая HTTP Basic авторизация для админ-панели. */
require_once __DIR__ . '/../config.php';

$user = $_SERVER['PHP_AUTH_USER'] ?? '';
$pass = $_SERVER['PHP_AUTH_PW'] ?? '';

if (!hash_equals(ADMIN_USER, $user) || !hash_equals(ADMIN_PASS, $pass)) {
    header('WWW-Authenticate: Basic realm="Admin"');
    http_response_code(401);
    echo 'Требуется авторизация.';
    exit;
}
