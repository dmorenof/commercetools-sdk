<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class ChangeActiveAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'active',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     *
     * If set to `false`, the ShippingMethod cannot be used during the creation or update of a Cart or Order.
     */
    public bool $active;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
