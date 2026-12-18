<?php

declare(strict_types=1);

namespace App\Model;

final class Product
{
    // Связь с категорией: товар хранит только categoryId, саму категорию находит контроллер через CategoryRepository.
    public function __construct(
        private int $id,
        private string $name,
        private int $price,
        private int $categoryId,
        private int $stock
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getFormattedPrice(): string
    {
        return self::formatMoney($this->price);
    }

    public static function formatMoney(int $amount): string
    {
        return number_format($amount, 0, '', ' ') . ' ₽';
    }
}
