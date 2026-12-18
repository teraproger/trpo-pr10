<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Order;
use RuntimeException;

/**
 * Учебное хранилище заказов в JSON. Если файла ещё нет, берётся orders_seed.json.
 * Запись защищена: повреждённый файл не перезаписывается, запись идёт через временный файл.
 */
final class OrderRepository
{
    public function __construct(
        private string $file,
        private string $seedFile
    ) {
    }

    /** @return Order[] */
    public function all(): array
    {
        return array_map(fn (array $row) => Order::fromArray($row), $this->readRows());
    }

    public function find(int $id): ?Order
    {
        foreach ($this->all() as $order) {
            if ($order->getId() === $id) {
                return $order;
            }
        }

        return null;
    }

    public function nextId(): int
    {
        $max = 0;
        foreach ($this->readRows() as $row) {
            $max = max($max, (int) ($row['id'] ?? 0));
        }

        return $max + 1;
    }

    /** @throws RuntimeException если файл повреждён или запись не удалась */
    public function save(Order $order): void
    {
        $rows = $this->readRows();
        $rows[] = $order->toArray();

        $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if ($json === false) {
            throw new RuntimeException('Не удалось преобразовать заказы в JSON.');
        }

        $tmp = $this->file . '.tmp';
        if (file_put_contents($tmp, $json, LOCK_EX) === false || !rename($tmp, $this->file)) {
            throw new RuntimeException('Не удалось сохранить заказ.');
        }
    }

    /** @return array<int, array> */
    private function readRows(): array
    {
        $source = is_file($this->file) ? $this->file : $this->seedFile;
        if (!is_file($source)) {
            return [];
        }

        $text = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($source));
        $data = json_decode($text, true);

        if (!is_array($data)) {
            throw new RuntimeException('Файл заказов повреждён: ' . basename($source));
        }

        return $data;
    }
}
