<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Lightweight availability information for a Variant. Present only if [InventoryEntries](ctp:api:type:InventoryEntry) exist for the Variant's SKU.
 */
final class AttributesAvailability extends \SDKGenerator\Runtime\DTO
{
    /**
     * Number of items of this Variant that are in stock.
     * Format: int64
     */
    public int $availableQuantity;
    public \CommercetoolsSDK\DTOs\Variant\AttributesChannelAvailabilityMap $channels;
    /**
     * Whether the Variant is in stock.
     */
    public bool $isOnStock;
    /**
     * Number of days to restock the Variant once it is out of stock.
     * Format: int64
     */
    public int $restockableInDays;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'availableQuantity' => is_int($value) ? $this->availableQuantity = $value : parent::assignMember($name, $value),
            'isOnStock' => is_bool($value) ? $this->isOnStock = $value : parent::assignMember($name, $value),
            'restockableInDays' => is_int($value) ? $this->restockableInDays = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
