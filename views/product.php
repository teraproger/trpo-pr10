<article class="product">
    <h1><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Категория: <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></p>
    <p class="price"><?= htmlspecialchars($product->getFormattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
    <p>В наличии: <?= $product->getStock() ?> шт.</p>
    <p><a href="/catalog">← Назад в каталог</a></p>
</article>
