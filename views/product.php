<article class="product">
    <h1><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Категория: <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></p>
    <p class="price"><?= htmlspecialchars($product->getFormattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
    <p>В наличии: <?= $product->getStock() ?> шт.</p>
    <form method="post" action="/cart/add">
        <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
        <label>Количество <input type="number" name="qty" value="1" min="1"></label>
        <button type="submit">В корзину</button>
    </form>
    <p><a href="/catalog">← Назад в каталог</a></p>
</article>
