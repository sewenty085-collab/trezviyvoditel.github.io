<?php
declare(strict_types=1);

function detail_rows(array $items): void
{
    ?>
    <dl class="detail-rows">
      <?php foreach ($items as $item): ?>
        <div data-motion-item>
          <dt><?= emphasize($item['title']) ?></dt>
          <dd><?= emphasize($item['description']) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <?php
}

function faq_section(array $questions, string $title = 'Частые вопросы'): void
{
    ?>
    <section class="section wrap section-split faq" id="faq" aria-labelledby="faq-title" data-motion-group>
      <div class="section-head" data-motion-item>
        <h2 id="faq-title"><?= emphasize($title) ?></h2>
      </div>
      <div class="faq-list" data-motion-item>
        <?php foreach ($questions as $item): ?>
          <details>
            <summary><span><?= emphasize($item['question']) ?></span></summary>
            <p><?= emphasize(priced_text($item['answer'])) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}

function order_section(?string $service = null): void
{
    global $content, $contacts;
    $initial = $service ?? 'driver';
    $title = match ($service) {
        'driver' => 'Заказать водителя',
        'transfer' => 'Рассчитать перегон',
        default => 'Оставьте заявку',
    };
    $lead = match ($service) {
        'driver' => 'Сообщите адрес подачи, пункт назначения и время. Менеджер подтвердит время подачи и согласует стоимость услуг.',
        'transfer' => 'Укажите автомобиль, города и желаемую дату. Менеджер уточнит детали и рассчитает стоимость.',
        default => 'Выберите услугу и укажите маршрут. Менеджер свяжется с Вами и согласует детали.',
    };
    ?>
    <section class="section wrap order" id="order" data-requested-service="<?= h($initial) ?>" aria-labelledby="order-title" data-motion-group>
      <div class="order-intro" data-motion-item>
        <h2 id="order-title"><?= h($title) ?></h2>
        <p><?= emphasize($lead) ?></p>
        <a class="order-phone" href="<?= h($contacts['phone']) ?>" data-goal="phone_click" data-motion-icon><?php icon('phone'); ?> <?= h($content['phoneText']) ?></a>
        <p class="order-hours"><?= h($content['hours']) ?></p>
        <p class="corporate-note"><?= emphasize('Для корпоративных клиентов. При заказе сообщите, что обращаетесь от компании. Согласуем комплект документов и фотоотчёт.') ?></p>
      </div>
      <div class="order-panel" id="order-app" data-phone="<?= h($content['phoneText']) ?>" data-motion-item>
        <p class="form-loading">Заказать также можно <a href="<?= h($contacts['phone']) ?>">по телефону</a> или <a href="<?= h($contacts['telegram']) ?>">в Telegram</a>.</p>
      </div>
    </section>
    <?php
}
