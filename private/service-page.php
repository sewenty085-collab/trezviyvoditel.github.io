<?php
declare(strict_types=1);
require __DIR__ . '/site.php';
require __DIR__ . '/sections.php';

$service = $content[$serviceKey];
$isDriver = $serviceKey === 'driver';
$otherService = $isDriver ? 'transfer' : 'driver';
$callToAction = $isDriver ? 'Заказать водителя' : 'Рассчитать стоимость';
$area = $isDriver ? 'Москва и Московская область' : 'Россия и страны СНГ';
$photo = $isDriver ? 'driver' : 'transfer';
$photoWidth = $isDriver ? 1040 : 1200;
page_head(SERVICE_PATHS[$serviceKey]);
?>
<body>
<?php site_header(false, $serviceKey); ?>
<main id="main" tabindex="-1">
  <div class="wrap">
    <nav class="crumbs" aria-label="Расположение страницы">
      <a href="/">Главная</a>
      <span aria-current="page"><?= emphasize($service['title']) ?></span>
    </nav>
  </div>
  <section class="wrap detail-hero" aria-labelledby="detail-title" data-motion-hero>
    <div class="detail-copy">
      <p class="eyebrow" data-motion-item><?= emphasize($area) ?></p>
      <h1 id="detail-title" data-motion-item><?= emphasize($service['pageHeading']) ?></h1>
      <p class="detail-lead" data-motion-item><?= emphasize($service['pageIntro']) ?></p>
      <div class="detail-actions" data-motion-item>
        <a class="button button-emerald" href="#order" data-order="<?= h($serviceKey) ?>"><?= h($callToAction) ?></a>
        <a class="button button-line" href="<?= h($contacts['phone']) ?>" data-goal="phone_click" data-motion-icon><?php icon('phone'); ?> Позвонить</a>
      </div>
    </div>
    <figure class="detail-photo">
      <img src="/assets/<?= h($photo) ?>.webp" srcset="/assets/<?= h($photo) ?>-720.webp 720w, /assets/<?= h($photo) ?>.webp <?= $photoWidth ?>w"
        sizes="(max-width: 600px) calc(100vw - 38px), (max-width: 760px) 90vw, 45vw" alt="<?= h($service['imageAlt']) ?>" width="<?= $photoWidth ?>" height="<?= $isDriver ? 694 : 676 ?>" fetchpriority="high" data-motion-photo>
    </figure>
  </section>

  <section class="situations" aria-labelledby="detail-uses-title">
    <div class="section wrap section-split" data-motion-group>
      <div class="section-head" data-motion-item>
        <h2 id="detail-uses-title"><?= $isDriver ? 'Варианты поездок' : 'Какие перегоны организуем' ?></h2>
        <?php if (!$isDriver): ?><p><?= emphasize($service['audience']) ?></p><?php endif; ?>
      </div>
      <?php detail_rows($service['situations']); ?>
    </div>
  </section>

  <section class="section wrap section-split" id="prepare" aria-labelledby="prepare-title" data-motion-group>
    <div class="section-head" data-motion-item>
      <h2 id="prepare-title"><?= $isDriver ? 'Что сообщить при заказе' : 'Что нужно для расчёта' ?></h2>
    </div>
    <?php detail_rows($service['prepare']); ?>
  </section>

  <section class="detail-rate" id="service-cost" aria-labelledby="detail-cost-title">
    <div class="wrap detail-rate-inner" data-motion-group>
      <div data-motion-item>
        <h2 id="detail-cost-title"><?= emphasize('Стоимость услуг') ?></h2>
        <p><?= emphasize($service['priceNote']) ?></p>
      </div>
      <div class="detail-rate-action" data-motion-item>
        <?php if ($isDriver): ?>
          <strong class="price-amount"><?= h(priced_text('{driverRate}')) ?></strong>
        <?php else: ?>
          <strong class="price-amount price-text"><?= h($service['price']) ?></strong>
        <?php endif; ?>
        <a class="text-link" href="#order" data-order="<?= h($serviceKey) ?>"><?= h($callToAction) ?></a>
      </div>
    </div>
  </section>

  <?php faq_section($service['questions']); ?>
  <?php order_section($serviceKey); ?>
  <aside class="wrap related-service">
    <a class="text-link" href="<?= h(SERVICE_PATHS[$otherService]) ?>"><?= emphasize($content[$otherService]['pageHeading']) ?></a>
  </aside>
</main>
<?php site_footer(false, $serviceKey); ?>
</body>
</html>
