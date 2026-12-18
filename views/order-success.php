<h1>Заказ оформлен</h1>
<p>Спасибо! Номер вашего заказа: <strong>№<?= $order->getId() ?></strong></p>
<p>Способ доставки: <?= htmlspecialchars($order->getDeliveryTitle(), ENT_QUOTES, 'UTF-8') ?></p>
<p class="total">Итого к оплате: <strong><?= htmlspecialchars($total, ENT_QUOTES, 'UTF-8') ?></strong></p>
<p><a href="/catalog">Вернуться в каталог</a></p>
