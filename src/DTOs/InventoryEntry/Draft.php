<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'quantityOnStock',
        'sku',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'maxCartQuantity' => [
            'minimum' => 1,
        ],
        'minCartQuantity' => [
            'minimum' => 1,
        ],
        'reservationExpirationInMinutes' => [
            'minimum' => 1,
            'maximum' => 44640,
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Date and time of the next restock.
     * Format: date-time
     */
    public string $expectedDelivery;
    /**
     * User-defined unique identifier for the InventoryEntry.
     *
     * This field is optional for backwards compatibility reasons, but we strongly recommend setting it. Keys are mandatory for importing InventoryEntries with the [Import API](/api/import-export/overview) and the [Merchant Center](/merchant-center/import-data).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Maximum quantity that can be added to a Cart. See [Quantity limits](/api/inventory-apis-overview#quantity-limits).
     */
    public int $maxCartQuantity {
        set {
            $this->assigning('maxCartQuantity', $value);
            $this->maxCartQuantity = $value;
        }
    }
    /**
     * Minimum quantity that can be added to a Cart. See [Quantity limits](/api/inventory-apis-overview#quantity-limits).
     */
    public int $minCartQuantity {
        set {
            $this->assigning('minCartQuantity', $value);
            $this->minCartQuantity = $value;
        }
    }
    /**
     * Overall amount of stock. See [Inventory checks and consistency](/api/inventory-apis-overview#inventory-checks-and-consistency) for consistency information.
     * Format: int64
     */
    public int $quantityOnStock;
    /**
     * Expiration time of [ReserveOnCart](ctp:api:type:InventoryMode) reservations associated with this InventoryEntry.
     *
     * - A Reservation is [ReserveOnCart](ctp:api:type:InventoryMode) if it was created for a [LineItem](ctp:api:type:LineItem) that is using the [ReserveOnCart](ctp:api:type:InventoryMode) inventory mode.
     * - If this field is empty, the [Project](ctp:api:type:Project)-level reservation expiration time applies.
     * Format: int32
     */
    public int $reservationExpirationInMinutes {
        set {
            $this->assigning('reservationExpirationInMinutes', $value);
            $this->reservationExpirationInMinutes = $value;
        }
    }
    /**
     * How often the InventoryEntry is restocked (in days).
     * Format: int64
     */
    public int $restockableInDays;
    /**
     * [ProductVariant](ctp:api:type:ProductVariant) `sku` of the InventoryEntry.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\InventoryEntry\StockLevels $stockLevels;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'expectedDelivery' => is_string($value) ? $this->expectedDelivery = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'maxCartQuantity' => is_int($value) ? $this->maxCartQuantity = $value : parent::assignMember($name, $value),
            'minCartQuantity' => is_int($value) ? $this->minCartQuantity = $value : parent::assignMember($name, $value),
            'quantityOnStock' => is_int($value) ? $this->quantityOnStock = $value : parent::assignMember($name, $value),
            'reservationExpirationInMinutes' => is_int($value) ? $this->reservationExpirationInMinutes = $value : parent::assignMember($name, $value),
            'restockableInDays' => is_int($value) ? $this->restockableInDays = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'stockLevels' => $value instanceof \stdClass ? $this->stockLevels = new \CommercetoolsSDK\DTOs\InventoryEntry\StockLevels($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
