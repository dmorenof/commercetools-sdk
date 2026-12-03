<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PaymentRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'paymentRef',
        'removedPaymentInfo',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Payment\Reference $paymentRef;
    /**
     * Indicates whether the removal of the Payment resulted in no Payments remaining on the Order. The value is `true` if all Payments have been removed (none remain), and `false` if there are still Payments associated with the Order after the removal.
     */
    public bool $removedPaymentInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedPaymentInfo' => is_bool($value) ? $this->removedPaymentInfo = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
