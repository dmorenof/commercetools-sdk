<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Availability of a Variant in a specific supply [Channel](ctp:api:type:Channel).
 */
final class AttributesChannelAvailability extends \SDKGenerator\Runtime\DTO
{
    /**
     * Number of items of this Variant that are in stock in the specified [Channel](ctp:api:type:Channel).
     * Format: int64
     */
    public int $availableQuantity;
    /**
     * Whether the Variant is in stock in the specified [Channel](ctp:api:type:Channel).
     */
    public bool $isOnStock;
    /**
     * Number of days to restock the Variant once it is out of stock in the specified [Channel](ctp:api:type:Channel).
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
