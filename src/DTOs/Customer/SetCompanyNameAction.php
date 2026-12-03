<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SetCompanyNameAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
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
