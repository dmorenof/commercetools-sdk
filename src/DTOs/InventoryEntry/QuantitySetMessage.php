<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class QuantitySetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'newAvailableQuantity',
        'newQuantityOnStock',
        'oldAvailableQuantity',
        'oldQuantityOnStock',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Available quantity for the [InventoryEntry](ctp:api:type:InventoryEntry) after the quantity was updated.
     * Format: int64
     */
    public int $newAvailableQuantity;
    /**
     * Quantity on stock for the [InventoryEntry](ctp:api:type:InventoryEntry) after the quantity was updated.
     * Format: int64
     */
    public int $newQuantityOnStock;
    /**
     * Available quantity for the [InventoryEntry](ctp:api:type:InventoryEntry) before the quantity was updated.
     * Format: int64
     */
    public int $oldAvailableQuantity;
    /**
     * Quantity on stock for the [InventoryEntry](ctp:api:type:InventoryEntry) before the quantity was updated.
     * Format: int64
     */
    public int $oldQuantityOnStock;
    /**
     * SKU of the [InventoryEntry](ctp:api:type:InventoryEntry) for which the quantity was updated.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\Channel\Reference $supplyChannel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newAvailableQuantity' => is_int($value) ? $this->newAvailableQuantity = $value : parent::assignMember($name, $value),
            'newQuantityOnStock' => is_int($value) ? $this->newQuantityOnStock = $value : parent::assignMember($name, $value),
            'oldAvailableQuantity' => is_int($value) ? $this->oldAvailableQuantity = $value : parent::assignMember($name, $value),
            'oldQuantityOnStock' => is_int($value) ? $this->oldQuantityOnStock = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
