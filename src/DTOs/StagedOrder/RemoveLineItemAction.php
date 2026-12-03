<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class RemoveLineItemAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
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

    public \CommercetoolsSDK\DTOs\Money $externalPrice;
    public \CommercetoolsSDK\DTOs\External\LineItemTotalPrice $externalTotalPrice;
    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * `key` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;
    /**
     * Amount to subtract from the LineItem quantity.
     * If omitted, the LineItem is removed from the Order.
     * Format: int64
     */
    public int $quantity {
        set {
            $this->assigning('quantity', $value);
            $this->quantity = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft $shippingDetailsToRemove;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalPrice' => $value instanceof \stdClass ? $this->externalPrice = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'externalTotalPrice' => $value instanceof \stdClass ? $this->externalTotalPrice = new \CommercetoolsSDK\DTOs\External\LineItemTotalPrice($value) : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'shippingDetailsToRemove' => $value instanceof \stdClass ? $this->shippingDetailsToRemove = new \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
