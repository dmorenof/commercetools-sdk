<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    /**
     * Tokenized representation of the Payment Method.
     *
     * It is _displayed_ in the following instances:
     *
     * - in the payload of an API Extension for Payments and PaymentMethods
     * - when querying Payments and PaymentMethods
     *
     * It is _masked_ in the following instances:
     *
     * - in the payload of Payment and PaymentMethod messages
     * - when querying MyPayments
     * - in referenced Payments and PaymentMethods embedded through [Reference Expansion](/general-concepts#reference-expansion)
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
