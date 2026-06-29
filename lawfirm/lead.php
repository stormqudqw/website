<?php
/**
 * AJAX-эндпоинт приёма заявки на консультацию.
 * 1) Валидирует поля (паттерн feedback.php).
 * 2) Если задан BITRIX24_WEBHOOK — отправляет лид в CRM (crm.lead.add).
 * 3) Всегда дублирует заявку в БД (резерв, заявки не теряются).
 * Возвращает JSON: { success: bool, message: string }.
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

function respond($success, $message) {
    echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Метод не поддерживается.');
}

$service = trim($_POST['service'] ?? '');
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');

// Валидация.
if ($service === '' || $name === '' || $phone === '' || $email === '') {
    respond(false, 'Пожалуйста, заполните все поля.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Укажите корректный email.');
}

/**
 * Отправка лида в Bitrix24 через входящий вебхук (crm.lead.add).
 * @return bool успех вызова CRM
 */
function sendToBitrix24($service, $name, $phone, $email) {
    if (BITRIX24_WEBHOOK === '') {
        return false; // CRM не настроена — работаем на резерве (БД).
    }

    $url = rtrim(BITRIX24_WEBHOOK, '/') . '/crm.lead.add.json';
    $payload = [
        'fields' => [
            'TITLE'   => 'Заявка с сайта: ' . $service,
            'NAME'    => $name,
            'COMMENTS'=> 'Услуга: ' . $service,
            'PHONE'   => [['VALUE' => $phone, 'VALUE_TYPE' => 'WORK']],
            'EMAIL'   => [['VALUE' => $email, 'VALUE_TYPE' => 'WORK']],
            'SOURCE_ID' => 'WEB',
        ],
        'params' => ['REGISTER_SONET_EVENT' => 'Y'],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        return false;
    }
    $data = json_decode($response, true);
    return isset($data['result']); // Bitrix24 вернул ID созданного лида.
}

$sentToCrm = sendToBitrix24($service, $name, $phone, $email);

// Резервное сохранение в БД (если БД доступна).
if ($db_available) {
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO leads (service, name, phone, email, sent_to_crm) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$service, $name, $phone, $email, $sentToCrm ? 1 : 0]);
    } catch (PDOException $e) {
        // Если и БД, и CRM недоступны — сообщаем об ошибке.
        if (!$sentToCrm) {
            respond(false, 'Временная ошибка. Позвоните нам: ' . COMPANY_PHONE);
        }
    }
}

if (!$sentToCrm && !$db_available) {
    respond(false, 'Временная ошибка. Позвоните нам: ' . COMPANY_PHONE);
}

respond(true, 'Спасибо! Заявка принята — мы свяжемся с вами в ближайшее время.');
