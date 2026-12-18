<?php

declare(strict_types=1);

namespace App\Model;

final class DeliveryMethod
{
    public function __construct(
        private string $id,
        private string $title,
        private int $price
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): int
    {
        return $this->price;
    }
}
