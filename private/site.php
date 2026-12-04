<?php
declare(strict_types=1);
require_once __DIR__ . '/http.php';

const SERVICE_PATHS = [
    'driver' => '/trezvyy-voditel/',
    'transfer' => '/peregon-avtomobiley/',
];

$settings = require __DIR__ . '/settings.php';
$content = json_decode(file_get_contents(__DIR__ . '/content.json'), true, flags: JSON_THROW_ON_ERROR);
$siteUrl = public_origin($settings['site_url']);
$metricaId = $siteUrl !== '' && preg_match('/^[1-9][0-9]{0,11}$/D', $settings['metrica_id']) ? $settings['metrica_id'] : '';
$contacts = [
    'phone' => 'tel:' . $content['phone'],
    'whatsapp' => 'https://wa.me/' . rawurlencode($content['whatsapp']),
    'telegram' => 'https://t.me/' . rawurlencode($content['telegram']),
];

function h(string|int $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function emphasize(string $text): string
{
    $places = 'Москв(?:а|е|у|ы|ой)|Московск(?:ая|ой|ую) област(?:ь|и|ью)|МО|Росси(?:я|и|ю|ей)|СНГ';
    $services = 'стоимост(?:ь|и) услуг[аи]?|перегон(?:а|у|е|ом)? автомобил(?:я|ей)|корпоративн[а-яё]+';
    $escaped = h($text);
    return preg_replace('/(?<!\p{L})(?:' . $places . '|' . $services . ')(?!\p{L})/iu', '<strong class="accent">$0</strong>', $escaped) ?? $escaped;
}

function icon(string $name, string $class = ''): void
{
    printf('<svg class="icon %s" aria-hidden="true"><use href="/assets/icons.svg#%s"/></svg>', h($class), h($name));
}

function priced_text(string $text): string
{
    global $content;
    $amount = number_format($content['driver']['price'], 0, ',', "\u{202F}");
    return str_replace('{driverRate}', "от {$amount}\u{00A0}₽ в час", $text);
}

function page_schema(string $pagePath): array
{
    global $content, $siteUrl, $contacts;

    $home = $siteUrl . '/';
    $providerId = $home . '#organization';
    $websiteId = $home . '#website';
    $provider = [
        '@type' => 'Organization', '@id' => $providerId, 'name' => $content['name'], 'url' => $home,
        'logo' => $siteUrl . '/assets/driver-mark.svg', 'telephone' => $content['phone'],
        'sameAs' => [$contacts['telegram']],
    ];
    $services = [
        'driver' => [
            '@type' => 'Service', '@id' => $siteUrl . SERVICE_PATHS['driver'] . '#service',
            'url' => $siteUrl . SERVICE_PATHS['driver'], 'name' => $content['driver']['pageHeading'],
            'areaServed' => ['Москва', 'Московская область'], 'provider' => ['@id' => $providerId],
            'offers' => ['@type' => 'Offer', 'priceSpecification' => [
                '@type' => 'UnitPriceSpecification', 'minPrice' => $content['driver']['price'],
                'priceCurrency' => 'RUB', 'unitCode' => 'HUR',
            ]],
        ],
        'transfer' => [
            '@type' => 'Service', '@id' => $siteUrl . SERVICE_PATHS['transfer'] . '#service',
            'url' => $siteUrl . SERVICE_PATHS['transfer'], 'name' => $content['transfer']['pageHeading'],
            'areaServed' => ['Россия', 'СНГ'], 'provider' => ['@id' => $providerId],
        ],
    ];

    $service = array_search($pagePath, SERVICE_PATHS, true);
    if ($service === false) {
        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebSite', '@id' => $websiteId, 'name' => $content['name'], 'url' => $home, 'inLanguage' => 'ru'],
                $provider, $services['driver'], $services['transfer'],
            ],
        ];
    }

    $url = $siteUrl . $pagePath;
    return [
        '@context' => 'https://schema.org',
        '@graph' => [
            $provider, $services[$service],
            [
                '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url,
                'name' => $content[$service]['pageHeading'], 'inLanguage' => 'ru',
                'isPartOf' => ['@id' => $websiteId], 'mainEntity' => ['@id' => $services[$service]['@id']],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => $home],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $content[$service]['title'], 'item' => $url],
                ],
            ],
        ],
    ];
}

function page_head(string $pagePath = '/'): void
{
    global $content, $siteUrl, $metricaId;

    $name = $content['name'];
    $service = array_search($pagePath, SERVICE_PATHS, true);
    $indexable = $pagePath === '/' || $service !== false;
    $seo = match (true) {
        $pagePath === '/' => $content['seo'],
        $service !== false => $content[$service]['seo'],
        default => ['title' => 'Данные заявки — ' . $name, 'description' => 'Как используются данные из формы заказа.'],
    };
    $title = $seo['title'];
    $description = priced_text($seo['description']);
    $canonical = $siteUrl !== '' ? $siteUrl . $pagePath : '';
    $socialImage = '/assets/social-' . ($service ?: 'home') . '.jpg';
    $imageAlt = $service !== false ? $content[$service]['imageAlt'] : $content['hero']['imageAlt'];
    $nonce = bin2hex(random_bytes(16));
    security_headers($nonce, $metricaId !== '');
    ?>
<!doctype html>
<html lang="ru"<?php if ($metricaId !== ''): ?> data-metrica-id="<?= h($metricaId) ?>"<?php endif; ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10161f">
  <title><?= h($title) ?></title>
  <meta name="description" content="<?= h($description) ?>">
  <?php if ($canonical !== ''): ?>
  <link rel="canonical" href="<?= h($canonical) ?>">
  <?php endif; ?>
  <?php if (!$indexable || $siteUrl === ''): ?>
  <meta name="robots" content="noindex, follow">
  <?php endif; ?>
  <meta property="og:locale" content="ru_RU">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= h($name) ?>">
  <meta property="og:title" content="<?= h($title) ?>">
  <meta property="og:description" content="<?= h($description) ?>">
  <?php if ($canonical !== ''): ?>
  <meta property="og:url" content="<?= h($canonical) ?>">
  <meta property="og:image" content="<?= h($siteUrl . $socialImage) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= h($imageAlt) ?>">
    <?php if ($indexable): ?>
  <script type="application/ld+json" nonce="<?= h($nonce) ?>"><?= json_encode(page_schema($pagePath), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?></script>
    <?php endif; ?>
  <?php endif; ?>
  <link rel="icon" href="/assets/driver-mark.svg" type="image/svg+xml">
  <link rel="preload" href="/assets/manrope-cyrillic-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/assets/site.css">
  <script type="module" src="/assets/site.js"></script>
</head>
    <?php
}

function brand(): void
{
    global $content;
    ?>
    <a class="brand" href="/" aria-label="<?= h($content['name']) ?>, главная">
      <img src="/assets/driver-mark.svg" alt="" width="42" height="42">
      <span><?= h($content['name']) ?></span>
    </a>
    <?php
}

function site_header(bool $home, ?string $service = null): void
{
    global $content, $contacts;
    $prefix = $home ? '' : '/';
    $orderLink = $home || $service !== null ? '#order' : '/#order';
    $orderService = $service ?? 'driver';
    $navigation = [
        $prefix . '#services' => 'Услуги',
        $prefix . '#reviews' => 'Отзывы',
        ($service !== null ? '#faq' : $prefix . '#faq') => 'Частые вопросы',
        '#contacts' => 'Контакты',
    ];
    ?>
    <a class="skip-link" href="#main">К содержимому</a>
    <header class="topbar">
      <div class="wrap topbar-inner">
        <?php brand(); ?>
        <nav class="desktop-nav" aria-label="Основное меню">
          <?php foreach ($navigation as $href => $label): ?>
            <a href="<?= h($href) ?>"><?= h($label) ?></a>
          <?php endforeach; ?>
        </nav>
        <div class="topbar-actions">
          <a class="topbar-phone" href="<?= h($contacts['phone']) ?>" aria-label="Позвонить <?= h($content['phoneText']) ?>" data-goal="phone_click" data-motion-icon>
            <?php icon('phone'); ?><span><?= h($content['phoneText']) ?></span>
          </a>
          <a class="button button-emerald topbar-order" href="<?= h($orderLink) ?>" data-order="<?= h($orderService) ?>">Заказать</a>
        </div>
        <details class="mobile-nav">
          <summary aria-label="Меню сайта"><?php icon('menu', 'menu-icon'); ?><?php icon('close', 'close-icon'); ?></summary>
          <nav aria-label="Мобильное меню">
            <?php foreach ($navigation as $href => $label): ?>
              <a href="<?= h($href) ?>"><?= h($label) ?></a>
            <?php endforeach; ?>
            <a href="<?= h($contacts['telegram']) ?>" target="_blank" rel="noopener noreferrer" data-goal="telegram_click">Telegram</a>
            <a href="<?= h($contacts['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" data-goal="whatsapp_click">WhatsApp</a>
          </nav>
        </details>
      </div>
    </header>
    <?php
}

function site_footer(bool $home, ?string $service = null): void
{
    global $content, $contacts;
    $orderLink = $home || $service !== null ? '#order' : '/#order';
    $orderService = $service ?? 'driver';
    $orderLabel = $service === 'transfer' ? 'Рассчитать перегон' : 'Заказать водителя';
    ?>
    <footer class="site-footer" id="contacts" aria-labelledby="contacts-title">
      <div class="wrap">
        <div class="footer-main">
          <div>
            <p class="eyebrow">Контакты</p>
            <h2 id="contacts-title">Свяжитесь с нами</h2>
            <a class="footer-phone" href="<?= h($contacts['phone']) ?>" data-goal="phone_click"><?= h($content['phoneText']) ?></a>
            <div class="footer-messengers">
              <a class="button button-line button-small" href="<?= h($contacts['telegram']) ?>" target="_blank" rel="noopener noreferrer" data-goal="telegram_click"><?php icon('telegram'); ?> Telegram</a>
              <a class="button button-line button-small" href="<?= h($contacts['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" data-goal="whatsapp_click"><?php icon('whatsapp'); ?> WhatsApp</a>
            </div>
          </div>
          <dl class="footer-coverage">
            <div><dt>Время работы</dt><dd><?= h($content['hours']) ?></dd></div>
            <div><dt>Трезвый водитель</dt><dd><?= emphasize($content['region']) ?></dd></div>
            <div><dt><?= emphasize('Перегон автомобилей') ?></dt><dd><?= emphasize('Москва и МО, Россия и СНГ') ?></dd></div>
          </dl>
        </div>
        <div class="footer-base">
          <?php brand(); ?>
          <a href="/privacy/">Обработка данных</a>
          <span>© <?= (new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow')))->format('Y') ?> <?= h($content['name']) ?></span>
        </div>
      </div>
    </footer>
    <div class="mobile-actions">
      <a class="button button-emerald" href="<?= h($orderLink) ?>" data-order="<?= h($orderService) ?>"><?= h($orderLabel) ?></a>
      <a class="button button-line" href="<?= h($contacts['phone']) ?>" data-goal="phone_click"><?php icon('phone'); ?> Позвонить</a>
    </div>
    <?php
}
