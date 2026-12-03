<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetLineItemTotalPriceAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\External\LineItemTotalPrice $externalTotalPrice;
    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * `key` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalTotalPrice' => $value instanceof \stdClass ? $this->externalTotalPrice = new \CommercetoolsSDK\DTOs\External\LineItemTotalPrice($value) : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
