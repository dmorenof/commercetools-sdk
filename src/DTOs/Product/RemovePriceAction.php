<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemovePriceAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'priceId',
    ];

    public \CommercetoolsSDK\DTOs\Price\Draft $price;
    /**
     * The `id` of the Embedded Price to remove.
     */
    public string $priceId;
    /**
     * The `sku` of the ProductVariant the provided Price should be removed from.
     * Either 'variantId' or 'sku' is required" when `priceId` is not provided.
     * This field is now deprecated, use 'priceId' instead.
     */
    public string $sku;
    /**
     * Whether only the staged Embedded Price is removed. If `false`, both the current and staged Embedded Price are removed.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant the provided Price should be removed from.
     * Either 'variantId' or 'sku' is required" when `priceId` is not provided.
     * This field is now deprecated, use 'priceId' instead.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price\Draft($value) : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
