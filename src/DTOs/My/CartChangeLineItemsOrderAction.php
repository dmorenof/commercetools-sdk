<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CartChangeLineItemsOrderAction extends \CommercetoolsSDK\DTOs\My\CartUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'lineItemOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * All existing [LineItem](ctp:api:type:LineItem) `id`s of the [Cart](ctp:api:type:Cart) in the desired new order.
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
