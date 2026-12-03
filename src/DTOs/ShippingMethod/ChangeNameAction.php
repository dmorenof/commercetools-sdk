<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class ChangeNameAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique value to set within a [Project](ctp:api:type:Project). Must not be empty.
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
