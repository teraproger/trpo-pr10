<h1>Корзина</h1>

<table class="cart">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item->getProduct()->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($item->getProduct()->getFormattedPrice(), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form method="post" action="/cart/update">
                        <input type="hidden" name="product_id" value="<?= $item->getProduct()->getId() ?>">
                        <input type="number" name="qty" value="<?= $item->getQuantity() ?>" min="1">
                        <button type="submit">Изменить</button>
                    </form>
                </td>
                <td><?= htmlspecialchars($item->getFormattedTotal(), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form method="post" action="/cart/remove">
                        <input type="hidden" name="product_id" value="<?= $item->getProduct()->getId() ?>">
                        <button type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="total">Итого: <strong><?= htmlspecialchars($total, ENT_QUOTES, 'UTF-8') ?></strong></p>
<p><a class="button" href="/checkout">Оформить заказ</a></p>
<p><a href="/catalog">← Продолжить покупки</a></p>
