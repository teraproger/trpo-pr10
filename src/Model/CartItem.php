<?php

declare(strict_types=1);

namespace App\Model;

/** Позиция корзины: товар и количество. */
final class CartItem
{
    public function __construct(
        private Product $product,
        private int $quantity
    ) {
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getTotal(): int
    {
        return $this->product->getPrice() * $this->quantity;
    }

    public function getFormattedTotal(): string
    {
        return Product::formatMoney($this->getTotal());
    }
}
