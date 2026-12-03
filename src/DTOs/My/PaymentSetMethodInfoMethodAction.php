<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentSetMethodInfoMethodAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     */
    public string $method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
