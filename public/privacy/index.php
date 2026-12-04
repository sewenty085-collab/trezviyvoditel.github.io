<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/private/site.php';
page_head('/privacy/');
?>
<body>
<?php site_header(false); ?>
<main id="main" class="section wrap privacy" tabindex="-1">
  <h1>Данные заявки</h1>
  <?php if ($settings['operator'] !== ''): ?>
    <p>За обработку заявок отвечает <?= h($settings['operator']) ?>.</p>
  <?php endif; ?>
  <p>Форма запрашивает телефон, маршрут, дату и данные, необходимые для конкретной услуги. Для вызова водителя указывается имя. Для перегона — марка и модель автомобиля.</p>
  <p>Менеджер получает данные по электронной почте, чтобы связаться с Вами, уточнить детали и согласовать заказ. Для уточнения, исправления или удаления данных свяжитесь с нами по телефону <a href="<?= h($contacts['phone']) ?>"><?= h($content['phoneText']) ?></a> или через <a href="<?= h($contacts['telegram']) ?>">Telegram</a>.</p>
  <?php if ($metricaId !== ''): ?>
    <p>Для статистики посещений используется Яндекс Метрика. В статистику передаются события просмотра сайта и взаимодействия с кнопками. Значения из полей заявки сайт не передаёт в аналитику.</p>
  <?php endif; ?>
  <a class="button button-line" href="/#order">К форме заказа</a>
</main>
<?php site_footer(false); ?>
</body>
</html>
