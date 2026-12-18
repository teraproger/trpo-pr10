# Практическая работа №10. PHP MVC интернет-магазин: оформление заказа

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
- `src/Core/` — `Router` (маршруты из `data/routes.csv`, поддерживает `{id}`), `View` (render + общие данные), `Session` (обёртка над `$_SESSION`, flash)
- `src/Controller/` — `HomeController`, `CatalogController`, `CartController`, `ErrorController`
- `src/Model/` — `Product`, `Category`, `CartItem`
- `src/Service/` — `CartService`
- `src/Repository/` — `ProductRepository`, `CategoryRepository`, `PageRepository`, `JsonReader`
- `views/` — `layout.php`, `home.php`, `about.php`, `catalog.php`, `product.php`, `product-not-found.php`, `cart.php`, `cart-empty.php`, `404.php`
- `data/` — dataset: `routes.csv`, `pages.json`, `products.json`, `categories.json`
- `tests/` — `catalog_cases.csv`, `check_catalog.php`, `check_cart.php`, `data/` с `cart_scenarios.json` и `cart_products.json`

## Использование dataset

- `routes.csv`, `pages.json`, логотип — как в работе 7.
- `products.json` — `ProductRepository` превращает строки в модели `Product`.
- `categories.json` — `CategoryRepository` превращает строки в модели `Category`; связь по полю `category_id`.
- `catalog_cases.csv` — сценарии для `tests/check_catalog.php`.
- `cart_scenarios.json` и `cart_products.json` (products.json из dataset работы 9) — сценарии и товары для `tests/check_cart.php`. Основной каталог остаётся на `data/products.json` из работы 8.

## Маршруты

| Маршрут                | Контроллер                 | Представление              | Статус |
|------------------------|----------------------------|----------------------------|--------|
| `/`                    | `HomeController::index`    | `home.php`                 | 200    |
| `/catalog`             | `CatalogController::index` | `catalog.php`              | 200    |
| `/catalog?category=1&sort=price` | `CatalogController::index` | `catalog.php`    | 200    |
| `/product/{id}`        | `CatalogController::show`  | `product.php`              | 200    |
| `/product/999`         | `CatalogController::show`  | `product-not-found.php`    | 404    |
| `/about`               | `HomeController::about`    | `about.php`                | 200    |
| `/cart`                | `CartController::show`     | `cart.php` или `cart-empty.php` | 200 |
| `POST /cart/add`       | `CartController::add`      | redirect на `/cart`        | 302    |
| `POST /cart/update`    | `CartController::update`   | redirect на `/cart`        | 302    |
| `POST /cart/remove`    | `CartController::remove`   | redirect на `/cart`        | 302    |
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

## Корзина

- **Что хранится в session:** только `cart` — массив `[id товара => количество]` и временное flash-сообщение. Названия и цены в session не дублируются, их берёт `ProductRepository`.
- **Почему POST:** добавление, изменение и удаление меняют состояние. GET-запрос должен быть безопасным (его можно повторить, открыть заново или перейти по ссылке без последствий), поэтому изменения идут через POST. После операции выполняется redirect (302) на `/cart`, чтобы обновление страницы не повторяло действие.
- **Где считается сумма:** в одном месте — `CartItem::getTotal()` (позиция) и `CartService::total()` (вся корзина). Представления только выводят готовые значения.
- **Session** запускается один раз в `public/index.php`. Классы работают с ней через `Core\Session`, поэтому `$_SESSION` напрямую не используется.
- **Подход:** выбран `CartService` (сервис), а не модель: он работает с репозиторием и session, а `CartItem` — простая модель позиции.
- **Счётчик в шапке и flash** передаются в layout через `View::share()` и вычисляются при отрисовке, поэтому обновляются после каждой операции. Flash удаляется при первом показе.
- Количество проверяется как положительное целое (`ctype_digit` и значение больше 0), неизвестный товар отклоняется.

## Проверка сценариев корзины

```
php tests/check_cart.php
```

Читает `tests/data/cart_scenarios.json`, выполняет шаги `add`, `remove`, `set` и сверяет количество и сумму. Дополнительно проверяет нулевое и отрицательное количество и неизвестный товар.

## Проверка сценариев каталога

```
php tests/check_catalog.php
```

Скрипт читает `tests/catalog_cases.csv` и для каждого сценария проверяет, что список не меньше `expected_min`, а для неизвестной категории пуст.
