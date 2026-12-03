<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodPaymentInterfaceSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Payment interface of the Payment Method before the [Set PaymentInterface](ctp:api:type:PaymentMethodSetPaymentInterfaceAction) update action.
     */
    public string $oldPaymentInterface;
    /**
     * Payment interface of the Payment Method after the [Set PaymentInterface](ctp:api:type:PaymentMethodSetPaymentInterfaceAction) update action.
     */
    public string $paymentInterface;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldPaymentInterface' => is_string($value) ? $this->oldPaymentInterface = $value : parent::assignMember($name, $value),
            'paymentInterface' => is_string($value) ? $this->paymentInterface = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
