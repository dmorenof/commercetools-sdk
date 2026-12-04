<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * The [InventoryEntry](ctp:api:type:InventoryEntry) information of the Product Variant. If there is a supply [Channel](ctp:api:type:Channel) for the InventoryEntry, then `channels` is returned. If not, then `isOnStock`, `restockableInDays`, and `availableQuantity` are returned.
 *
 * Only available for Projects with the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Classic`.
 */
final class VariantAvailability extends \SDKGenerator\Runtime\DTO
{
    /**
     * Number of items of the Product Variant that are in stock.
     * Format: int64
     */
    public int $availableQuantity;
    public \CommercetoolsSDK\DTOs\Product\VariantChannelAvailabilityMap $channels;
    /**
     * Unique identifier of the [InventoryEntry](ctp:api:type:InventoryEntry).
     */
    public string $id;
    /**
     * Whether the Product Variant is in stock, based on an [InventoryEntry](ctp:api:type:InventoryEntry) that has no assigned supply [Channel](ctp:api:type:Channel).
     * This value reflects global or default availability; it does not aggregate the channel-specific availabilities found in the `channels` field.
     */
    public bool $isOnStock;
    /**
     * Number of days to restock a Product Variant once it is out of stock.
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
