<?php
declare(strict_types=1);
require dirname(__DIR__) . '/private/site.php';

security_headers();
header('Content-Type: text/plain; charset=utf-8');
if ($siteUrl === '') {
    echo "User-agent: *\nDisallow: /\n";
    return;
}

echo "User-agent: *\nDisallow: /api/\nSitemap: " . $siteUrl . "/sitemap.xml\n";
