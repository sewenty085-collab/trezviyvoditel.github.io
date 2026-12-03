<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$public = dirname(__DIR__) . '/public';
$routes = [
    '/' => '/index.php', '/trezvyy-voditel/' => '/trezvyy-voditel/index.php',
    '/peregon-avtomobiley/' => '/peregon-avtomobiley/index.php', '/privacy/' => '/privacy/index.php',
    '/robots.txt' => '/robots.php', '/sitemap.xml' => '/sitemap.php',
];

if (isset($routes[$path])) {
    header('X-Pilot-Preview: 1');
    require $public . $routes[$path];
    return true;
}
if (is_string($path) && isset($routes[$path . '/'])) {
    header('Location: ' . $path . '/', true, 301);
    return true;
}

$decoded = is_string($path) ? rawurldecode($path) : '';
$file = $decoded !== '' && !str_contains($decoded, "\0") ? realpath($public . $decoded) : false;
$root = realpath($public);
if ($file && $root && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) && !str_starts_with(basename($file), '.')) {
    return false;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo 'Страница не найдена.';
