<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ChangeLineItemsOrderAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'lineItemOrder',
    ];

    /**
     * All existing [LineItem](ctp:api:type:LineItem) `id`s in the desired new order.
     */
    public \CommercetoolsSDK\Collections\StringCollection $lineItemOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemOrder' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->lineItemOrder = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
