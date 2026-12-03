<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentSetMethodInfoInterfaceAccountAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New account or instance of the payment interface.
     * If omitted, any existing value is removed.
     */
    public string $interfaceAccount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceAccount' => is_string($value) ? $this->interfaceAccount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
