<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantChannelAvailability extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    /**
     * Number of items of this Product Variant that are in stock in a specified [Channel](ctp:api:type:Channel).
     * Format: int64
     */
    public int $availableQuantity;
    /**
     * Unique identifier of the [InventoryEntry](ctp:api:type:InventoryEntry).
     */
    public string $id;
    /**
     * Indicates whether a Product Variant is in stock in a specified [Channel](ctp:api:type:Channel).
     */
    public bool $isOnStock;
    /**
     * Number of days to restock a Product Variant once it is out of stock in a specified [Channel](ctp:api:type:Channel).
     * Format: int64
     */
    public int $restockableInDays;
    /**
     * Current version of the [InventoryEntry](ctp:api:type:InventoryEntry).
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'availableQuantity' => is_int($value) ? $this->availableQuantity = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isOnStock' => is_bool($value) ? $this->isOnStock = $value : parent::assignMember($name, $value),
            'restockableInDays' => is_int($value) ? $this->restockableInDays = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
