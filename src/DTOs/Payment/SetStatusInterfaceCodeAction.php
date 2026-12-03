<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetStatusInterfaceCodeAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If omitted, any existing value is removed.
     */
    public string $interfaceCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceCode' => is_string($value) ? $this->interfaceCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
