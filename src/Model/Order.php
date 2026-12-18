<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Заказ. Создаётся только после успешной проверки формы.
 * Контакт: name, email. Доставка: address, deliveryId, deliveryTitle, deliveryPrice.
 * Состав заказа: items (позиции с ценой на момент покупки).
 */
final class Order
{
    /**
     * @param array<int, array{product_id: int, name: string, price: int, qty: int}> $items
     */
    public function __construct(
        private int $id,
        private string $name,
        private string $email,
        private string $address,
        private string $deliveryId,
        private string $deliveryTitle,
        private int $deliveryPrice,
        private array $items,
        private string $createdAt
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDeliveryTitle(): string
    {
        return $this->deliveryTitle;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getItemsTotal(): int
    {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item['price'] * $item['qty'];
        }

        return $sum;
    }

    public function getTotal(): int
    {
        return $this->getItemsTotal() + $this->deliveryPrice;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'address' => $this->address,
            'delivery_id' => $this->deliveryId,
            'delivery_title' => $this->deliveryTitle,
            'delivery_price' => $this->deliveryPrice,
            'items' => $this->items,
            'total' => $this->getTotal(),
            'created_at' => $this->createdAt,
        ];
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['address'],
            (string) $row['delivery_id'],
            (string) $row['delivery_title'],
            (int) $row['delivery_price'],
            (array) $row['items'],
            (string) $row['created_at']
        );
    }
}
