<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomLineItemQuantityChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItemId',
        'id',
        'lastModifiedAt',
        'oldQuantity',
        'quantity',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemId;
    /**
     * User-defined unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemKey;
    /**
     * [Custom Line Item](ctp:api:type:CustomLineItem) quantity before the [Change Custom Line Item Quantity](ctp:api:type:StagedOrderChangeCustomLineItemQuantityAction) update action.
     * Format: int64
     */
    public int $oldQuantity;
    /**
     * [Custom Line Item](ctp:api:type:CustomLineItem) quantity after the [Change Custom Line Item Quantity](ctp:api:type:StagedOrderChangeCustomLineItemQuantityAction) update action.
     * Format: int64
     */
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'oldQuantity' => is_int($value) ? $this->oldQuantity = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
