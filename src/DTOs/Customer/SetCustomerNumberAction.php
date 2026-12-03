<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SetCustomerNumberAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * Once set, it cannot be changed.
     */
    public string $customerNumber;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerNumber' => is_string($value) ? $this->customerNumber = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
