<?php
declare(strict_types=1);
require dirname(__DIR__) . '/private/site.php';
require dirname(__DIR__) . '/private/sections.php';

$hero = $content['hero'];
$driver = $content['driver'];
$transfer = $content['transfer'];
page_head();
?>
<body>
<?php site_header(true); ?>
<main id="main" tabindex="-1">
  <section class="hero" aria-labelledby="hero-title" data-motion-hero>
    <div class="wrap hero-inner">
      <div class="hero-copy">
        <div>
          <h1 id="hero-title" data-motion-item><?= emphasize($hero['heading']) ?></h1>
          <p class="hero-subtitle" data-motion-item><?= h($hero['subtitle']) ?></p>
        </div>
        <div class="hero-details">
          <p class="hero-description" data-motion-item><?= h($hero['description']) ?></p>
          <p class="hero-availability" data-motion-item><strong class="accent"><?= h($hero['arrival']) ?></strong> <?= h($content['hours']) ?>.</p>
          <div class="hero-actions" data-motion-item>
            <a class="button button-emerald" href="#order" data-order="driver">Заказать водителя</a>
          </div>
        </div>
      </div>
      <picture class="hero-photo">
        <img src="/assets/hero-1280.webp" srcset="/assets/hero-800.webp 800w, /assets/hero-1280.webp 1280w, /assets/hero-1640.webp 1640w"
          sizes="(max-width: 600px) calc(100vw - 38px), (max-width: 1200px) 90vw, 1080px" alt="<?= h($hero['imageAlt']) ?>" width="1640" height="924"
          fetchpriority="high" data-motion-photo>
      </picture>
    </div>
  </section>

  <section class="section wrap services" id="services" aria-labelledby="services-title" data-motion-group>
    <div class="section-head">
      <h2 id="services-title" data-motion-item>Услуги</h2>
    </div>
    <div class="service-list">
      <article class="service-copy" id="driver" data-motion-item>
        <h3><?= emphasize($driver['title']) ?></h3>
        <p><?= emphasize($driver['description']) ?></p>
        <p><?= emphasize($driver['travelArea']) ?></p>
        <p><?= emphasize($driver['priceNote']) ?></p>
        <p><?= h($driver['regularClients']) ?></p>
        <a class="text-link" href="<?= h(SERVICE_PATHS['driver']) ?>">Подробнее о трезвом водителе</a>
      </article>
      <article class="service-copy" id="transfer" data-motion-item>
        <h3><?= emphasize($transfer['title']) ?></h3>
        <p><?= emphasize($transfer['description']) ?></p>
        <p><?= emphasize($transfer['audience']) ?></p>
        <a class="text-link" href="<?= h(SERVICE_PATHS['transfer']) ?>"><?= emphasize('Подробнее о перегоне автомобилей') ?></a>
      </article>
    </div>
  </section>

  <section class="reviews" id="reviews" aria-labelledby="reviews-title">
    <div class="wrap reviews-inner" data-motion-group>
      <div data-motion-item>
        <h2 id="reviews-title">Отзывы клиентов</h2>
        <p>Отзывы о поездках можно прочитать в нашем объявлении на Авито.</p>
      </div>
      <a class="button button-line" href="<?= h($content['reviewsUrl']) ?>" target="_blank" rel="noopener noreferrer" data-goal="avito_reviews_click" data-motion-item>Читать отзывы на Авито</a>
    </div>
  </section>

  <?php faq_section([...$driver['questions'], ...$transfer['questions']]); ?>
  <?php order_section(); ?>
</main>
<?php site_footer(true); ?>
</body>
</html>
