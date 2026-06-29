<?php
require __DIR__ . '/auth.php';
require_once __DIR__ . '/../db.php';

if ($db_available && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
}

header('Location: index.php');
