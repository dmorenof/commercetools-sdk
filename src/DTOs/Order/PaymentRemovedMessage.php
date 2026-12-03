<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PaymentRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'paymentRef',
        'removedPaymentInfo',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
