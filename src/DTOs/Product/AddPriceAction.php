<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class AddPriceAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'price',
    ];

    public \CommercetoolsSDK\DTOs\Price\Draft $price;
    /**
     * The `sku` of the ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only staged `prices` are updated. If `false`, both current and staged `prices` are updated.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant to update.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price\Draft($value) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
