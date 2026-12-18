<h1>Каталог</h1>

<div class="filters">
    <p>Категория:
        <?php foreach ($categoryLinks as $link): ?>
            <a class="chip<?= $link['active'] ? ' active' : '' ?>" href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($link['title'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </p>
    <p>Сортировка:
        <?php foreach ($sortLinks as $link): ?>
            <a class="chip<?= $link['active'] ? ' active' : '' ?>" href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($link['title'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </p>
</div>

<?php if (empty($items)): ?>
    <p class="empty">В этой категории товаров нет.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <h2><a href="/product/<?= $item->getId() ?>"><?= htmlspecialchars($item->getName(), ENT_QUOTES, 'UTF-8') ?></a></h2>
                <p class="category"><?= htmlspecialchars($categoryNames[$item->getCategoryId()] ?? 'Без категории', ENT_QUOTES, 'UTF-8') ?></p>
                <p class="price"><?= htmlspecialchars($item->getFormattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
                <form method="post" action="/cart/add">
                    <input type="hidden" name="product_id" value="<?= $item->getId() ?>">
                    <button type="submit">В корзину</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
