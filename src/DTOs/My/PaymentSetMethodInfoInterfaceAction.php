<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentSetMethodInfoInterfaceAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'interface_',
    ];

    protected const array PROPERTY_MAP = [
        'interface' => 'interface_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'interface_' => 'interface',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * Once set, the `paymentInterface` of the `paymentMethodInfo` cannot be changed.
     */
    public string $interface_;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interface' => is_string($value) ? $this->interface_ = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
