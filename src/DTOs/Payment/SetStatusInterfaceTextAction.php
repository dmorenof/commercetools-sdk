<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetStatusInterfaceTextAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'interfaceText',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Set to an empty string to remove any existing value.
     */
    public string $interfaceText;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceText' => is_string($value) ? $this->interfaceText = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
