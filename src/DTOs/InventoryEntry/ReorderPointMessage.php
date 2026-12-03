<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class ReorderPointMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'quantityOnStock',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'sku',
        'type',
        'version',
    ];

    protected const array VALIDATION = [
        'quantityOnStock' => [
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The `quantityOnStock` of the [InventoryEntry](ctp:api:type:InventoryEntry) at the time the reorder point level was reached.
     * Format: int32
     */
    public int $quantityOnStock {
        set {
            $this->assigning('quantityOnStock', $value);
            $this->quantityOnStock = $value;
        }
    }
    /**
     * The `sku` of the [InventoryEntry](ctp:api:type:InventoryEntry) whose `quantityOnStock` reached the configured reorder point level.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\Channel\Reference $supplyChannel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quantityOnStock' => is_int($value) ? $this->quantityOnStock = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
