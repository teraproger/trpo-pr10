<?php

declare(strict_types=1);

namespace App\Validator;

use App\Repository\DeliveryRepository;

/**
 * Проверяет данные формы заказа. Возвращает массив ошибок [поле => сообщение];
 * пустой массив значит, что данные корректны.
 */
final class OrderValidator
{
    public function __construct(private DeliveryRepository $deliveries)
    {
    }

    /** @return array<string, string> */
    public function validate(array $input): array
    {
        $errors = [];

        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Введите имя.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Имя не должно быть длиннее 100 символов.';
        }

        $email = trim((string) ($input['email'] ?? ''));
        if ($email === '') {
            $errors['email'] = 'Введите email.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Email указан неверно.';
        }

        $deliveryId = trim((string) ($input['delivery'] ?? ''));
        $delivery = $this->deliveries->find($deliveryId);
        if ($delivery === null) {
            $errors['delivery'] = 'Выберите способ доставки из списка.';
        } elseif ($delivery->getPrice() > 0 && trim((string) ($input['address'] ?? '')) === '') {
            // адрес нужен для платной доставки, для самовывоза — нет
            $errors['address'] = 'Введите адрес доставки.';
        }

        return $errors;
    }
}
