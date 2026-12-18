# Практическая работа №9. PHP MVC интернет-магазин: корзина и session

Каркас учебного интернет-магазина на PHP без фреймворков: единая точка входа, Router, контроллеры и представления.

## Технологии

PHP 8+, HTML, CSS.

## Запуск

```
php -S localhost:8000 -t public
```

Затем открыть http://localhost:8000/ в браузере.

## Структура

- `public/index.php` — единая точка входа: создаёт репозитории, View и Router
- `src/autoload.php` — автозагрузка классов по namespace `App\...` (spl_autoload_register)
- `src/Core/` — `Router` (маршруты из `data/routes.csv`, поддерживает `{id}`), `View` (render + общие данные)
- `src/Controller/` — `HomeController`, `CatalogController`, `ErrorController`
- `src/Model/` — `Product`, `Category`
- `src/Repository/` — `ProductRepository`, `CategoryRepository`, `PageRepository`, `JsonReader`
- `views/` — `layout.php`, `home.php`, `about.php`, `catalog.php`, `product.php`, `product-not-found.php`, `404.php`
- `data/` — dataset: `routes.csv`, `pages.json`, `products.json`, `categories.json`
- `tests/` — `catalog_cases.csv` и скрипт `check_catalog.php`

## Использование dataset

- `routes.csv`, `pages.json`, логотип — как в работе 7.
- `products.json` — `ProductRepository` превращает строки в модели `Product`.
- `categories.json` — `CategoryRepository` превращает строки в модели `Category`; связь по полю `category_id`.
- `catalog_cases.csv` — сценарии для `tests/check_catalog.php`.

## Маршруты

| Маршрут                | Контроллер                 | Представление              | Статус |
|------------------------|----------------------------|----------------------------|--------|
| `/`                    | `HomeController::index`    | `home.php`                 | 200    |
| `/catalog`             | `CatalogController::index` | `catalog.php`              | 200    |
| `/catalog?category=1&sort=price` | `CatalogController::index` | `catalog.php`    | 200    |
| `/product/{id}`        | `CatalogController::show`  | `product.php`              | 200    |
| `/product/999`         | `CatalogController::show`  | `product-not-found.php`    | 404    |
| `/about`               | `HomeController::about`    | `about.php`                | 200    |
| `/missing`, любой другой | `ErrorController::notFound` | `404.php`               | 404    |

Параметры каталога: `category` — id категории, `sort` — `name`, `price` или `price_desc`. Выбранный режим хранится в URL.

## Схема MVC и путь запроса

```
Браузер -> public/index.php -> Router
Router  -> CatalogController::index()
CatalogController -> ProductRepository::search(category, sort)
ProductRepository -> data/products.json -> массив Product
CatalogController -> View::render('catalog', [items, ...])
View    -> layout.php + catalog.php -> HTML в браузер
```

- Router выбирает контроллер и не формирует HTML.
- Controller читает query string, обращается к репозиториям и выбирает представление.
- Repository читает JSON и возвращает модели, не знает про HTML.
- Model описывает сущность (`Product`, `Category`), форматирует цену.
- View только выводит готовые данные.

## Проверка сценариев

```
php tests/check_catalog.php
```

Скрипт читает `tests/catalog_cases.csv` и для каждого сценария проверяет, что список не меньше `expected_min`, а для неизвестной категории пуст.
