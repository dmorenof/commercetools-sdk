<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class ShoppingListChangeTextLineItemsOrderAction extends \CommercetoolsSDK\DTOs\My\ShoppingListUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'textLineItemOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * All existing [TextLineItem](ctp:api:type:TextLineItem) `id`s in the desired new order.
     */
    public \CommercetoolsSDK\Collections\StringCollection $textLineItemOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'textLineItemOrder' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->textLineItemOrder = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
