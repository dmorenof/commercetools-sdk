<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class SetExpectedDeliveryAction extends \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If omitted, any existing value is removed.
     * Format: date-time
     */
    public string $expectedDelivery;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expectedDelivery' => is_string($value) ? $this->expectedDelivery = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
