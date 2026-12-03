<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class SetRestockableInDaysAction extends \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If omitted, any existing value is removed.
     * Format: int64
     */
    public int $restockableInDays;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'restockableInDays' => is_int($value) ? $this->restockableInDays = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
