<?php

declare(strict_types=1);

// Проверка сценариев из catalog_cases.csv. Запуск: php tests/check_catalog.php
require __DIR__ . '/../src/autoload.php';

use App\Repository\ProductRepository;

$root = dirname(__DIR__);
$repo = new ProductRepository($root . '/data/products.json');

$lines = file(__DIR__ . '/catalog_cases.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
array_shift($lines);

$failed = 0;
foreach ($lines as $line) {
    [$case, $category, $sort, $expectedMin] = str_getcsv($line, ';', '"', '');
    $items = $repo->search($category === '' ? null : (int) $category, $sort);
    $ok = count($items) >= (int) $expectedMin;

    // для категории без товаров ожидаем пустой список
    if ((int) $expectedMin === 0 && $category !== '') {
        $ok = $ok && count($items) === 0;
    }

    echo ($ok ? 'OK   ' : 'FAIL ') . "$case: найдено " . count($items) . ", ожидали не меньше $expectedMin\n";
    $failed += $ok ? 0 : 1;
}

exit($failed === 0 ? 0 : 1);
