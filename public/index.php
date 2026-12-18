<?php

declare(strict_types=1);

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Repository\CategoryRepository;
use App\Repository\PageRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;

$root = dirname(__DIR__);
require $root . '/src/autoload.php';

// Session запускается один раз здесь, а не в представлениях.
session_start();
$session = new Session($_SESSION);

$pages = new PageRepository($root . '/data/pages.json');
$products = new ProductRepository($root . '/data/products.json');
$categories = new CategoryRepository($root . '/data/categories.json');

$cart = new CartService($products, $session);

$view = new View($root . '/views');
$view->share('storeName', $pages->get()['store_name']);
$view->share('cartCount', fn () => $cart->count());
$view->share('flash', fn () => $session->pullFlash());

// Каждому контроллеру передаём только те зависимости, которые ему нужны.
$factories = [
    'HomeController' => fn () => new HomeController($view, $pages),
    'CatalogController' => fn () => new CatalogController($view, $products, $categories),
    'CartController' => fn () => new CartController($view, $cart, $products, $session),
    'ErrorController' => fn () => new ErrorController($view),
];

$router = Router::fromCsv($root . '/data/routes.csv', $factories);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router->dispatch($method, $path);
