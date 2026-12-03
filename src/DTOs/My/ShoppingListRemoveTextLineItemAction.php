<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class ShoppingListRemoveTextLineItemAction extends \CommercetoolsSDK\DTOs\My\ShoppingListUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'quantity' => [
            'minimum' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Amount to remove from the `quantity` of the TextLineItem. If not set, the TextLineItem is removed from the ShoppingList. If this value matches or exceeds the current `quantity` of the TextLineItem, the TextLineItem is removed from the ShoppingList.
     * Format: int64
     */
    public int $quantity {
        set {
            $this->assigning('quantity', $value);
            $this->quantity = $value;
        }
    }
    /**
     * The `id` of the [TextLineItem](ctp:api:type:TextLineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $textLineItemId;
    /**
     * The `key` of the [TextLineItem](ctp:api:type:TextLineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $textLineItemKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'textLineItemId' => is_string($value) ? $this->textLineItemId = $value : parent::assignMember($name, $value),
            'textLineItemKey' => is_string($value) ? $this->textLineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
