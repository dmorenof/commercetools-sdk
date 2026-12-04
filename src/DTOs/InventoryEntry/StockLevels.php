<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

/**
 * Stock level thresholds for an [InventoryEntry](ctp:api:type:InventoryEntry) that trigger Messages when stock levels reach certain points. For more information, see [Stock level notifications](/api/inventory-overview#stock-level-notifications).
 */
final class StockLevels extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reorderPoint' => [
            'format' => 'int32',
        ],
        'safetyStock' => [
            'format' => 'int32',
        ],
    ];

    /**
     * When the `quantityOnStock` of the [InventoryEntry](ctp:api:type:InventoryEntry) reaches this value, an [InventoryEntryReorderPoint](ctp:api:type:InventoryEntryReorderPointMessage) Message is generated.
     * Format: int32
     */
    public int $reorderPoint {
        set {
            $this->assigning('reorderPoint', $value);
            $this->reorderPoint = $value;
        }
    }
    /**
     * When the `quantityOnStock` of the [InventoryEntry](ctp:api:type:InventoryEntry) reaches this value, an [InventoryEntrySafetyStock](ctp:api:type:InventoryEntrySafetyStockMessage) Message is generated.
     * Format: int32
     */
    public int $safetyStock {
        set {
            $this->assigning('safetyStock', $value);
            $this->safetyStock = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reorderPoint' => is_int($value) ? $this->reorderPoint = $value : parent::assignMember($name, $value),
            'safetyStock' => is_int($value) ? $this->safetyStock = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
