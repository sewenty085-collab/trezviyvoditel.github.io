<?php
declare(strict_types=1);

function public_origin(string $url): string
{
    $url = rtrim($url, '/');
    return preg_match('~^https://[a-z0-9][a-z0-9.-]*\.[a-z0-9-]+$~iD', $url) ? strtolower($url) : '';
}

function security_headers(?string $nonce = null, bool $analytics = false): void
{
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');

    $rules = ["default-src 'none'", "frame-ancestors 'none'", "base-uri 'none'", "form-action 'self'"];
    if ($nonce !== null) {
        $metrica = $analytics ? ' https://mc.yandex.ru https://mc.yandex.com' : '';
        $metricaScripts = $analytics ? ' https://yastatic.net' : '';
        $rules[] = "script-src 'self' 'nonce-{$nonce}'" . $metrica . $metricaScripts;
        $rules[] = "style-src 'self'";
        $rules[] = "font-src 'self'";
        $rules[] = "img-src 'self'" . $metrica;
        $rules[] = "connect-src 'self'" . $metrica;
    }
    header('Content-Security-Policy: ' . implode('; ', $rules));

    if (in_array($_SERVER['HTTPS'] ?? '', ['on', '1'], true)) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

function request_from_site(string $siteUrl): bool
{
    $fetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
    if ($fetchSite !== '' && !in_array($fetchSite, ['same-origin', 'none'], true)) {
        return false;
    }

    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') {
        return true;
    }

    if (PHP_SAPI === 'cli-server') {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
        return preg_match('/^(localhost|127\.0\.0\.1|\[::1\]):[0-9]{2,5}$/D', $host) === 1
            && $origin === 'http://' . $host;
    }
    return $siteUrl !== '' && $origin === $siteUrl;
}

if (PHP_SAPI !== 'cli-server') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
