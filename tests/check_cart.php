<?php

declare(strict_types=1);

// Проверка сценариев из cart_scenarios.json. Запуск: php tests/check_cart.php
require __DIR__ . '/../src/autoload.php';

use App\Core\Session;
use App\Repository\ProductRepository;
use App\Service\CartService;

$products = new ProductRepository(__DIR__ . '/data/cart_products.json');
$scenarios = json_decode(file_get_contents(__DIR__ . '/data/cart_scenarios.json'), true);

$failed = 0;
foreach ($scenarios as $number => $scenario) {
    $store = [];
    $cart = new CartService($products, new Session($store));

    foreach ($scenario['steps'] as $step) {
        $parts = explode(':', $step);
        match ($parts[0]) {
            'add' => $cart->add((int) $parts[1]),
            'remove' => $cart->remove((int) $parts[1]),
            'set' => $cart->setQuantity((int) $parts[1], (int) $parts[2]),
        };
    }

    $actual = $cart->raw();
    $expected = [];
    foreach ($scenario['expected'] as $id => $qty) {
        $expected[(int) $id] = $qty;
    }
    ksort($actual);
    ksort($expected);

    $ok = $actual === $expected;
    echo ($ok ? 'OK   ' : 'FAIL ') . 'сценарий ' . ($number + 1) . ': ' . json_encode($actual) . ', сумма ' . $cart->total() . "\n";
    $failed += $ok ? 0 : 1;
}

// Дополнительно: неверные значения не должны менять корзину
$store = [];
$cart = new CartService($products, new Session($store));
$cart->add(1);
$checks = [
    'нулевое количество отклонено' => $cart->setQuantity(1, 0) === false,
    'отрицательное количество отклонено' => $cart->setQuantity(1, -1) === false,
    'неизвестный товар не добавляется' => $cart->add(99999) === false,
    'количество после ошибок прежнее' => $cart->raw() === [1 => 1],
];
foreach ($checks as $name => $ok) {
    echo ($ok ? 'OK   ' : 'FAIL ') . $name . "\n";
    $failed += $ok ? 0 : 1;
}

exit($failed === 0 ? 0 : 1);
