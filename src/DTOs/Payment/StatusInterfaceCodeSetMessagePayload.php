<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class StatusInterfaceCodeSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'paymentId',
        'type',
    ];

    /**
     * The `interfaceCode` that was set during the [Set StatusInterfaceCode](ctp:api:type:PaymentSetStatusInterfaceCodeAction) update action.
     */
    public string $interfaceCode;
    /**
     * Unique identifier for the [Payment](ctp:api:type:Payment) for which the [Set StatusInterfaceCode](ctp:api:type:PaymentSetStatusInterfaceCodeAction) update action was applied.
     */
    public string $paymentId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceCode' => is_string($value) ? $this->interfaceCode = $value : parent::assignMember($name, $value),
            'paymentId' => is_string($value) ? $this->paymentId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
