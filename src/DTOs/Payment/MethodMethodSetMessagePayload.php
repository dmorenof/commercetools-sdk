<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodMethodSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Payment Method after the [Set Method](ctp:api:type:PaymentMethodSetMethodAction) update action.
     */
    public string $method;
    /**
     * Payment Method before the [Set Method](ctp:api:type:PaymentMethodSetMethodAction) update action.
     */
    public string $oldMethod;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'oldMethod' => is_string($value) ? $this->oldMethod = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
