<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetDiscountedPriceAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'priceId',
    ];

    public \CommercetoolsSDK\DTOs\Discounted\PriceDraft $discounted;
    /**
     * The `id` of the [Price](ctp:api:type:Price) to set the Discount.
     */
    public string $priceId;
    /**
     * Whether only the staged Embedded Price is updated. If `false`, both the current and staged Embedded Price are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\PriceDraft($value) : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
