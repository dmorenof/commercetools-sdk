<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodInfoInterfaceAccountSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Interface account of the Payment Method after the [Set MethodInfo InterfaceAccount](ctp:api:type:PaymentSetMethodInfoInterfaceAccountAction) update action.
     */
    public string $interfaceAccount;
    /**
     * Interface account of the Payment Method before the [Set MethodInfo InterfaceAccount](ctp:api:type:PaymentSetMethodInfoInterfaceAccountAction) update action.
     */
    public string $oldInterfaceAccount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceAccount' => is_string($value) ? $this->interfaceAccount = $value : parent::assignMember($name, $value),
            'oldInterfaceAccount' => is_string($value) ? $this->oldInterfaceAccount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
