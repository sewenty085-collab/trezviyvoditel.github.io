<?php
declare(strict_types=1);
require dirname(__DIR__) . '/private/site.php';

security_headers();
if ($siteUrl === '') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Карта сайта будет доступна после настройки домена.';
    return;
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <?php foreach (['/', ...array_values(SERVICE_PATHS)] as $path): ?>
  <url><loc><?= h($siteUrl . $path) ?></loc></url>
  <?php endforeach; ?>
</urlset>
