<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class GroupChangeNameAction extends \CommercetoolsSDK\DTOs\Customer\GroupUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New name of the CustomerGroup.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
