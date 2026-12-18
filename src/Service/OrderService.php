<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Order;
use App\Repository\DeliveryRepository;
use App\Repository\OrderRepository;
use LogicException;

/**
 * Создание заказа из корзины. Вызывается только после успешной валидации формы.
 */
final class OrderService
{
    public function __construct(
        private CartService $cart,
        private DeliveryRepository $deliveries,
        private OrderRepository $orders
    ) {
    }

    /**
     * @param array $data проверенные данные формы: name, email, address, delivery
     * @throws LogicException   если корзина пуста или способ доставки неизвестен
     * @throws \RuntimeException если заказ не удалось сохранить
     */
    public function place(array $data): Order
    {
        $delivery = $this->deliveries->find((string) $data['delivery']);
        $cartItems = $this->cart->items();
        if ($delivery === null || empty($cartItems)) {
            throw new LogicException('Нельзя создать заказ без товаров или способа доставки.');
        }

        $items = [];
        foreach ($cartItems as $item) {
            $items[] = [
                'product_id' => $item->getProduct()->getId(),
                'name' => $item->getProduct()->getName(),
                'price' => $item->getProduct()->getPrice(),
                'qty' => $item->getQuantity(),
            ];
        }

        $order = new Order(
            $this->orders->nextId(),
            trim((string) $data['name']),
            trim((string) $data['email']),
            trim((string) ($data['address'] ?? '')),
            $delivery->getId(),
            $delivery->getTitle(),
            $delivery->getPrice(),
            $items,
            date('Y-m-d H:i:s')
        );

        $this->orders->save($order);
        $this->cart->clear();

        return $order;
    }
}
