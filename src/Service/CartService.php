<?php

declare(strict_types=1);

namespace App\Service;

use App\Core\Session;
use App\Model\CartItem;
use App\Repository\ProductRepository;

/**
 * Вся логика корзины: в session хранится только массив [id товара => количество].
 * Названия и цены берутся из ProductRepository, а стоимость считается здесь же.
 */
final class CartService
{
    private const KEY = 'cart';

    public function __construct(
        private ProductRepository $products,
        private Session $session
    ) {
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        if ($quantity < 1 || $this->products->find($productId) === null) {
            return false;
        }

        $cart = $this->raw();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $this->session->set(self::KEY, $cart);

        return true;
    }

    public function setQuantity(int $productId, int $quantity): bool
    {
        $cart = $this->raw();
        if ($quantity < 1 || !isset($cart[$productId])) {
            return false;
        }

        $cart[$productId] = $quantity;
        $this->session->set(self::KEY, $cart);

        return true;
    }

    public function remove(int $productId): bool
    {
        $cart = $this->raw();
        if (!isset($cart[$productId])) {
            return false;
        }

        unset($cart[$productId]);
        $this->session->set(self::KEY, $cart);

        return true;
    }

    public function clear(): void
    {
        $this->session->set(self::KEY, []);
    }

    /** @return CartItem[] */
    public function items(): array
    {
        $items = [];
        foreach ($this->raw() as $productId => $quantity) {
            $product = $this->products->find((int) $productId);
            if ($product !== null) {
                $items[] = new CartItem($product, $quantity);
            }
        }

        return $items;
    }

    /** Общее количество штук (для счётчика в шапке). */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    /** Итоговая стоимость корзины. */
    public function total(): int
    {
        $sum = 0;
        foreach ($this->items() as $item) {
            $sum += $item->getTotal();
        }

        return $sum;
    }

    /** @return array<int, int> */
    public function raw(): array
    {
        $cart = $this->session->get(self::KEY, []);

        return is_array($cart) ? $cart : [];
    }
}
