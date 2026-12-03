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
        <h1 id="hero-title" data-motion-item><?= h($hero['heading']) ?></h1>
        <p class="hero-subtitle" data-motion-item><?= h($hero['subtitle']) ?></p>
        <p class="hero-description" data-motion-item><?= h($hero['description']) ?></p>
        <ul class="hero-facts" data-motion-item>
          <li><?= h(priced_text('{driverRate}')) ?></li>
          <li><?= h($content['hours']) ?></li>
        </ul>
        <div class="hero-actions" data-motion-item>
          <a class="button button-gold" href="#order" data-order="driver">Заказать водителя</a>
          <a class="button button-line" href="<?= h($contacts['phone']) ?>" data-goal="phone_click" data-motion-icon><?php icon('phone'); ?> Позвонить</a>
          <a class="button button-line" href="<?= h($contacts['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" data-goal="whatsapp_click" data-motion-icon>
            <?php icon('whatsapp'); ?> WhatsApp
          </a>
        </div>
      </div>
      <picture class="hero-photo">
        <img src="/assets/hero-1280.webp" srcset="/assets/hero-800.webp 800w, /assets/hero-1280.webp 1280w, /assets/hero-1640.webp 1640w"
          sizes="(max-width: 600px) calc(100vw - 38px), (max-width: 760px) 90vw, 45vw" alt="<?= h($hero['imageAlt']) ?>" width="1640" height="1094"
          fetchpriority="high" data-motion-photo>
      </picture>
    </div>
  </section>

  <section class="situations" id="when-to-order" aria-labelledby="situations-title">
    <div class="wrap section section-split" data-motion-group>
      <div class="section-head" data-motion-item>
        <h2 id="situations-title">Когда нужен трезвый водитель</h2>
        <p>Подаём водителя по вашему адресу в Москве и Московской области.</p>
      </div>
      <?php detail_rows($driver['situations']); ?>
    </div>
  </section>

  <section class="section wrap services" id="services" aria-labelledby="services-title">
    <div class="section-head" data-motion-group>
      <h2 id="services-title" data-motion-item>Услуги</h2>
    </div>
    <article class="service-feature" id="driver" data-motion-group>
      <div class="feature-photo" data-motion-item>
        <img class="driver-photo" src="/assets/driver.webp" srcset="/assets/driver-720.webp 720w, /assets/driver.webp 1040w"
          sizes="(max-width: 600px) calc(100vw - 38px), (max-width: 760px) 90vw, 49vw" alt="<?= h($driver['imageAlt']) ?>" width="1040" height="694" loading="lazy" decoding="async" data-motion-photo>
      </div>
      <div class="feature-copy" data-motion-item>
        <p class="eyebrow">Москва и Московская область</p>
        <h3><?= h($driver['title']) ?></h3>
        <p><?= h($driver['description']) ?></p>
        <a class="text-link" href="<?= h(SERVICE_PATHS['driver']) ?>">Подробнее о трезвом водителе</a>
      </div>
    </article>
    <article class="service-feature service-feature-reverse" id="transfer" data-motion-group>
      <div class="feature-photo" data-motion-item>
        <img class="transfer-photo" src="/assets/transfer.webp" srcset="/assets/transfer-720.webp 720w, /assets/transfer.webp 1200w"
          sizes="(max-width: 600px) calc(100vw - 38px), (max-width: 760px) 90vw, 49vw" alt="<?= h($transfer['imageAlt']) ?>" width="1200" height="676" loading="lazy" decoding="async" data-motion-photo>
      </div>
      <div class="feature-copy" data-motion-item>
        <p class="eyebrow">Россия и страны СНГ</p>
        <h3><?= h($transfer['title']) ?></h3>
        <p><?= h($transfer['description']) ?></p>
        <p class="service-audience"><?= h($transfer['audience']) ?></p>
        <a class="text-link" href="<?= h(SERVICE_PATHS['transfer']) ?>">Подробнее о перегоне автомобилей</a>
      </div>
    </article>
  </section>

  <section class="section wrap section-split process" id="how" aria-labelledby="how-title" data-motion-group>
    <div class="section-head" data-motion-item>
      <h2 id="how-title">Как заказать водителя</h2>
      <a class="text-link" href="#order" data-order="driver">К форме заказа</a>
    </div>
    <ol class="steps">
      <?php foreach ($content['steps'] as $index => $step): ?>
        <li data-motion-item>
          <span class="step-number" aria-hidden="true"><?= $index + 1 ?></span>
          <div><h3><?= h($step['title']) ?></h3><p><?= h($step['description']) ?></p></div>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="coverage" id="geography" aria-labelledby="coverage-title">
    <div class="wrap section section-split" data-motion-group>
      <div class="section-head" data-motion-item>
        <p class="eyebrow">Почему выбирают нас</p>
        <h2 id="coverage-title">География работы</h2>
        <p>У нас своя команда водителей. Принимаем заказы от частных клиентов и компаний.</p>
      </div>
      <div class="coverage-list">
        <article data-motion-item><h3>Москва и Московская область</h3><p>Трезвого водителя можно заказать круглосуточно. Укажите адрес подачи и пункт назначения.</p></article>
        <article data-motion-item><h3>Россия и страны СНГ</h3><p>Согласуем маршрут, сроки и передачу автомобиля. Для автосалона или компании можем организовать несколько перегонов.</p></article>
      </div>
    </div>
  </section>

  <section class="section wrap prices" id="prices" aria-labelledby="prices-title" data-motion-group>
    <div class="section-head" data-motion-item>
      <h2 id="prices-title">Стоимость услуг</h2>
    </div>
    <div class="price-list">
      <article class="price-row" data-motion-item>
        <div><h3><?= h($driver['title']) ?></h3><p><?= h($driver['priceNote']) ?></p></div>
        <p class="price-amount"><?= h(priced_text('{driverRate}')) ?></p>
        <a class="text-link" href="#order" data-order="driver">Заказать водителя</a>
      </article>
      <article class="price-row" data-motion-item>
        <div><h3><?= h($transfer['title']) ?></h3><p><?= h($transfer['priceNote']) ?></p></div>
        <p class="price-amount price-text"><?= h($transfer['price']) ?></p>
        <a class="text-link" href="#order" data-order="transfer">Рассчитать стоимость</a>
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

  <?php faq_section([...array_slice($driver['questions'], 0, 4), ...array_slice($transfer['questions'], 0, 2)]); ?>
  <?php order_section(); ?>
</main>
<?php site_footer(true); ?>
</body>
</html>
