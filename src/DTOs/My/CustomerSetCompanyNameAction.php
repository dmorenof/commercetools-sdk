<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerSetCompanyNameAction extends \CommercetoolsSDK\DTOs\My\CustomerUpdateAction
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
    public string $companyName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'companyName' => is_string($value) ? $this->companyName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
