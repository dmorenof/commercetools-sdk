<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetLineItemPriceAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Money $externalPrice;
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
            'externalPrice' => $value instanceof \stdClass ? $this->externalPrice = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
