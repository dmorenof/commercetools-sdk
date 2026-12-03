<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class SetInventoryLimitsAction extends \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Sets the maximum quantity that can be added to a Cart. If the value is absent or `null`
     * the inventory limit is removed.
     * Format: int64
     */
    public int $maxCartQuantity;
    /**
     * Sets the minimum quantity that can be added to a Cart. If the value is absent or `null`
     * the inventory limit is removed.
     * Format: int64
     */
    public int $minCartQuantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'maxCartQuantity' => is_int($value) ? $this->maxCartQuantity = $value : parent::assignMember($name, $value),
            'minCartQuantity' => is_int($value) ? $this->minCartQuantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
