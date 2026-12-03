<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class SetReorderPointAction extends \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'quantity' => [
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Sets the configured inventory stock level for reorder point. If the value is absent or `null`
     * the configured inventory stock level is removed.
     * Format: int32
     */
    public int $quantity {
        set {
            $this->assigning('quantity', $value);
            $this->quantity = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
