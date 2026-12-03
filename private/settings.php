<?php
declare(strict_types=1);

$settings = [
    'site_url' => '',
    'metrica_id' => '',
    'mail_to' => '',
    'mail_from' => '',
    'mail_enabled' => false,
    'operator' => '',
];

$local = __DIR__ . '/settings.local.php';
return is_file($local) ? array_replace($settings, require $local) : $settings;
