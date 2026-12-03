<?php
declare(strict_types=1);

function respond(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function validate_lead(array $form): array
{
    $isDriver = $form['service'] === 'driver';
    $fields = $isDriver
        ? ['name' => [2, 80], 'origin' => [3, 180], 'destination' => [3, 180]]
        : ['vehicle' => [2, 120], 'origin' => [2, 120], 'destination' => [2, 120]];
    $errors = [];
    $values = [];

    foreach ($fields as $key => [$min, $max]) {
        $value = is_string($form[$key] ?? null) ? trim($form[$key]) : '';
        $length = preg_match_all('/./us', $value);
        if ($length === false || $length < $min || $length > $max || preg_match('/[\p{Cc}]/u', $value)) {
            $errors[$key] = 'Укажите от ' . $min . ' до ' . $max . ' символов.';
        } else {
            $values[$key] = $value;
        }
    }

    $phone = is_string($form['phone'] ?? null) ? trim($form['phone']) : '';
    $digits = preg_replace('/[ ()\x{00A0}\x{202F}\x{2010}-\x{2015}-]/u', '', $phone);
    if ($digits === null || strlen($phone) > 40 || !preg_match('/^\+?[0-9]{10,15}$/D', $digits)) {
        $errors['phone'] = 'Укажите телефон с кодом города или страны.';
    } else {
        $values['phone'] = $digits;
    }

    $when = $form['when'] ?? null;
    $zone = new DateTimeZone('Europe/Moscow');
    $now = new DateTimeImmutable('now', $zone);
    $format = $isDriver ? 'Y-m-d\TH:i' : 'Y-m-d';
    if ($isDriver && $when === '') {
        $values['when'] = 'Как можно скорее';
    } elseif (is_string($when) && preg_match($isDriver ? '/^[0-9]{4}-[0-9]{2}-[0-9]{2}T[0-9]{2}:[0-9]{2}$/D' : '/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $when)) {
        $date = DateTimeImmutable::createFromFormat('!' . $format, $when, $zone);
        if (!$date || $date->format($format) !== $when || $when < $now->format($format)) {
            $errors['when'] = $isDriver ? 'Укажите текущую или будущую дату и время по Москве.' : 'Укажите сегодняшнюю или будущую дату.';
        } else {
            $values['when'] = $date->format($isDriver ? 'd.m.Y H:i' : 'd.m.Y') . ($isDriver ? ' (Москва)' : '');
        }
    } else {
        $errors['when'] = $isDriver ? 'Проверьте дату и время.' : 'Укажите желаемую дату перегона.';
    }

    if (($form['accept'] ?? false) !== true) {
        $errors['accept'] = 'Подтвердите согласие для отправки заявки.';
    }

    return [$values, $errors];
}

function deliver_lead(string $service, array $values, string $requestId, array $settings): string
{
    $path = __DIR__ . '/data';
    if (!is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) {
        throw new RuntimeException('Request storage unavailable');
    }

    $lock = @fopen($path . '/delivery.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Request lock unavailable');
    }

    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Request log could not be locked');
        }

        $receiptPath = $path . '/delivery.json';
        $raw = is_file($receiptPath) ? @file_get_contents($receiptPath) : '{}';
        $entries = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($entries)) {
            throw new RuntimeException('Request log could not be read');
        }

        $now = time();
        $client = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . __DIR__);
        $recent = 0;
        foreach ($entries as $id => $entry) {
            if ($entry['time'] <= $now - 86400) {
                unset($entries[$id]);
            } elseif ($id === $requestId) {
                return 'sent';
            } elseif ($entry['client'] === $client && $entry['time'] > $now - 600) {
                $recent++;
            }
        }

        if ($recent >= 8) {
            return 'limited';
        }

        $isDriver = $service === 'driver';
        $serviceTitle = $isDriver ? 'Трезвый водитель' : 'Перегон автомобилей';
        $rows = $isDriver
            ? ['Имя' => $values['name'], 'Адрес подачи' => $values['origin'], 'Адрес назначения' => $values['destination'], 'Дата и время' => $values['when']]
            : ['Автомобиль' => $values['vehicle'], 'Город отправления' => $values['origin'], 'Город назначения' => $values['destination'], 'Желаемая дата' => $values['when']];
        $rows['Телефон'] = $values['phone'];
        $lines = [$serviceTitle, 'Заявка ' . strtoupper(substr($requestId, 0, 8)), ''];
        foreach ($rows as $label => $value) {
            $lines[] = $label . ': ' . $value;
        }

        $subject = '=?UTF-8?B?' . base64_encode('Новая заявка — ' . $serviceTitle) . '?=';
        $headers = [
            'From' => $settings['mail_from'],
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'quoted-printable',
        ];
        if (!@mail($settings['mail_to'], $subject, quoted_printable_encode(implode("\r\n", $lines)), $headers)) {
            throw new RuntimeException('Mail transport did not accept the message');
        }

        $entries[$requestId] = ['time' => $now, 'client' => $client];
        $json = json_encode($entries, JSON_THROW_ON_ERROR);
        $pendingPath = $receiptPath . '.next';
        if (@file_put_contents($pendingPath, $json) !== strlen($json) || !@rename($pendingPath, $receiptPath)) {
            error_log('Pilot lead delivery: message accepted, receipt could not be persisted');
        }
        return 'sent';
    } finally {
        fclose($lock);
    }
}
