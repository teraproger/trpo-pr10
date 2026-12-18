<h1>Оформление заказа</h1>

<?php if (!empty($formError)): ?>
    <div class="flash flash-error"><?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section>
    <h2>Состав заказа</h2>
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= htmlspecialchars($item->getProduct()->getName(), ENT_QUOTES, 'UTF-8') ?> × <?= $item->getQuantity() ?> — <?= htmlspecialchars($item->getFormattedTotal(), ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Товары: <strong><?= htmlspecialchars($cartTotal, ENT_QUOTES, 'UTF-8') ?></strong> (доставка добавится к итогу)</p>
</section>

<form method="post" action="/checkout" class="form" novalidate>
    <p>
        <label>Имя<br>
            <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <?php if (isset($errors['name'])): ?><span class="error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
    </p>
    <p>
        <label>Email<br>
            <input type="text" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <?php if (isset($errors['email'])): ?><span class="error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
    </p>
    <p>
        <label>Способ доставки<br>
            <select name="delivery">
                <option value="">— выберите —</option>
                <?php foreach ($deliveries as $method): ?>
                    <option value="<?= htmlspecialchars($method->getId(), ENT_QUOTES, 'UTF-8') ?>"<?= ($old['delivery'] ?? '') === $method->getId() ? ' selected' : '' ?>>
                        <?= htmlspecialchars($method->getTitle(), ENT_QUOTES, 'UTF-8') ?> (<?= $method->getPrice() ?> ₽)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (isset($errors['delivery'])): ?><span class="error"><?= htmlspecialchars($errors['delivery'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
    </p>
    <p>
        <label>Адрес доставки (для платной доставки)<br>
            <input type="text" name="address" value="<?= htmlspecialchars($old['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <?php if (isset($errors['address'])): ?><span class="error"><?= htmlspecialchars($errors['address'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
    </p>
    <!-- CSRF-токен будет добавлен здесь позже, см. README -->
    <button type="submit">Оформить заказ</button>
</form>
