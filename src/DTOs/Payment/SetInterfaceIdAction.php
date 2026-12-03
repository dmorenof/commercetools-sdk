<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetInterfaceIdAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'interfaceId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * The combination of `interfaceId` and `paymentInterface` of a PaymentMethodInfo must be unique.
     *
     * The value cannot be modified after it is set.
     */
    public string $interfaceId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
