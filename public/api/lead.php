<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/private/leads.php';
require dirname(__DIR__, 2) . '/private/http.php';

security_headers();
header('X-Robots-Tag: noindex');
$settings = require dirname(__DIR__, 2) . '/private/settings.php';
$siteUrl = public_origin($settings['site_url']);

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, ['message' => 'Для отправки заявки заполните форму.']);
}

if (!request_from_site($siteUrl)) {
    respond(403, ['message' => 'Откройте форму заказа на сайте и попробуйте ещё раз.']);
}

$contentType = explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0];
if (strtolower(trim($contentType)) !== 'application/json') {
    respond(415, ['message' => 'Откройте форму заказа на сайте и попробуйте ещё раз.']);
}

$stream = fopen('php://input', 'rb');
$raw = fread($stream, 8193);
fclose($stream);
if ($raw === false || strlen($raw) > 8192) {
    respond(413, ['message' => 'Заявка слишком большая. Проверьте длину полей.']);
}

try {
    $form = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
} catch (JsonException) {
    respond(400, ['message' => 'Не удалось прочитать заявку. Попробуйте ещё раз.']);
}

if (!is_array($form) || !in_array($form['service'] ?? '', ['driver', 'transfer'], true)) {
    respond(422, ['message' => 'Выберите услугу.']);
}

if (($form['website'] ?? '') !== '') {
    respond(422, ['message' => 'Не удалось принять заявку. Заполните форму повторно.']);
}

$requestId = $form['requestId'] ?? '';
if (!is_string($requestId) || !preg_match('/^[a-f0-9]{32}$/D', $requestId)) {
    respond(400, ['message' => 'Обновите страницу и попробуйте ещё раз.']);
}

[$values, $errors] = validate_lead($form);
if ($errors !== []) {
    respond(422, ['message' => 'Проверьте выделенные поля.', 'fields' => $errors]);
}

if (PHP_SAPI === 'cli-server' && getenv('PILOT_PRODUCTION_TEST') !== '1') {
    respond(200, ['ok' => true, 'preview' => true]);
}

if (!$settings['mail_enabled'] || $siteUrl === '' || !filter_var($settings['mail_from'], FILTER_VALIDATE_EMAIL)
    || !filter_var($settings['mail_to'], FILTER_VALIDATE_EMAIL)) {
    respond(503, ['message' => 'Отправка заявок временно недоступна. Пожалуйста, позвоните нам.']);
}

try {
    $result = deliver_lead($form['service'], $values, $requestId, $settings);
} catch (RuntimeException $error) {
    error_log('Pilot lead delivery: ' . $error->getMessage());
    respond(503, ['message' => 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.']);
}

if ($result === 'limited') {
    header('Retry-After: 600');
    respond(429, ['message' => 'Слишком много попыток. Попробуйте позже или позвоните нам.']);
}

respond(200, ['ok' => true, 'preview' => false]);
