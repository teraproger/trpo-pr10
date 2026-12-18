<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\DeliveryMethod;

/** Способы доставки читаются из delivery_methods.json, а не пишутся в HTML. */
final class DeliveryRepository
{
    public function __construct(private string $file)
    {
    }

    /** @return DeliveryMethod[] */
    public function all(): array
    {
        $result = [];
        foreach (JsonReader::read($this->file) as $row) {
            $result[] = new DeliveryMethod((string) $row['id'], (string) $row['title'], (int) $row['price']);
        }

        return $result;
    }

    public function find(string $id): ?DeliveryMethod
    {
        foreach ($this->all() as $method) {
            if ($method->getId() === $id) {
                return $method;
            }
        }

        return null;
    }
}
