<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class ChangeIsDefaultAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'isDefault',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Only one ShippingMethod can be default in a [Project](ctp:api:type:Project).
     */
    public bool $isDefault;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isDefault' => is_bool($value) ? $this->isDefault = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
